<!-- template/header.php -->
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>assets/style.css">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if ($f = flash_get()): ?>
<div class="alert alert-<?= e($f["type"]) ?>"><?= e($f["msg"]) ?></div>
<?php endif; ?>
