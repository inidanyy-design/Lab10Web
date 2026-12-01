<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        header, footer { background: #1e293b; color: #fff; padding: 12px 20px; }
        .layout { display: flex; min-height: 70vh; }
        nav { width: 220px; background: #f1f5f9; padding: 16px; border-right: 1px solid #cbd5e1; }
        nav a { display: block; margin-bottom: 10px; color: #0f172a; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        main { flex: 1; padding: 20px; }
    </style>
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP</h1>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main>
        