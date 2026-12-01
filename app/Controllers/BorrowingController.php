<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\BorrowingModel;
use CodeIgniter\Database\BaseConnection;
use DateTimeImmutable;
use DateTimeZone;

class BorrowingController extends BaseController
{
    public function index()
    {
        $isAdmin = session()->get('role') === 'admin';
        $userId = (int) session()->get('user_id');
        $borrowings = (new BorrowingModel())->getBorrowingsWithDetails(
            $isAdmin ? null : $userId
        );

        return view('borrowings/index', [
            'pageTitle'  => 'Riwayat Peminjaman',
            'borrowings' => $borrowings,
            'isAdmin'    => $isAdmin,
        ]);
    }

    public function borrow(int $bookId)
    {
        if (session()->get('role') !== 'anggota') {
            return redirect()->to('/books')
                ->with('error', 'Peminjaman hanya dapat dilakukan oleh anggota.');
        }

        $userId = (int) session()->get('user_id');
        $db = db_connect();
        $db->transStart();
        $book = $this->findForUpdate($db, 'books', 'id, stok_tersedia', 'id', $bookId);

        if (! is_array($book)) {
            $db->transRollback();

            return redirect()->to('/books')
                ->with('error', 'Buku tidak ditemukan.');
        }

        if ((int) $book['stok_tersedia'] < 1) {
            $db->transRollback();

            return redirect()->to('/books')
                ->with('error', 'Stok buku sedang habis.');
        }

        $alreadyBorrowed = (new BorrowingModel())
            ->where('user_id', $userId)
            ->where('book_id', $bookId)
            ->where('status', 'dipinjam')
            ->first();

        if (is_array($alreadyBorrowed)) {
            $db->transRollback();

            return redirect()->to('/borrowings')
                ->with('error', 'Anda masih meminjam buku ini.');
        }

        $today = $this->today();
        $transactionCode = $this->generateTransactionCode($db, $today);

        if ($transactionCode === null) {
            $db->transRollback();

            return redirect()->to('/books')
                ->with('error', 'Kode transaksi tidak dapat dibuat. Silakan coba kembali.');
        }

        $borrowings = new BorrowingModel();
        $created = $borrowings->insert([
            'user_id'         => $userId,
            'book_id'         => $bookId,
            'kode_transaksi'  => $transactionCode,
            'tgl_pinjam'      => $today->format('Y-m-d'),
            'tgl_jatuh_tempo' => $today->modify('+7 days')->format('Y-m-d'),
            'denda'           => 0,
            'status'          => 'dipinjam',
        ]);

        if ($created === false) {
            $db->transRollback();

            return redirect()->to('/books')
                ->with('error', 'Transaksi peminjaman gagal disimpan.');
        }

        $stockUpdated = (new BookModel())->update($bookId, [
            'stok_tersedia' => (int) $book['stok_tersedia'] - 1,
        ]);

        if (! $stockUpdated) {
            $db->transRollback();

            return redirect()->to('/books')
                ->with('error', 'Stok buku gagal diperbarui. Transaksi dibatalkan.');
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/books')
                ->with('error', 'Transaksi peminjaman gagal diselesaikan.');
        }

        return redirect()->to('/borrowings')
            ->with('success', 'Buku berhasil dipinjam. Kode transaksi: ' . $transactionCode);
    }

    public function returnBook(int $id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/borrowings')
                ->with('error', 'Hanya admin yang dapat mengonfirmasi pengembalian.');
        }

        $db = db_connect();
        $db->transStart();
        $borrowing = $this->findForUpdate(
            $db,
            'borrowings',
            'id, book_id, tgl_jatuh_tempo, status',
            'id',
            $id
        );

        if (! is_array($borrowing)) {
            $db->transRollback();

            return redirect()->to('/borrowings')
                ->with('error', 'Transaksi peminjaman tidak ditemukan.');
        }

        if ($borrowing['status'] !== 'dipinjam') {
            $db->transRollback();

            return redirect()->to('/borrowings')
                ->with('error', 'Transaksi ini sudah dikembalikan.');
        }

        $bookId = (int) $borrowing['book_id'];
        $book = $this->findForUpdate($db, 'books', 'id, stok_total, stok_tersedia', 'id', $bookId);

        if (! is_array($book)) {
            $db->transRollback();

            return redirect()->to('/borrowings')
                ->with('error', 'Buku untuk transaksi ini tidak ditemukan.');
        }

        $today = $this->today();
        $dueDate = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            (string) $borrowing['tgl_jatuh_tempo'],
            new DateTimeZone(config('App')->appTimezone)
        );

        if ($dueDate === false) {
            $db->transRollback();

            return redirect()->to('/borrowings')
                ->with('error', 'Tanggal jatuh tempo transaksi tidak valid.');
        }

        $lateDays = max(0, (int) $dueDate->diff($today)->format('%r%a'));
        $fine = $lateDays * 1000;
        $available = min(
            (int) $book['stok_total'],
            max(0, (int) $book['stok_tersedia']) + 1
        );

        $borrowingUpdated = (new BorrowingModel())->update($id, [
            'tgl_kembali' => $today->format('Y-m-d'),
            'denda'       => $fine,
            'status'      => 'dikembalikan',
        ]);
        $stockUpdated = (new BookModel())->update($bookId, [
            'stok_tersedia' => $available,
        ]);

        if (! $borrowingUpdated || ! $stockUpdated) {
            $db->transRollback();

            return redirect()->to('/borrowings')
                ->with('error', 'Pengembalian gagal diproses. Perubahan dibatalkan.');
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/borrowings')
                ->with('error', 'Pengembalian gagal diselesaikan.');
        }

        return redirect()->to('/borrowings')
            ->with('success', 'Buku berhasil dikembalikan. Denda: Rp ' . number_format($fine, 0, ',', '.') . '.');
    }

    private function findForUpdate(
        BaseConnection $db,
        string $table,
        string $columns,
        string $whereField,
        int $id
    ): ?array
    {
        $sql = $db->table($table)
            ->select($columns)
            ->where($whereField, $id)
            ->getCompiledSelect();

        if ($db->DBDriver === 'MySQLi') {
            $sql .= ' FOR UPDATE';
        }

        $row = $db->query($sql)->getRowArray();

        return is_array($row) ? $row : null;
    }

    private function generateTransactionCode(BaseConnection $db, DateTimeImmutable $today): ?string
    {
        $prefix = 'TRX-' . $today->format('Ymd') . '-';

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $code = $prefix . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            $exists = $db->table('borrowings')
                ->where('kode_transaksi', $code)
                ->countAllResults();

            if ($exists === 0) {
                return $code;
            }
        }

        return null;
    }

    private function today(): DateTimeImmutable
    {
        return new DateTimeImmutable('today', new DateTimeZone(config('App')->appTimezone));
    }
}
