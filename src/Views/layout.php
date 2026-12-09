<?php

declare(strict_types=1);

$pageTitle = (string) ($title ?? 'MVC OOP PHP');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #1f2937; }
        header { background: #0f766e; color: #fff; padding: 16px 24px; }
        header a { color: #ccfbf1; margin-right: 16px; text-decoration: none; font-weight: bold; }
        header a:hover { text-decoration: underline; }
        main { max-width: 900px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px 12px; text-align: left; }
        th { background: #f9fafb; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #0f766e; color: #fff; }
        .btn-warning { background: #d97706; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-secondary { background: #6b7280; color: #fff; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .inline-form { display: inline; }
    </style>
</head>
<body>
<header>
    <nav>
        <a href="/">Daftar Item</a>
        <a href="/items/create">Tambah Item</a>
        <a href="/about">Info / Identitas</a>
    </nav>
</header>
<main>
    <?php require $viewPath; ?>
</main>
</body>
</html>
