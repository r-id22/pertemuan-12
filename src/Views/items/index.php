<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $items */
/** @var array<string, string>|null $flash */
?>
<h1><?= htmlspecialchars((string) ($title ?? 'Daftar Data'), ENT_QUOTES, 'UTF-8') ?></h1>

<?php if ($flash !== null): ?>
    <div class="<?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<a href="/items/create" class="btn btn-primary">+ Tambah Data</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($items)): ?>
            <tr>
                <td colspan="6">Belum ada data tersimpan.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($items as $index => $item): ?>
                <tr>
                    <td><?= htmlspecialchars((string) ($index + 1), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['kode'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['jumlah'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="/items/edit?id=<?= htmlspecialchars((string) $item['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-warning">Ubah</a>
                        <form action="/items/delete" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $item['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
