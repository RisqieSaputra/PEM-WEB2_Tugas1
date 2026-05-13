<?php
$host = 'localhost';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Drop the database
    echo "Dropping database tugas_1_db...<br>";
    $pdo->exec("DROP DATABASE IF EXISTS tugas_1_db");
    echo "Database dropped successfully.<br><br>";

    // Create the database
    echo "Creating database tugas_1_db...<br>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS tugas_1_db");
    $pdo->exec("USE tugas_1_db");
    echo "Database created successfully.<br><br>";

    // Create 'level' table as per prompt (id, nama)
    echo "Creating 'level' table...<br>";
    $sql = "CREATE TABLE IF NOT EXISTS level (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(50) NOT NULL
    )";
    $pdo->exec($sql);
    echo "Table 'level' created successfully.<br>";

    // Create 'studies' table as per prompt (id, nama, id_level [FK], keterangan, tahun_lulus, foto_sekolah)
    echo "Creating 'studies' table...<br>";
    $sql = "CREATE TABLE IF NOT EXISTS studies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        id_level INT NOT NULL,
        keterangan TEXT,
        tahun_lulus YEAR,
        foto_sekolah VARCHAR(255),
        FOREIGN KEY (id_level) REFERENCES level(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);
    echo "Table 'studies' created successfully.<br>";

    // Create users table for authentication
    echo "Creating 'users' table...<br>";
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Table 'users' created successfully.<br><br>";

    // Insert default levels
    echo "Inserting default levels...<br>";
    $sql = "INSERT INTO level (nama) VALUES ('TK'), ('SD'), ('SMP'), ('SMA'), ('Universitas')";
    $pdo->exec($sql);
    echo "Default levels inserted.<br>";

    // Insert default studies
    echo "Inserting default studies...<br>";
    $sql = "INSERT INTO studies (nama, id_level, keterangan, tahun_lulus) VALUES 
        ('TK Harapan Bangsa', 1, 'Taman Kanak-kanak pertama saya', 2006),
        ('SD Negeri 1 Jakarta', 2, 'Sekolah Dasar dengan prestasi akademik yang baik', 2012),
        ('SMP Negeri 5 Jakarta', 3, 'Sekolah Menengah Pertama dengan aktivitas ekstrakurikuler', 2015),
        ('SMA Negeri 3 Jakarta', 4, 'Sekolah Menengah Atas dengan jurusan IPA', 2018),
        ('Universitas Indonesia', 5, 'Fakultas Ilmu Komputer, Jurusan Teknik Informatika', 2022)";
    $pdo->exec($sql);
    echo "Default studies inserted.<br>";

    // Insert default users (passwords hashed)
    echo "Creating default users...<br>";
    $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password, role) VALUES ('admin', ?, 'admin')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$passwordHash]);

    $passwordHash2 = password_hash('user123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password, role) VALUES ('user', ?, 'user')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$passwordHash2]);
    echo "Default users created.<br><br>";

    echo "<h3>Database reset completed successfully!</h3><br>";
    echo "<strong>Tables created:</strong> level, studies, users<br>";
    echo "<strong>Default login (Admin):</strong><br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br><br>";
    echo "<strong>Default login (User):</strong><br>";
    echo "Username: user<br>";
    echo "Password: user123<br><br>";
    echo "<a href='../index.php'>Go to Home Page</a>";
} catch (PDOException $e) {
    die("Reset failed: " . $e->getMessage());
}
?>
