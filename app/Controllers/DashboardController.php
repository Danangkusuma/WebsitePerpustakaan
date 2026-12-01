<?php

namespace App\Controllers;

use App\Models\BorrowingModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $isAdmin = session()->get('role') === 'admin';
        $userId = (int) session()->get('user_id');
        $availableStock = $db->table('books')
            ->selectSum('stok_tersedia', 'total')
            ->get()
            ->getRowArray();
        $totalFines = $db->table('borrowings')
            ->selectSum('denda', 'total')
            ->get()
            ->getRowArray();

        return view('dashboard/index', [
            'pageTitle'          => 'Dashboard',
            'totalTitles'        => $db->table('books')->countAllResults(),
            'availableStock'     => (int) ($availableStock['total'] ?? 0),
            'activeBorrowings'   => $db->table('borrowings')
                ->where('status', 'dipinjam')
                ->countAllResults(),
            'totalFines'         => (int) ($totalFines['total'] ?? 0),
            'recentBorrowings'   => (new BorrowingModel())->getBorrowingsWithDetails(
                $isAdmin ? null : $userId,
                5
            ),
            'isAdmin'            => $isAdmin,
        ]);
    }
}
