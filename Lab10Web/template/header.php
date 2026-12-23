<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<?php include __DIR__ . '/sidebar.php'; ?>
<main class="container flex-grow-1 my-3 my-md-4">
    <div class="card shadow-sm">
        <div class="card-body p-3 p-md-4">
        <?php tampilkanFlash(); ?>
