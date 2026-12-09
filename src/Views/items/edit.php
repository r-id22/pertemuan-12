<?php

declare(strict_types=1);

/** @var array<string, mixed> $item */
/** @var array<int, string> $errors */
?>
<h1><?= htmlspecialchars((string) ($title ?? 'Ubah Data'), ENT_QUOTES, 'UTF-8') ?></h1>

<?php if (!empty($errors)): ?>
    <div class="alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="/items/update" method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars((string) $item['id'], ENT_QUOTES, 'UTF-8') ?>">
    <div class="form-group">
        <label for="kode">Kode</label>
        <input type="text" id="kode" name="kode" value="<?= htmlspecialchars((string) $item['kode'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars((string) $item['nama'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" value="<?= htmlspecialchars((string) $item['kategori'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="jumlah">Jumlah</label>
        <input type="number" id="jumlah" name="jumlah" min="0" value="<?= htmlspecialchars((string) $item['jumlah'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="/" class="btn btn-secondary">Batal</a>
</form>
