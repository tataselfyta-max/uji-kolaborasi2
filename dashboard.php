<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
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

// Get statistics
$totalAgenda = $result->num_rows;
$today = date('Y-m-d');
$sqlToday = "SELECT COUNT(*) as today_count FROM agenda WHERE tanggal = '$today'";
$resultToday = $conn->query($sqlToday);
$todayCount = $resultToday->fetch_assoc()['today_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Agenda Management</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; display: flex; }
        .sidebar { width: 250px; background-color: #333; color: white; padding: 20px; height: 100vh; position: fixed; left: 0; top: 0; overflow-y: auto; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 10px; margin-bottom: 10px; border-radius: 4px; }
        .sidebar a:hover { background-color: #555; }
        .sidebar .stats { background: #444; padding: 15px; border-radius: 8px; margin-top: 20px; }
        .sidebar .stats h3 { margin-top: 0; color: #4CAF50; }
        .sidebar .stats p { font-size: 24px; margin: 5px 0; color: white; }
        .main-content { margin-left: 250px; padding: 20px; width: calc(100% - 250px); }
        .navbar { background-color: #fff; color: #333; padding: 10px; text-align: center; border-bottom: 1px solid #ddd; }
        .container { max-width: 100%; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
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
        <div class="sidebar">
        <h2>📊 Dashboard</h2>
        <a href="dashboard.php">🏠 Home</a>
        <a href="add.php">➕ Tambah Agenda</a>
        <a href="logout.php">🚪 Logout</a>
        <div class="stats">
            <h3>📅 Total Agenda</h3>
            <p><?php echo $totalAgenda; ?></p>
            <h3>📅 Agenda Hari Ini</h3>
            <p><?php echo $todayCount; ?></p>
        </div>
    </div>
    <div class="main-content">
        <div class="navbar">
            <h2>Agenda Management System</h2>
        </div>
        <div class="container">
        <div class="welcome">
            👋 Selamat datang, <?php echo $_SESSION['username']; ?> | <a href="dashboard.php">📊 Dashboard</a> | <a href="add.php">➕ Tambah Agenda</a> | <a href="logout.php">🚪 Logout</a>
        </div>
        <h1>Dashboard - Daftar Agenda</h1>

        <?php
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $sqlTomorrow = "SELECT COUNT(*) as tomorrow_count FROM agenda WHERE tanggal = '$tomorrow'";
        $resultTomorrow = $conn->query($sqlTomorrow);
        $tomorrowCount = $resultTomorrow->fetch_assoc()['tomorrow_count'];

        if ($todayCount > 0) {
            echo '<div style="background: #FFF3CD; color: #856404; padding: 8px; border-radius: 4px; margin-bottom: 15px; text-align: center; border: 1px solid #FFEAA7;">';
            echo '<small>Anda memiliki ' . $todayCount . ' agenda hari ini</small>';
            echo '</div>';
        }

        if ($tomorrowCount > 0) {
            echo '<div style="background: #D1ECF1; color: #0C5460; padding: 8px; border-radius: 4px; margin-bottom: 15px; text-align: center; border: 1px solid #B8DAFF;">';
            echo '<small>Anda memiliki ' . $tomorrowCount . ' agenda besok</small>';
            echo '</div>';
        }
        ?>

        <div style="display: flex; justify-content: space-around; margin-bottom: 20px;">
            <div style="background: #4CAF50; color: white; padding: 20px; border-radius: 8px; text-align: center; width: 200px;">
                <h3>Total Agenda</h3>
                <p style="font-size: 24px; margin: 0;"><?php echo $totalAgenda; ?></p>
            </div>
            <div style="background: #2196F3; color: white; padding: 20px; border-radius: 8px; text-align: center; width: 200px;">
                <h3>Agenda Hari Ini</h3>
                <p style="font-size: 24px; margin: 0;"><?php echo $todayCount; ?></p>
            </div>
        </div>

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
                echo "<a href='edit.php?id=" . $row["id"] . "' class='edit'>✏️ Edit</a>";
                echo "<a href='delete.php?id=" . $row["id"] . "' class='delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus?\")'>🗑️ Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Tidak ada data agenda</td></tr>";
        }
        ?>
        </table>
        </div>
    </div>

    <script>
        window.onload = function() {
            <?php
            if ($todayCount > 0) {
                echo "alert('Pengingat: Anda memiliki $todayCount agenda hari ini!');";
            }
            if ($tomorrowCount > 0) {
                echo "setTimeout(function() { alert('Info: Anda memiliki $tomorrowCount agenda besok!'); }, 500);";
            }
            ?>
        };
    </script>

    <?php $conn->close(); ?>
</body>
</html>
