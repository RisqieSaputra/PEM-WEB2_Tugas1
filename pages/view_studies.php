<?php
include 'config/database.php';

// Fetch all studies with level info
$sql = "SELECT s.*, l.nama as level_nama
        FROM studies s
        LEFT JOIN level l ON s.id_level = l.id
        ORDER BY s.tahun_lulus DESC";
$stmt = $pdo->query($sql);
$studies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<link rel="stylesheet" href="../assets/css/styles.css">

<!-- View Studies Page -->
<div class="card mb-4 border-0 shadow">
    <div class="card-header" style="background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%); color: white; border-radius: 10px 10px 0 0;">
        <h4 class="mb-0"><i class="bi bi-book"></i> My Educational Journey</h4>
    </div>
    <div class="card-body" style="background-color: #fff5f7;">
        <?php if (empty($studies)): ?>
            <div class="alert alert-warning">No study records found.</div>
        <?php else: ?>

            <!-- Menggunakan ROW dan COL-LG-4 untuk membuat grid 3 kolom -->
            <div class="row g-4">
                <?php foreach ($studies as $study): ?>

                    <!-- col-lg-4 = 3 kolom di layar besar, col-md-6 = 2 kolom di layar sedang, col-12 = 1 kolom di HP -->
                    <div class="col-lg-4 col-md-6 col-12">
                        <!-- Tambahkan h-100 agar tinggi card rata di setiap barisnya -->
                        <div class="card study-card h-100">

                            <!-- GAMBAR DI POSISI ATAS -->
                            <?php if (!empty($study['foto_sekolah'])): ?>
                                <img src="<?php echo htmlspecialchars(str_replace('uploads/', '../assets/uploads/', $study['foto_sekolah'])); ?>" class="card-img-top study-img" alt="<?php echo htmlspecialchars($study['nama']); ?>">
                            <?php else: ?>
                                <!-- Placeholder jika tidak ada gambar -->
                                <div class="card-img-top study-img d-flex justify-content-center align-items-center" style="background-color: #ffe4e8;">
                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>

                            <!-- TEKS KETERANGAN DI BAWAH GAMBAR -->
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-2" style="color: #c44569; font-weight: 600;">
                                    <?php echo htmlspecialchars($study['nama']); ?>
                                </h5>
                                <p class="card-text mb-1">
                                    <strong><i class="bi bi-mortarboard-fill me-1"></i>Level:</strong> 
                                    <?php echo htmlspecialchars($study['level_nama'] ?? 'N/A'); ?>
                                </p>
                                <p class="card-text mb-1">
                                    <strong><i class="bi bi-calendar-check me-1"></i>Tahun Lulus:</strong> 
                                    <?php echo htmlspecialchars($study['tahun_lulus']); ?>
                                </p>
                                <p class="card-text mt-2" style="font-size: 0.9rem; color: #666;">
                                    <?php echo htmlspecialchars($study['keterangan']); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>
</div>
