<?php
?>
<style>
    /* ... (CSS Anda tetap sama) ... */
    .custom-carousel-caption {
        top: 0;
        bottom: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
        z-index: 2;
    }

    .custom-carousel-caption h5 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        letter-spacing: 2px;
    }

    .custom-carousel-caption p {
        font-size: 1.5rem;
        font-weight: 300;
    }

    .carousel-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        z-index: 1;
    }

    @media (max-width: 768px) {
        .custom-carousel-caption h5 {
            font-size: 2rem;
        }

        .custom-carousel-caption p {
            font-size: 1.2rem;
        }
    }
</style>

<div class="w-100 overflow-hidden rounded shadow-sm">
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators z-3">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">

            <!-- Slide 1: Contoh menggunakan folder 'assets/uploads/' -->
            <div class="carousel-item active">
                <img src="assets/uploads/slide1.jpg" class="d-block w-100" alt="Slide 1" style="height: 500px; object-fit: cover;">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption custom-carousel-caption">
                    <h5>Welcome to My Website</h5>
                    <p>Explore my journey, experiences, and studies</p>
                </div>
            </div>

            <!-- Slide 2: Pastikan nama file dan ekstensi (jpg/png) benar -->
            <div class="carousel-item">
                <img src="assets/uploads/slide2.jpg" class="d-block w-100" alt="Slide 2" style="height: 500px; object-fit: cover;">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption custom-carousel-caption">
                    <h5>About Me</h5>
                    <p>Learn more about my hobbies and experience</p>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <img src="assets/uploads/slide3.jpg" class="d-block w-100" alt="Slide 3" style="height: 500px; object-fit: cover;">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption custom-carousel-caption">
                    <h5>My Studies</h5>
                    <p>Track my educational journey to university</p>
                </div>
            </div>

        </div>
        <button class="carousel-control-prev z-3" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next z-3" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>