<?php
?>
<link rel="stylesheet" href="../assets/css/styles.css">
<style>
    .navbar-nav {
        align-items: center;
    }

    .navbar-brand {
        font-size: 1.5rem !important;
        font-weight: 800 !important;
        letter-spacing: 0.5px;
    }

    .nav-link {
        font-size: 1.1rem !important;
        font-weight: 600 !important;
        color: rgba(255, 255, 255, 0.9) !important;
        margin: 0 10px;
        transition: all 0.3s ease;
    }

    .nav-link:hover {
        color: #fff !important;
        text-shadow: 0px 0px 10px rgba(255, 255, 255, 0.4);
        transform: scale(1.05);
    }

    .admin-profile-btn {
        background-color: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.4);
        border-radius: 50px;
        padding: 10px 25px !important;
        margin-left: 15px;
        font-weight: 700 !important;
        font-size: 1.05rem !important;
        transition: all 0.3s ease-in-out;
        color: white !important;
    }

    .admin-profile-btn:hover {
        background-color: rgba(255, 255, 255, 0.35);
        border-color: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transform: translateY(-2px);
    }

    .admin-profile-btn i {
        font-size: 1.2rem;
        margin-right: 8px;
        vertical-align: middle;
    }

    .dropdown-menu {
        border-radius: 12px;
        padding: 10px;
        font-weight: 500;
    }
</style>

<!-- Menu with Bootstrap Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3"> <!-- Menambah py-3 agar navbar lebih lebar -->
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php?page=home">My Website</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=about">About Me</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=contact">Contact Me</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        My Studies
                    </a>
                    <ul class="dropdown-menu border-0 shadow-lg" aria-labelledby="navbarDropdown">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a class="dropdown-item" href="index.php?page=level_crud">Manage Jenjang</a></li>
                            <li><a class="dropdown-item" href="index.php?page=studies_crud">Manage Pendidikan</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="index.php?page=view_studies">View Studies</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item" href="index.php?page=view_studies">View Studies</a></li>
                            <li><a class="dropdown-item disabled" href="#">Manage Jenjang (Login Required)</a></li>
                            <li><a class="dropdown-item disabled" href="#">Manage Pendidikan (Login Required)</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle admin-profile-btn" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item text-danger fw-semibold" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link admin-profile-btn" href="index.php?page=login"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>