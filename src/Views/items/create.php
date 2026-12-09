<?php

declare(strict_types=1);

/** @var array<int, string> $errors */
/** @var array<string, string> $old */
?>
<h1><?= htmlspecialchars((string) ($title ?? 'Tambah Data'), ENT_QUOTES, 'UTF-8') ?></h1>

<?php if (!empty($errors)): ?>
    <div class="alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="/items/store" method="POST">
    <div class="form-group">
        <label for="kode">Kode</label>
        <input type="text" id="kode" name="kode" value="<?= htmlspecialchars($old['kode'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($old['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" value="<?= htmlspecialchars($old['kategori'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <div class="form-group">
        <label for="jumlah">Jumlah</label>
        <input type="number" id="jumlah" name="jumlah" min="0" value="<?= htmlspecialchars($old['jumlah'] ?? '1', ENT_QUOTES, 'UTF-8') ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/" class="btn btn-secondary">Batal</a>
</form>
