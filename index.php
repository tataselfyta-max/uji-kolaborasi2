<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>

<?php
// Create tables if not exists
$createUsersTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";
if ($conn->query($createUsersTable) === FALSE) {
    die("Error creating users table: " . $conn->error);
}

$createAgendaTable = "CREATE TABLE IF NOT EXISTS agenda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no VARCHAR(50) NOT NULL,
    agenda VARCHAR(255) NOT NULL,
    hari VARCHAR(20) NOT NULL,
    tanggal DATE NOT NULL
)";
if ($conn->query($createAgendaTable) === FALSE) {
    die("Error creating agenda table: " . $conn->error);
}

// Insert default user if not exists
$checkUser = "SELECT * FROM users WHERE username='admin'";
$userResult = $conn->query($checkUser);
if ($userResult->num_rows == 0) {
    $hashedPassword = password_hash('admin', PASSWORD_DEFAULT);
    $insertUser = "INSERT INTO users (username, password) VALUES ('admin', '$hashedPassword')";
    if ($conn->query($insertUser) === FALSE) {
        die("Error inserting default user: " . $conn->error);
    }
}

$sql = "SELECT * FROM agenda";
$result = $conn->query($sql);
if (!$result) {
    die("Error: " . $sql . "<br>" . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Agenda</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .navbar { background-color: #333; color: white; padding: 10px; text-align: center; }
        .navbar a { color: white; text-decoration: none; margin: 0 15px; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        a { text-decoration: none; padding: 8px 12px; margin: 2px; display: inline-block; border-radius: 4px; }
        .add { background-color: #4CAF50; color: white; }
        .edit { background-color: #2196F3; color: white; }
        .delete { background-color: #f44336; color: white; }
        .welcome { text-align: right; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Agenda Management System</h2>
    </div>
    <div class="container">
        <div class="welcome">
            Selamat datang, <?php echo $_SESSION['username']; ?> | <a href="index.php">Dashboard</a> | <a href="add.php">Tambah Agenda</a> | <a href="logout.php">Logout</a>
        </div>
        <h1>Daftar Agenda</h1>
        <a href="add.php" class="add">Tambah Agenda</a>
        <table>
        <tr>
            <th>No</th>
            <th>Agenda</th>
            <th>Hari</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["no"] . "</td>";
                echo "<td>" . $row["agenda"] . "</td>";
                echo "<td>" . $row["hari"] . "</td>";
                echo "<td>" . $row["tanggal"] . "</td>";
                echo "<td>";
                echo "<a href='edit.php?id=" . $row["id"] . "' class='edit'>Edit</a>";
                echo "<a href='delete.php?id=" . $row["id"] . "' class='delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus?\")'>Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Tidak ada data agenda</td></tr>";
        }
        ?>
        </table>
    </div>
    <?php $conn->close(); ?>
</body>
</html>
