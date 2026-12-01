<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Config\Services;
use CodeIgniter\Database\BaseConnection;
use RuntimeException;
use Throwable;

class FetchBooksApi extends BaseCommand
{
    protected $group = 'Database';
    protected $name = 'books:fetch';
    protected $description = 'Fill the catalog to at least 50 unique Informatics books.';

    private const API_URL = 'https://www.googleapis.com/books/v1/volumes';
    private const TARGET_BOOKS = 50;
    private const RESULTS_PER_PAGE = 40;
    private const MAX_PAGES_PER_QUERY = 10;

    private const QUERIES = [
        ['query' => 'subject:computers', 'category' => 'Pemrograman'],
        ['query' => 'programming', 'category' => 'Pemrograman'],
        ['query' => 'database', 'category' => 'Basis Data'],
        ['query' => 'computer networks', 'category' => 'Jaringan Komputer'],
        ['query' => 'software engineering', 'category' => 'Pemrograman'],
        ['query' => 'operating systems', 'category' => 'Sistem Operasi'],
        ['query' => 'computer science', 'category' => 'Pemrograman'],
        ['query' => 'data structures algorithms', 'category' => 'Pemrograman'],
        ['query' => 'web development', 'category' => 'Pemrograman'],
        ['query' => 'network security', 'category' => 'Jaringan Komputer'],
        ['query' => 'database systems', 'category' => 'Basis Data'],
        ['query' => 'linux operating system', 'category' => 'Sistem Operasi'],
        ['query' => 'artificial intelligence', 'category' => 'Pemrograman'],
        ['query' => 'computer architecture', 'category' => 'Sistem Operasi'],
        ['query' => 'software design', 'category' => 'Pemrograman'],
    ];

    public function run(array $params): int
    {
        $apiKey = trim((string) env('GOOGLE_BOOKS_API_KEY'));

        if ($apiKey === '') {
            CLI::error('GOOGLE_BOOKS_API_KEY belum dikonfigurasi di file .env.');

            return EXIT_ERROR;
        }

        $db = db_connect();
        $categoryIds = $this->categoryIds($db);

        if ($categoryIds === null) {
            CLI::error('Seeder kategori harus dijalankan terlebih dahulu.');

            return EXIT_ERROR;
        }

        $existingIsbns = [];
        foreach ($db->table('books')->select('isbn')->get()->getResultArray() as $row) {
            $existingIsbns[$this->normalizeIsbn((string) $row['isbn'])] = true;
        }

        $booksToSave = max(0, self::TARGET_BOOKS - $db->table('books')->countAllResults());
        $saved = 0;

        foreach (self::QUERIES as $queryConfig) {
            for ($page = 0; $page < self::MAX_PAGES_PER_QUERY && $saved < $booksToSave; $page++) {
                try {
                    $payload = $this->fetchPage($apiKey, $queryConfig['query'], $page * self::RESULTS_PER_PAGE);
                } catch (RuntimeException $exception) {
                    CLI::error($exception->getMessage());

                    return EXIT_ERROR;
                }

                $items = $payload['items'] ?? [];

                if (! is_array($items) || $items === []) {
                    break;
                }

                foreach ($items as $item) {
                    if (! is_array($item) || ! is_array($item['volumeInfo'] ?? null)) {
                        continue;
                    }

                    $volumeInfo = $item['volumeInfo'];
                    $isbn = $this->findValidIsbn($volumeInfo);

                    if ($isbn === null || isset($existingIsbns[$isbn])) {
                        continue;
                    }

                    $bookData = $this->bookData($volumeInfo, $isbn);

                    if ($bookData === null) {
                        continue;
                    }

                    $bookData['category_id'] = $this->categoryIdFor(
                        $volumeInfo,
                        $queryConfig['category'],
                        $categoryIds
                    );
                    $bookData['stok_total'] = random_int(2, 5);
                    $bookData['stok_tersedia'] = $bookData['stok_total'];

                    if (! $db->table('books')->insert($bookData)) {
                        CLI::error('Gagal menyimpan buku ISBN ' . $isbn . '.');

                        return EXIT_ERROR;
                    }

                    $existingIsbns[$isbn] = true;
                    $saved++;
                    $terminalTitle = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $bookData['judul']) ?? $bookData['judul'];
                    CLI::write(sprintf('[%d/%d] %s — %s', $saved, $booksToSave, $isbn, $terminalTitle), 'green');

                    if ($saved >= $booksToSave) {
                        break;
                    }
                }
            }
        }

        $totalBooks = $db->table('books')->countAllResults();
        CLI::write('Buku baru disimpan: ' . $saved);
        CLI::write('Total buku dalam database: ' . $totalBooks);

        if ($totalBooks < self::TARGET_BOOKS) {
            CLI::error('Google Books API hanya menghasilkan ' . $saved . ' buku baru yang memenuhi syarat; target 50 belum tercapai.');

            return EXIT_ERROR;
        }

        return EXIT_SUCCESS;
    }

    private function fetchPage(string $apiKey, string $query, int $startIndex): array
    {
        try {
            $response = Services::curlrequest([
                'connect_timeout' => 5,
                'http_errors'     => false,
                'timeout'         => 5,
            ], null, null, false)->get(self::API_URL, [
                'query' => [
                    'q'          => $query,
                    'key'        => $apiKey,
                    'maxResults' => self::RESULTS_PER_PAGE,
                    'startIndex' => $startIndex,
                ],
            ]);

            if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
                throw new RuntimeException('Google Books API mengembalikan HTTP ' . $response->getStatusCode() . '.');
            }

            $payload = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);

            if (! is_array($payload)) {
                throw new RuntimeException('Respons Google Books API tidak valid.');
            }

            return $payload;
        } catch (Throwable $exception) {
            if ($exception instanceof RuntimeException && $exception->getPrevious() === null) {
                throw $exception;
            }

            throw new RuntimeException(
                'Permintaan Google Books API gagal (' . $exception::class . ').',
                0,
                $exception
            );
        }
    }

    private function categoryIds(BaseConnection $db): ?array
    {
        $requiredCategories = [
            'Pemrograman',
            'Jaringan Komputer',
            'Basis Data',
            'Sistem Operasi',
        ];
        $categoryIds = [];

        foreach ($db->table('categories')->select('id, nama_kategori')->get()->getResultArray() as $category) {
            $categoryIds[(string) $category['nama_kategori']] = (int) $category['id'];
        }

        foreach ($requiredCategories as $name) {
            if (! isset($categoryIds[$name])) {
                return null;
            }
        }

        return $categoryIds;
    }

    private function findValidIsbn(array $volumeInfo): ?string
    {
        $identifiers = $volumeInfo['industryIdentifiers'] ?? [];
        $byType = [];

        if (! is_array($identifiers)) {
            return null;
        }

        foreach ($identifiers as $identifier) {
            if (
                is_array($identifier)
                && is_string($identifier['type'] ?? null)
                && is_string($identifier['identifier'] ?? null)
            ) {
                $byType[$identifier['type']] = $this->normalizeIsbn($identifier['identifier']);
            }
        }

        foreach (['ISBN_13', 'ISBN_10'] as $type) {
            $isbn = $byType[$type] ?? '';

            if ($type === 'ISBN_13' && $this->isValidIsbn13($isbn)) {
                return $isbn;
            }

            if ($type === 'ISBN_10' && $this->isValidIsbn10($isbn)) {
                return $isbn;
            }
        }

        return null;
    }

    private function normalizeIsbn(string $isbn): string
    {
        return strtoupper(preg_replace('/[\s-]/', '', trim($isbn)) ?? '');
    }

    private function isValidIsbn13(string $isbn): bool
    {
        if (! preg_match('/\A\d{13}\z/', $isbn)) {
            return false;
        }

        $sum = 0;
        for ($index = 0; $index < 13; $index++) {
            $sum += (int) $isbn[$index] * ($index % 2 === 0 ? 1 : 3);
        }

        return $sum % 10 === 0;
    }

    private function isValidIsbn10(string $isbn): bool
    {
        if (! preg_match('/\A\d{9}[\dX]\z/', $isbn)) {
            return false;
        }

        $sum = 0;
        for ($index = 0; $index < 9; $index++) {
            $sum += (int) $isbn[$index] * (10 - $index);
        }

        $checkDigit = $isbn[9] === 'X' ? 10 : (int) $isbn[9];

        return ($sum + $checkDigit) % 11 === 0;
    }

    private function bookData(array $volumeInfo, string $isbn): ?array
    {
        $titleValue = $volumeInfo['title'] ?? null;
        $title = is_string($titleValue) ? trim($titleValue) : '';
        $authors = $volumeInfo['authors'] ?? [];
        $authors = is_array($authors)
            ? array_values(array_filter(array_map(
                static fn ($author): string => is_string($author) ? trim($author) : '',
                $authors
            )))
            : [];
        $author = implode(', ', $authors);
        $publisherValue = $volumeInfo['publisher'] ?? null;
        $publisher = is_string($publisherValue) ? trim($publisherValue) : '';
        $publishedDateValue = $volumeInfo['publishedDate'] ?? null;
        $publishedDate = is_string($publishedDateValue) ? $publishedDateValue : '';

        if (
            $title === ''
            || $author === ''
            || $publisher === ''
            || strlen($title) > 255
            || strlen($author) > 150
            || strlen($publisher) > 100
            || ! preg_match('/\A(\d{4})/', $publishedDate, $yearMatch)
        ) {
            return null;
        }

        $year = (int) $yearMatch[1];

        if ($year < 1901 || $year > 2155) {
            return null;
        }

        $thumbnail = $volumeInfo['imageLinks']['thumbnail']
            ?? $volumeInfo['imageLinks']['smallThumbnail']
            ?? null;
        $coverUrl = is_string($thumbnail)
            ? preg_replace('/\Ahttp:/i', 'https:', trim($thumbnail))
            : null;

        if (! is_string($coverUrl) || strlen($coverUrl) > 255) {
            $coverUrl = null;
        }

        $description = $volumeInfo['description'] ?? null;
        $synopsis = is_string($description) ? trim($description) : null;

        if (is_string($synopsis) && strlen($synopsis) > 65535) {
            $synopsis = null;
        }

        return [
            'isbn'         => $isbn,
            'judul'        => $title,
            'penulis'      => $author,
            'penerbit'     => $publisher,
            'tahun_terbit' => $year,
            'sinopsis'     => $synopsis !== '' ? $synopsis : null,
            'cover_url'    => $coverUrl,
        ];
    }

    private function categoryIdFor(array $volumeInfo, string $fallback, array $categoryIds): int
    {
        $categories = $volumeInfo['categories'] ?? [];
        $categoryText = is_array($categories)
            ? implode(' ', array_filter($categories, 'is_string'))
            : '';
        $title = is_string($volumeInfo['title'] ?? null) ? $volumeInfo['title'] : '';
        $description = is_string($volumeInfo['description'] ?? null) ? $volumeInfo['description'] : '';
        $searchText = strtolower(
            $title . ' '
            . $description . ' '
            . $categoryText
        );

        if (preg_match('/database|data base|sql|query language|relational/', $searchText)) {
            return $categoryIds['Basis Data'];
        }

        if (preg_match('/computer network|network protocol|tcp\/?ip|routing|wireless network/', $searchText)) {
            return $categoryIds['Jaringan Komputer'];
        }

        if (preg_match('/operating system|kernel|linux|unix|windows operating/', $searchText)) {
            return $categoryIds['Sistem Operasi'];
        }

        return $categoryIds[$fallback];
    }
}
