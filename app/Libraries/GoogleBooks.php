<?php

namespace App\Libraries;

use CodeIgniter\Config\Services;
use Throwable;

class GoogleBooks
{
    private const API_URL = 'https://www.googleapis.com/books/v1/volumes';

    /**
     * @return array{
     *     status: bool,
     *     message: string,
     *     data: array{judul: ?string, penulis: ?string, penerbit: ?string, tahun_terbit: ?int, sinopsis: ?string, cover_url: ?string}
     * }
     */
    public function fetchByIsbn(string $isbn): array
    {
        $normalizedIsbn = str_replace('-', '', trim($isbn));

        if (! preg_match('/\A(?:\d{9}[\dXx]|\d{13})\z/', $normalizedIsbn)) {
            return $this->result(false, 'Format ISBN tidak valid.');
        }

        $apiKey = trim((string) env('GOOGLE_BOOKS_API_KEY'));

        if ($apiKey === '') {
            return $this->result(false, 'Google Books API key belum dikonfigurasi.');
        }

        try {
            $response = Services::curlrequest([
                'connect_timeout' => 5,
                'http_errors'     => false,
                'timeout'         => 5,
            ], null, null, false)->get(self::API_URL, [
                'query' => [
                    'q'   => 'isbn:' . $normalizedIsbn,
                    'key' => $apiKey,
                ],
            ]);

            if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
                log_message('error', 'Google Books API returned HTTP status {status}.', [
                    'status' => $response->getStatusCode(),
                ]);

                return $this->result(false, 'Google Books API tidak dapat memproses permintaan.');
            }

            $payload = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            $volumeInfo = $payload['items'][0]['volumeInfo'] ?? null;

            if (! is_array($volumeInfo) || trim((string) ($volumeInfo['title'] ?? '')) === '') {
                return $this->result(false, 'Buku dengan ISBN tersebut tidak ditemukan.');
            }

            $publishedDate = (string) ($volumeInfo['publishedDate'] ?? '');
            $year = preg_match('/\A\d{4}/', $publishedDate, $matches)
                ? (int) $matches[0]
                : null;
            $authors = $volumeInfo['authors'] ?? [];
            $coverUrl = $volumeInfo['imageLinks']['thumbnail']
                ?? $volumeInfo['imageLinks']['smallThumbnail']
                ?? null;

            if (is_string($coverUrl)) {
                $coverUrl = preg_replace('/\Ahttp:/i', 'https:', $coverUrl);
            }

            return $this->result(true, 'Data buku berhasil ditemukan.', [
                'judul'        => trim((string) $volumeInfo['title']),
                'penulis'      => is_array($authors) && $authors !== [] ? implode(', ', $authors) : null,
                'penerbit'     => isset($volumeInfo['publisher']) ? (string) $volumeInfo['publisher'] : null,
                'tahun_terbit' => $year,
                'sinopsis'     => isset($volumeInfo['description']) ? (string) $volumeInfo['description'] : null,
                'cover_url'    => is_string($coverUrl) ? $coverUrl : null,
            ]);
        } catch (Throwable $exception) {
            log_message('error', 'Google Books API request failed (' . $exception::class . ').');

            return $this->result(false, 'Google Books API tidak dapat dihubungi saat ini.');
        }
    }

    /**
     * @param array{judul: ?string, penulis: ?string, penerbit: ?string, tahun_terbit: ?int, sinopsis: ?string, cover_url: ?string}|null $data
     *
     * @return array{
     *     status: bool,
     *     message: string,
     *     data: array{judul: ?string, penulis: ?string, penerbit: ?string, tahun_terbit: ?int, sinopsis: ?string, cover_url: ?string}
     * }
     */
    private function result(bool $status, string $message, ?array $data = null): array
    {
        return [
            'status'  => $status,
            'message' => $message,
            'data'    => $data ?? [
                'judul'        => null,
                'penulis'      => null,
                'penerbit'     => null,
                'tahun_terbit' => null,
                'sinopsis'     => null,
                'cover_url'    => null,
            ],
        ];
    }
}
