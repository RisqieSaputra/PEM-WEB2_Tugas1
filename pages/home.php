<?php
?>
<link rel="stylesheet" href="../assets/css/styles.css">
<style>
    .profile-inner-card {
        border: 2px solid #ff9a9e;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(255, 154, 158, 0.15);
        background-color: #fff;
        transition: all 0.3s ease-in-out;
        padding: 20px;
    }

    .profile-inner-card:hover {
        transform: translateX(5px);
        border-color: #ff6b9d;
        box-shadow: 0 8px 15px rgba(255, 107, 157, 0.3);
    }

    .section-title {
        color: #c44569;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 1.2rem;
    }

    .profile-card-body {
        padding: 30px !important;
    }

    .profile-inner-card h3 {
        font-size: 2rem !important;
    }

    .profile-inner-card p {
        font-size: 1rem;
    }

    .profile-inner-card li {
        font-size: 1rem;
        padding: 5px 0;
    }
</style>

<!-- Home Page with Card Horizontal Profile for Risqi Eka Saputra -->
<div class="card mb-4 border-0 shadow">
    <div class="card-header" style="background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%); color: white; border-radius: 10px 10px 0 0;">
        <h4 class="mb-0"><i class="bi bi-person-badge"></i> My Profile</h4>
    </div>
    <div class="card-body" style="background-color: #fff5f7;"> <!-- Latar belakang diubah sedikit pink muda -->
        <div class="row g-4">
            <!-- Bagian Kiri: Foto Profil -->
            <div class="col-md-4">
                <div class="card profile-inner-card h-100">
                    <div class="card-body p-0 d-flex justify-content-center align-items-center">
                        <img src="assets/uploads/pp-profil.jpeg" class="img-fluid rounded h-100" alt="Profile Photo" style="width: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/300x400?text=Profile+Photo'">
                    </div>
                </div>
            </div>

            <!-- Bagian Kanan: Konten Teks yang Dibagi Menjadi Beberapa Card -->
            <div class="col-md-8">

                <!-- Card 1: Nama & Role -->
                <div class="card profile-inner-card mb-3">
                    <div class="card-body pb-3">
                        <h3 class="mb-1" style="color: #c44569; font-weight: bold;">Risqi Eka Saputra</h3>
                        <p class="text-muted mb-0"><i class="bi bi-briefcase me-2"></i>Web Developer & Public Speaker | Information Systems Student</p>
                    </div>
                </div>

                <!-- Card 2: About Me -->
                <div class="card profile-inner-card mb-3">
                    <div class="card-body">
                        <h5 class="section-title"><i class="bi bi-person-lines-fill me-2"></i>About Me</h5>
                        <p class="mb-0" style="color: #555; line-height: 1.6;">Hello! I'm a passionate web developer and student currently pursuing my degree in Information Systems. I love creating beautiful and functional websites that help people connect and share information.</p>
                    </div>
                </div>

                <!-- Card 3: Personal Information -->
                <div class="card profile-inner-card mb-3">
                    <div class="card-body">
                        <h5 class="section-title"><i class="bi bi-info-circle me-2"></i>Personal Information</h5>
                        <ul class="list-unstyled mb-0" style="color: #555;">
                            <li class="mb-2"><i class="bi bi-calendar text-danger me-2"></i> <strong>Date of Birth:</strong> June 22, 2009</li>
                            <li class="mb-2"><i class="bi bi-geo-alt text-danger me-2"></i> <strong>Location:</strong> Depok, Indonesia</li>
                            <li class="mb-2"><i class="bi bi-envelope text-danger me-2"></i> <strong>Email:</strong> risqie.sptr22@gmail.com</li>
                            <li><i class="bi bi-telephone text-danger me-2"></i> <strong>Phone:</strong> +62 858 1438 9093</li>
                        </ul>
                    </div>
                </div>

                <!-- Card 4: Skills -->
                <div class="card profile-inner-card">
                    <div class="card-body">
                        <h5 class="section-title"><i class="bi bi-code-slash me-2"></i>Skills</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge px-3 py-2" style="background-color: #ff6b9d;">Speaker</span>
                            <span class="badge px-3 py-2" style="background-color: #c44569;">Public Speaking</span>
                            <span class="badge px-3 py-2" style="background-color: #ff9a9e; color: #333;">Teamwork</span>
                            <span class="badge px-3 py-2" style="background-color: #ff6b9d;">Leadership</span>
                            <span class="badge px-3 py-2" style="background-color: #c44569;">Problem Solving</span>
                            <span class="badge px-3 py-2" style="background-color: #ff9a9e; color: #333;">Communication</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>