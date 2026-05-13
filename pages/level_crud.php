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
    $sql = "INSERT INTO level (nama) VALUES (?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$nama])) {
        $message = 'Level created successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error creating level!';
        $messageType = 'danger';
    }
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $sql = "UPDATE level SET nama = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$nama, $id])) {
        $message = 'Level updated successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error updating level!';
        $messageType = 'danger';
    }
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM level WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$id])) {
        $message = 'Level deleted successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error deleting level!';
        $messageType = 'danger';
    }
}

// Fetch all levels
$levelData = [];
try {
    $stmt = $pdo->query("SELECT * FROM level ORDER BY nama ASC");
    $levelData = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo $e->getMessage();
    exit();
}

// Get jenjang for edit
$editLevel = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM level WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $editLevel = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!-- Jenjang CRUD Page -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Manage Jenjang</h4>
    </div>
    <div class="card-body">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><?php echo $editLevel ? 'Edit Jenjang' : 'Add New Jenjang'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?php echo $editLevel ? 'update' : 'create'; ?>">
                    <?php if ($editLevel): ?>
                        <input type="hidden" name="id" value="<?php echo $editLevel['id']; ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Jenjang Name</label>
                        <input type="text" class="form-control" id="nama" name="nama"
                            value="<?php echo $editLevel ? htmlspecialchars($editLevel['nama']) : ''; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <?php echo $editLevel ? 'Update' : 'Add Jenjang'; ?>
                    </button>
                    <?php if ($editLevel): ?>
                        <a href="index.php?page=jenjang_crud" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">List of Jenjang</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Jenjang Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($levelData as $level): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($level['id']); ?></td>
                                <td><?php echo htmlspecialchars($level['nama']); ?></td>
                                <td>
                                    <a href="index.php?page=level_crud&action=edit&id=<?php echo $level['id']; ?>"
                                        class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="index.php?page=level_crud&action=delete&id=<?php echo $level['id']; ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this level?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>