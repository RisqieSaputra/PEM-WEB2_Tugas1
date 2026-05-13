<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check authentication
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}

include 'config/database.php';

$message = '';
$messageType = '';

// Handle Create
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create') {
    $nama = $_POST['nama'];
    $id_level = $_POST['id_level'];
    $keterangan = $_POST['keterangan'];
    $tahun_lulus = $_POST['tahun_lulus'];
    
    // Handle file upload
    $foto_sekolah = '';
    if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] == 0) {
        $uploadDir = '../assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = time() . '_' . $_FILES['foto_sekolah']['name'];
        $uploadFile = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], $uploadFile)) {
            $foto_sekolah = $uploadFile;
        }
    }

    try {
        $sql = "INSERT INTO studies (nama, id_level, keterangan, tahun_lulus, foto_sekolah) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $id_level, $keterangan, $tahun_lulus, $foto_sekolah]);
        $message = 'Study added successfully!';
        $messageType = 'success';
    } catch (Exception $e) {
        $message = 'Error adding study: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $id_level = $_POST['id_level'];
    $keterangan = $_POST['keterangan'];
    $tahun_lulus = $_POST['tahun_lulus'];
    
    // Handle file upload
    $foto_sekolah = $_POST['existing_foto'];
    if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] == 0) {
        $uploadDir = '../assets/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = time() . '_' . $_FILES['foto_sekolah']['name'];
        $uploadFile = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], $uploadFile)) {
            $foto_sekolah = $uploadFile;
        }
    }

    try {
        $sql = "UPDATE studies SET nama = ?, id_level = ?, keterangan = ?, tahun_lulus = ?, foto_sekolah = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $id_level, $keterangan, $tahun_lulus, $foto_sekolah, $id]);
        $message = 'Study updated successfully!';
        $messageType = 'success';
    } catch (Exception $e) {
        $message = 'Error updating study: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $sql = "DELETE FROM studies WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $message = 'Study deleted successfully!';
        $messageType = 'success';
    } catch (Exception $e) {
        $message = 'Error deleting study: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Fetch all studies
$studiesData = [];
try {
    $sql = "SELECT s.*, l.nama as level_nama FROM studies s LEFT JOIN level l ON s.id_level = l.id ORDER BY s.tahun_lulus DESC";
    $stmt = $pdo->query($sql);
    $studiesData = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = 'Error fetching studies: ' . $e->getMessage();
    $messageType = 'danger';
}

// Fetch level options
$levelOptions = [];
try {
    $stmt = $pdo->query("SELECT id, nama FROM level ORDER BY nama ASC");
    $levelOptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = 'Error fetching levels: ' . $e->getMessage();
    $messageType = 'danger';
}

// Get study for edit
$editStudy = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM studies WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $editStudy = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<link rel="stylesheet" href="../assets/css/styles.css">
<div class="container mt-4">
    <h2 class="mb-4">Manage Studies</h2>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><?php echo $editStudy ? 'Edit Study' : 'Add New Study'; ?></h5>
        </div>
        <div class="card-body">
            <form action="index.php?page=studies_crud" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo $editStudy ? 'update' : 'create'; ?>">
                <?php if ($editStudy): ?>
                    <input type="hidden" name="id" value="<?php echo $editStudy['id']; ?>">
                    <input type="hidden" name="existing_foto" value="<?php echo $editStudy['foto_sekolah'] ?? ''; ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label for="id_level" class="form-label">Level</label>
                    <select class="form-select" id="id_level" name="id_level" required>
                        <option value="">Select Level</option>
                        <?php foreach ($levelOptions as $level): ?>
                            <option value="<?php echo $level['id']; ?>" <?php echo (isset($editStudy['id_level']) && $editStudy['id_level'] == $level['id']) ? 'selected' : ''; ?>>
                                <?php echo $level['nama']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Sekolah</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $editStudy['nama'] ?? ''; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?php echo $editStudy['keterangan'] ?? ''; ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="tahun_lulus" class="form-label">Tahun Lulus</label>
                    <input type="number" class="form-control" id="tahun_lulus" name="tahun_lulus" value="<?php echo $editStudy['tahun_lulus'] ?? ''; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="foto_sekolah" class="form-label">Foto Sekolah</label>
                    <input type="file" class="form-control" id="foto_sekolah" name="foto_sekolah">
                    <?php if (isset($editStudy['foto_sekolah']) && $editStudy['foto_sekolah']): ?>
                        <div class="mt-2">
                            Current: <img src="<?php echo htmlspecialchars(str_replace('uploads/', '../assets/uploads/', $editStudy['foto_sekolah'])); ?>" alt="Foto Sekolah" width="100">
                        </div>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i> <?php echo $editStudy ? 'Update' : 'Add'; ?> Study
                </button>
                <?php if ($editStudy): ?>
                    <a href="index.php?page=studies_crud" class="btn btn-secondary"><i class="bi bi-x-circle me-2"></i> Cancel</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Daftar Studies</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Level</th>
                            <th>Nama Sekolah</th>
                            <th>Keterangan</th>
                            <th>Tahun Lulus</th>
                            <th>Foto</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($studiesData)): ?>
                            <tr>
                                <td colspan="6" class="text-center">No study data found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($studiesData as $data): ?>
                                <tr>
                                    <td><?php echo $data['level_nama']; ?></td>
                                    <td><?php echo $data['nama']; ?></td>
                                    <td><?php echo $data['keterangan']; ?></td>
                                    <td><?php echo $data['tahun_lulus']; ?></td>
                                    <td>
                                        <?php if ($data['foto_sekolah']): ?>
                                            <img src="<?php echo htmlspecialchars(str_replace('uploads/', '../assets/uploads/', $data['foto_sekolah'])); ?>" alt="Foto Sekolah" width="50">
                                        <?php else: ?>
                                            No Photo
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="index.php?page=studies_crud&action=edit&id=<?php echo $data['id']; ?>" class="btn btn-warning btn-sm me-1"><i class="bi bi-pencil"></i> Edit</a>
                                        <a href="index.php?page=studies_crud&action=delete&id=<?php echo $data['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');"><i class="bi bi-trash"></i> Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
