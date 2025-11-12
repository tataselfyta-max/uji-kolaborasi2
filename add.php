<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $no = $_POST['no'];
    $agenda = $_POST['agenda'];
    $hari = $_POST['hari'];
    $tanggal = $_POST['tanggal'];

    $sql = "INSERT INTO agenda (no, agenda, hari, tanggal) VALUES ('$no', '$agenda', '$hari', '$tanggal')";

    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Agenda</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .navbar { background-color: #333; color: white; padding: 10px; text-align: center; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        form { max-width: 400px; margin: auto; }
        label { display: block; margin-top: 15px; color: #555; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer; margin-top: 20px; width: 100%; border-radius: 4px; }
        button:hover { background-color: #45a049; }
        a { display: inline-block; margin-top: 20px; text-decoration: none; color: #2196F3; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Agenda Management System</h2>
    </div>
    <div class="container">
        <h1>Tambah Agenda</h1>
        <form method="post" action="">
            <label for="no">No:</label>
            <input type="text" id="no" name="no" required>

            <label for="agenda">Agenda:</label>
            <input type="text" id="agenda" name="agenda" required>

            <label for="hari">Hari:</label>
            <select id="hari" name="hari" required>
                <option value="">Pilih Hari</option>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
                <option value="Minggu">Minggu</option>
            </select>

            <label for="tanggal">Tanggal:</label>
            <input type="date" id="tanggal" name="tanggal" required>

            <button type="submit">Simpan</button>
        </form>
        <a href="dashboard.php">Kembali</a>
    </div>
</body>
</html>
