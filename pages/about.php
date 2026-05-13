<?php
?>
<link rel="stylesheet" href="../assets/css/styles.css">
<style>
    .gradient-header {
        background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
        border-bottom: none;
        border-radius: 10px 10px 0 0;
    }

    .about-card-body {
        padding: 50px !important;
    }

    .accordion-body {
        padding: 35px !important;
    }

    .accordion-button {
        background-color: #fff5f7;
        color: #c44569;
        font-weight: 600;
        border: 1px solid #ffe4e8;
    }

    .accordion-button:not(.collapsed) {
        background: linear-gradient(135deg, #ff9a9e 0%, #ff6b9d 100%);
        color: white;
        box-shadow: none;
    }

    .accordion-button:focus {
        box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
        border-color: #ff6b9d;
    }

    .accordion-button:not(.collapsed)::after {
        filter: brightness(0) invert(1);
    }

    .hobby-item {
        padding: 12px 15px;
        margin: 8px 0;
        background: #ffffff;
        color: #555;
        border: 1px solid #ffe4e8;
        border-left: 5px solid #ff6b9d;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(255, 154, 158, 0.1);
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .hobby-item:hover {
        transform: translateX(5px);
        border-left-color: #c44569;
    }

    .food-item,
    .drink-item {
        padding: 8px 16px;
        margin: 4px;
        border-radius: 25px;
        display: inline-block;
        background: #ffffff;
        color: #c44569;
        border: 1px solid #ff9a9e;
        font-weight: 500;
        box-shadow: 0 2px 5px rgba(255, 154, 158, 0.15);
        transition: all 0.3s ease;
    }

    .food-item:hover,
    .drink-item:hover {
        background: #ff6b9d;
        color: white;
        border-color: #ff6b9d;
        transform: translateY(-2px);
    }

    .experience-card {
        border: 1px solid #ffe4e8;
        border-left: 5px solid #ff6b9d;
        background: #ffffff;
        color: #555;
        border-radius: 8px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .experience-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(255, 107, 157, 0.2);
        border-left-color: #c44569;
    }

    .badge {
        background: linear-gradient(135deg, #ff9a9e 0%, #ff6b9d 100%);
        color: white;
        border: none;
        font-weight: 500;
        padding: 6px 10px;
    }

    .theme-title {
        color: #c44569;
        font-weight: 700;
        margin-bottom: 15px;
    }
</style>

<div class="card shadow border-0" style="border-radius: 10px;">
    <div class="card-header gradient-header text-white py-3">
        <h4 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i> About Me</h4>
    </div>
    <div class="card-body about-card-body" style="background-color: #fcfcfc;">
        <div class="accordion" id="accordionAbout">

            <!-- Hobbies -->
            <div class="accordion-item mb-3 shadow-sm border-0 rounded">
                <h2 class="accordion-header" id="headingHobbies">
                    <button class="accordion-button rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHobbies" aria-expanded="true" aria-controls="collapseHobbies">
                        <i class="bi bi-heart-fill me-2"></i> My Hobbies
                    </button>
                </h2>
                <div id="collapseHobbies" class="accordion-collapse collapse show" aria-labelledby="headingHobbies" data-bs-parent="#accordionAbout">
                    <div class="accordion-body">
                        <h5 class="theme-title"><i class="bi bi-stars me-2"></i> What I Love to Do</h5>

                        <div class="hobby-item">
                            <i class="bi bi-water me-2" style="color: #c44569;"></i> <strong>Berenang:</strong> Menjaga kebugaran fisik dan menyegarkan pikiran di waktu luang.
                        </div>
                        <div class="hobby-item">
                            <i class="bi bi-circle-half me-2" style="color: #c44569;"></i> <strong>Tenis Meja:</strong> Melatih refleks dan ketangkasan melalui permainan yang cepat.
                        </div>
                        <div class="hobby-item">
                            <i class="bi bi-lightning-charge-fill me-2" style="color: #c44569;"></i> <strong>Parkour:</strong> Mengeksplorasi pergerakan tubuh yang efisien dan menantang batas fisik.
                        </div>
                        <div class="hobby-item">
                            <i class="bi bi-dribbble me-2" style="color: #c44569;"></i> <strong>Voli:</strong> Bermain secara tim untuk melatih kerja sama dan kelincahan di lapangan.
                        </div>
                        <div class="hobby-item">
                            <i class="bi bi-heart-pulse-fill me-2" style="color: #c44569;"></i> <strong>Calisthenics:</strong> Membangun kekuatan dan daya tahan otot menggunakan beban tubuh sendiri.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Favorite Menu -->
            <div class="accordion-item mb-3 shadow-sm border-0 rounded">
                <h2 class="accordion-header" id="headingFood">
                    <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFood" aria-expanded="false" aria-controls="collapseFood">
                        <i class="bi bi-cup-hot-fill me-2"></i> Favorite Menu
                    </button>
                </h2>
                <div id="collapseFood" class="accordion-collapse collapse" aria-labelledby="headingFood" data-bs-parent="#accordionAbout">
                    <div class="accordion-body">
                        <h5 class="theme-title"><i class="bi bi-emoji-smile me-2"></i> My Favorite Foods and Drinks</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h6 style="color: #ff6b9d; font-weight: 600;"><i class="bi bi-egg-fried-fill me-2"></i>Foods:</h6>
                                <div class="mt-2">
                                    <span class="food-item">🍜 Mie Ayam</span>
                                    <span class="food-item">🍛 Nasi Goreng</span>
                                    <span class="food-item">🍳 Telor</span>
                                    <span class="food-item">🥩 Rendang</span>
                                    <span class="food-item">🍱 Nasi Padang</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 style="color: #ff6b9d; font-weight: 600;"><i class="bi bi-cup-straw-fill me-2"></i>Drinks:</h6>
                                <div class="mt-2">
                                    <span class="drink-item">☕ Kopi</span>
                                    <span class="drink-item">🥛 Susu</span>
                                    <span class="drink-item">🍫 Coklat</span>
                                    <span class="drink-item">🧃 Jus</span>
                                    <span class="drink-item">💧 Air Putih</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Organizational Experience -->
            <div class="accordion-item shadow-sm border-0 rounded">
                <h2 class="accordion-header" id="headingOrganization">
                    <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOrganization" aria-expanded="false" aria-controls="collapseOrganization">
                        <i class="bi bi-people-fill me-2"></i> Experience
                    </button>
                </h2>
                <div id="collapseOrganization" class="accordion-collapse collapse" aria-labelledby="headingOrganization" data-bs-parent="#accordionAbout">
                    <div class="accordion-body">
                        <h5 class="theme-title"><i class="bi bi-trophy-fill me-2"></i> Pengalaman Organisasi</h5>

                        <div class="timeline mt-3">
                            <div class="card mb-3 experience-card">
                                <div class="card-body">
                                    <h6 class="card-title" style="color: #c44569; font-weight: bold;">
                                        <i class="bi bi-star-fill me-2 text-warning"></i> BEM kabinet Nawasena <span class="badge ms-2" style="font-size: 0.75rem;">(2026-2027)</span>
                                    </h6>
                                    <p class="card-text">Staff Divisi Sosial Masyarakat.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge rounded-pill">Kepemimpinan</span>
                                        <span class="badge rounded-pill">Manajemen Event</span>
                                        <span class="badge rounded-pill">Komunikasi</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>