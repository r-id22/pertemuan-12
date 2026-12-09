<?php

declare(strict_types=1);

namespace App\Models;

class Item
{
    private const SESSION_KEY = 'mvc_items_data';

    public function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [
                1 => [
                    'id' => 1,
                    'kode' => 'BRG-001',
                    'nama' => 'Bola Futsal Latihan',
                    'kategori' => 'Perlengkapan PJOK',
                    'jumlah' => 12,
                ],
                2 => [
                    'id' => 2,
                    'kode' => 'BRG-002',
                    'nama' => 'Cone Marker Lapangan',
                    'kategori' => 'Perlengkapan PJOK',
                    'jumlah' => 25,
                ],
            ];
        }
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return array_values($_SESSION[self::SESSION_KEY]);
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $_SESSION[self::SESSION_KEY][$id] ?? null;
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): void
    {
        $items = $_SESSION[self::SESSION_KEY];
        $nextId = empty($items) ? 1 : (max(array_keys($items)) + 1);

        $_SESSION[self::SESSION_KEY][$nextId] = [
            'id' => $nextId,
            'kode' => trim((string) ($data['kode'] ?? '')),
            'nama' => trim((string) ($data['nama'] ?? '')),
            'kategori' => trim((string) ($data['kategori'] ?? '')),
            'jumlah' => max(0, (int) ($data['jumlah'] ?? 0)),
        ];
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): bool
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return false;
        }

        $_SESSION[self::SESSION_KEY][$id] = [
            'id' => $id,
            'kode' => trim((string) ($data['kode'] ?? '')),
            'nama' => trim((string) ($data['nama'] ?? '')),
            'kategori' => trim((string) ($data['kategori'] ?? '')),
            'jumlah' => max(0, (int) ($data['jumlah'] ?? 0)),
        ];

        return true;
    }

    public function delete(int $id): bool
    {
        if (!isset($_SESSION[self::SESSION_KEY][$id])) {
            return false;
        }

        unset($_SESSION[self::SESSION_KEY][$id]);
        return true;
    }
}
