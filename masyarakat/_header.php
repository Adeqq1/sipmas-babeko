<?php
/**
 * Layout Header & Sidebar Portal Masyarakat
 */
require_once __DIR__ . '/../config/database.php';
require_masyarakat();

$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Portal Masyarakat';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - SIPMAS BABEKO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
<div class="app-layout">
    <!-- Sidebar -->
    <aside class="sidebar" id="appSidebar">
        <a href="dashboard.php" class="sidebar-brand">
            <span class="brand-icon"><i class="bi bi-megaphone-fill"></i></span>
            <div>
                <div class="fw-bold lh-sm">SIPMAS BABEKO</div>
                <small class="text-white-50" style="font-size: 0.72rem;">Portal Masyarakat</small>
            </div>
        </a>

        <nav class="sidebar-nav">
            <div class="sidebar-label">Menu Utama</div>
            <a href="dashboard.php" class="sidebar-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            <a href="buat_pengaduan.php" class="sidebar-link <?= $currentPage === 'buat_pengaduan.php' ? 'active' : '' ?>">
                <i class="bi bi-pencil-square"></i>
                <span>Buat Pengaduan</span>
            </a>
            <a href="riwayat.php" class="sidebar-link <?= ($currentPage === 'riwayat.php' || $currentPage === 'detail_pengaduan.php') ? 'active' : '' ?>">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Pengaduan</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="logout.php" class="sidebar-link text-danger-emphasis" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="bi bi-box-arrow-left text-danger"></i>
                <span class="text-white">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border d-lg-none" type="button" id="sidebarToggle">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-navy"><?= e($pageTitle) ?></h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold small text-navy"><?= e($_SESSION['user_nama']) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;">Masyarakat &bull; @<?= e($_SESSION['user_username']) ?></div>
                </div>
                <span class="bg-sky-soft text-navy rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                    <i class="bi bi-person-fill"></i>
                </span>
            </div>
        </header>

        <main class="content-area">
