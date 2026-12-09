<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Item;

class ItemController
{
    private Item $itemModel;

    public function __construct()
    {
        $this->itemModel = new Item();
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public function index(): void
    {
        $items = $this->itemModel->all();
        $flash = $this->consumeFlash();
        $this->render('items/index', [
            'title' => 'Daftar Data Barang',
            'items' => $items,
            'flash' => $flash,
        ]);
    }

    public function createForm(): void
    {
        $errors = $_SESSION['form_errors'] ?? [];
        $old = $_SESSION['form_old'] ?? [];
        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        $this->render('items/create', [
            'title' => 'Tambah Data Barang',
            'errors' => $errors,
            'old' => $old,
        ]);
    }

    public function store(): void
    {
        $input = $this->sanitizePost();
        $errors = $this->validate($input);

        if (!empty($errors)) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old'] = $input;
            header('Location: /items/create');
            exit;
        }

        $this->itemModel->create($input);
        $this->setFlash('success', 'Data berhasil ditambahkan.');
        header('Location: /');
        exit;
    }

    public function editForm(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $item = $this->itemModel->find($id);

        if ($item === null) {
            $this->setFlash('error', 'Data tidak ditemukan.');
            header('Location: /');
            exit;
        }

        $errors = $_SESSION['form_errors'] ?? [];
        unset($_SESSION['form_errors']);

        $this->render('items/edit', [
            'title' => 'Ubah Data Barang',
            'item' => $item,
            'errors' => $errors,
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $input = $this->sanitizePost();
        $errors = $this->validate($input);

        if (!empty($errors)) {
            $_SESSION['form_errors'] = $errors;
            header('Location: /items/edit?id=' . $id);
            exit;
        }

        $updated = $this->itemModel->update($id, $input);
        $this->setFlash(
            $updated ? 'success' : 'error',
            $updated ? 'Data berhasil diperbarui.' : 'Gagal memperbarui data.'
        );
        header('Location: /');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $deleted = $this->itemModel->delete($id);

        $this->setFlash(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Data tidak ditemukan untuk dihapus.'
        );
        header('Location: /');
        exit;
    }

    /** @return array<string, string> */
    private function sanitizePost(): array
    {
        return [
            'kode' => trim((string) ($_POST['kode'] ?? '')),
            'nama' => trim((string) ($_POST['nama'] ?? '')),
            'kategori' => trim((string) ($_POST['kategori'] ?? '')),
            'jumlah' => trim((string) ($_POST['jumlah'] ?? '0')),
        ];
    }

    /**
     * @param array<string, string> $input
     * @return array<int, string>
     */
    private function validate(array $input): array
    {
        $errors = [];

        if ($input['kode'] === '') {
            $errors[] = 'Kode wajib diisi.';
        }
        if ($input['nama'] === '') {
            $errors[] = 'Nama item wajib diisi.';
        }
        if ($input['kategori'] === '') {
            $errors[] = 'Kategori wajib diisi.';
        }
        if (!is_numeric($input['jumlah']) || (int) $input['jumlah'] < 0) {
            $errors[] = 'Jumlah harus berupa angka 0 atau lebih.';
        }

        return $errors;
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /** @return array<string, string>|null */
    private function consumeFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    /** @param array<string, mixed> $data */
    private function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/Views/' . $view . '.php';
        $layoutPath = dirname(__DIR__) . '/Views/layout.php';

        require $layoutPath;
    }
}
