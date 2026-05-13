<?php
?>
<link rel="stylesheet" href="../assets/css/styles.css">
<style>
    .sticky-sidebar {
        position: -webkit-sticky;
        position: sticky;
        top: 15px;
        z-index: 1000;
        align-self: flex-start;
    }

    .sidebar-card {
        border: 1px solid #ff9a9e;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(255, 154, 158, 0.15);
        background-color: #fff;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        /* Tambahkan baris di bawah ini agar kartu memanjang ke bawah */
        min-height: 70vh;
    }

    .sidebar-header {
        background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
        color: white;
        border: none;
        padding: 15px;
    }

    .sidebar-link {
        color: #555;
        border-color: #ffe4e8;
        transition: all 0.3s ease;
        padding: 14px 20px;
        font-size: 1.05rem;
    }

    .sidebar-link:hover {
        background-color: #fff5f7;
        color: #c44569;
        padding-left: 30px;
        font-weight: 500;
    }

    .owner-info-box {
        background-color: #fff5f7;
        border-bottom: 1px solid #ffe4e8;
        padding: 25px 20px;
    }
</style>

<!-- Wrapper Sticky -->
<div class="sticky-sidebar">

    <!-- Sidebar Card: Quick Links & Owner Info -->
    <div class="card sidebar-card">

        <!-- Bagian Owner Info dipindahkan ke atas -->
        <div class="owner-info-box">
            <h6 class="fw-bold mb-3" style="color: #c44569;">
                <i class="bi bi-person-badge me-2"></i> Owner Details
            </h6>

            <div class="d-flex align-items-center mb-4">
                <i class="bi bi-person-circle text-danger me-3" style="font-size: 3rem;"></i>
                <div>
                    <h5 class="mb-0 fw-bold" style="color: #444; font-size: 1.15rem;">Risqi Eka Saputra</h5>
                    <span class="badge rounded-pill mt-1" style="background-color: #ff9a9e; color: #fff;">Sistem Informasi</span>
                </div>
            </div>

            <ul class="list-unstyled mb-0" style="font-size: 0.9rem; color: #555;">
                <li class="mb-3">
                    <i class="bi bi-geo-alt-fill text-danger me-3"></i> Depok, Indonesia
                </li>
                <li class="mb-3">
                    <i class="bi bi-envelope-fill text-danger me-3"></i> risqi@example.com
                </li>
                <li>
                    <i class="bi bi-telephone-fill text-danger me-3"></i> +62 812 3456 7890
                </li>
            </ul>
        </div>

        <!-- Header Menu -->
        <div class="card-header sidebar-header">
            <h5 class="mb-0 fw-bold"><i class="bi bi-list me-2"></i> Quick Links</h5>
        </div>

        <!-- Daftar Menu -->
        <div class="list-group list-group-flush">
            <a href="index.php?page=home" class="list-group-item list-group-item-action sidebar-link">
                <i class="bi bi-house-door me-3 text-danger"></i> Home
            </a>
            <a href="index.php?page=about" class="list-group-item list-group-item-action sidebar-link">
                <i class="bi bi-person me-3 text-danger"></i> About Me
            </a>
            <a href="index.php?page=contact" class="list-group-item list-group-item-action sidebar-link">
                <i class="bi bi-envelope me-3 text-danger"></i> Contact Me
            </a>
            <a href="index.php?page=view_studies" class="list-group-item list-group-item-action sidebar-link">
                <i class="bi bi-book me-3 text-danger"></i> My Studies
            </a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?page=level_crud" class="list-group-item list-group-item-action sidebar-link">
                    <i class="bi bi-diagram-3 me-3 text-danger"></i> Manage Jenjang
                </a>
                <a href="index.php?page=studies_crud" class="list-group-item list-group-item-action sidebar-link">
                    <i class="bi bi-building-add me-3 text-danger"></i> Manage Pendidikan
                </a>
            <?php endif; ?>
        </div>

    </div>
</div>