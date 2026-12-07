<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?> | Vihan POS</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
<?php require __DIR__ . '/sidebar.php'; ?>
<div class="main-area">
<header class="topbar"><div><span class="eyebrow">STORE MANAGEMENT</span><h1><?= e($pageTitle) ?></h1></div><div class="user-chip"><span class="avatar"><?= strtoupper(substr($_SESSION['username'] ?? 'U',0,1)) ?></span><span><?= e($_SESSION['username'] ?? 'User') ?></span><a href="logout.php">Logout</a></div></header>
<main class="content">
