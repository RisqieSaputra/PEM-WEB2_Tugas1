<?php
?>
<link rel="stylesheet" href="../assets/css/styles.css">
<style>
    .contact-wrapper {
        background-color: #fff5f7;
    }

    .social-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background-color: #fff;
        border: 2px solid #ff9a9e;
        border-radius: 25px;
        box-shadow: 0 8px 20px rgba(255, 154, 158, 0.15);
        height: 100%;
        padding: 20px 0;
    }

    .social-card:hover {
        transform: translateY(-15px);
        border-color: #ff6b9d;
        box-shadow:
            0 20px 40px rgba(255, 107, 157, 0.6),
            0 0 30px rgba(255, 107, 157, 0.5),
            0 0 15px rgba(255, 107, 157, 0.3);
    }

    .icon-wrapper {
        transition: transform 0.3s ease;
        display: inline-block;
        padding: 15px;
        border-radius: 50%;
        background-color: #fff0f3;
        margin-bottom: 10px;
    }

    .social-card:hover .icon-wrapper {
        transform: scale(1.15) rotate(5deg);
        background-color: #ffe4e8;
    }

    .social-card .card-title {
        font-size: 1.5rem;
        font-weight: bold;
        color: #c44569;
    }

    .social-card .card-text {
        font-size: 1rem;
    }

    .btn-custom {
        border-width: 2px;
        background-color: transparent;
        transition: all 0.3s ease;
    }

    .btn-ig {
        border-color: #E4405F;
        color: #E4405F;
    }

    .btn-ig:hover {
        background-color: #E4405F;
        color: #fff;
    }

    .btn-wa {
        border-color: #25D366;
        color: #25D366;
    }

    .btn-wa:hover {
        background-color: #25D366;
        color: #fff;
    }

    .btn-email {
        border-color: #EA4335;
        color: #EA4335;
    }

    .btn-email:hover {
        background-color: #EA4335;
        color: #fff;
    }

    .btn-fb {
        border-color: #1877F2;
        color: #1877F2;
    }

    .btn-fb:hover {
        background-color: #1877F2;
        color: #fff;
    }

    .btn-gh {
        border-color: #333333;
        color: #333333;
    }

    .btn-gh:hover {
        background-color: #333333;
        color: #fff;
    }

    .btn-tg {
        border-color: #229ED9;
        color: #229ED9;
    }

    .btn-tg:hover {
        background-color: #229ED9;
        color: #fff;
    }
</style>

<!-- Contact Me Page with Bigger & Livelier Cards -->
<div class="card mb-4 border-0 shadow-sm">
    <div class="card-header rounded-top py-3" style="background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%); color: white; border: none;">
        <h4 class="mb-0 fw-bold"><i class="bi bi-envelope-paper me-2"></i> Let's Connect!</h4>
    </div>
    <div class="card-body contact-wrapper p-4 p-md-5">
        <p class="card-text text-muted mb-5 text-center fs-5">Silakan hubungi saya melalui berbagai platform media sosial di bawah ini:</p>

        <div class="row g-4 justify-content-center">

            <!-- Instagram -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card social-card">
                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-instagram" style="font-size: 4rem; color: #E4405F;"></i>
                        </div>
                        <h5 class="card-title mt-2">Instagram</h5>
                        <p class="card-text text-muted">Follow my daily updates</p>
                        <!-- Menggunakan class btn-custom dan btn-ig -->
                        <a href="https://instagram.com/risqiieka._" target="_blank" class="btn btn-custom btn-ig btn-md mt-auto rounded-pill px-5 fw-bold">@risqiieka._</a>
                    </div>
                </div>
            </div>

            <!-- WhatsApp -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card social-card">
                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-whatsapp" style="font-size: 4rem; color: #25D366;"></i>
                        </div>
                        <h5 class="card-title mt-2">WhatsApp</h5>
                        <p class="card-text text-muted">Chat with me directly</p>
                        <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-custom btn-wa btn-md mt-auto rounded-pill px-5 fw-bold">Chat Now</a>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card social-card">
                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-envelope-fill" style="font-size: 4rem; color: #EA4335;"></i>
                        </div>
                        <h5 class="card-title mt-2">Email</h5>
                        <p class="card-text text-muted">Send me an email</p>
                        <a href="mailto:johndoe@example.com" class="btn btn-custom btn-email btn-md mt-auto rounded-pill px-5 fw-bold">Send Email</a>
                    </div>
                </div>
            </div>

            <!-- Facebook (Menggantikan LinkedIn) -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card social-card">
                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-facebook" style="font-size: 4rem; color: #1877F2;"></i>
                        </div>
                        <h5 class="card-title mt-2">Facebook</h5>
                        <p class="card-text text-muted">Add me as a friend</p>
                        <a href="https://facebook.com" target="_blank" class="btn btn-custom btn-fb btn-md mt-auto rounded-pill px-5 fw-bold">Add Friend</a>
                    </div>
                </div>
            </div>

            <!-- GitHub -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card social-card">
                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-github" style="font-size: 4rem; color: #333333;"></i>
                        </div>
                        <h5 class="card-title mt-2">GitHub</h5>
                        <p class="card-text text-muted">Check out my projects</p>
                        <a href="https://github.com" target="_blank" class="btn btn-custom btn-gh btn-md mt-auto rounded-pill px-5 fw-bold">@risqiieka._</a>
                    </div>
                </div>
            </div>

            <!-- Telegram -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card social-card">
                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                        <div class="icon-wrapper">
                            <i class="bi bi-telegram" style="font-size: 4rem; color: #229ED9;"></i>
                        </div>
                        <h5 class="card-title mt-2">Telegram</h5>
                        <p class="card-text text-muted">Send me a fast message</p>
                        <a href="https://t.me/username" target="_blank" class="btn btn-custom btn-tg btn-md mt-auto rounded-pill px-5 fw-bold">Message</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>