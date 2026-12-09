<?php

declare(strict_types=1);

/** @var array<string, string> $mahasiswa */
/** @var string $mataKuliah */
/** @var string $pertemuan */
?>
<h1><?= htmlspecialchars((string) ($title ?? 'Info'), ENT_QUOTES, 'UTF-8') ?></h1>
<p><strong>Mata Kuliah:</strong> <?= htmlspecialchars($mataKuliah, ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Materi:</strong> <?= htmlspecialchars($pertemuan, ENT_QUOTES, 'UTF-8') ?></p>

<table>
    <tbody>
        <tr>
            <th>Nama</th>
            <td><?= htmlspecialchars($mahasiswa['nama'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>NIM</th>
            <td><?= htmlspecialchars($mahasiswa['nim'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Program Studi</th>
            <td><?= htmlspecialchars($mahasiswa['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Fakultas</th>
            <td><?= htmlspecialchars($mahasiswa['fakultas'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Universitas</th>
            <td><?= htmlspecialchars($mahasiswa['universitas'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
    </tbody>
</table>
