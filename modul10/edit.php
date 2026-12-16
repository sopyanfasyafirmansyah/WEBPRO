<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT id, name, email FROM users WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Data pengguna tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
</head>
<body>
    <h2>Edit Pengguna</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">

        <label>Nama:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required><br><br>

        <button type="submit">Update</button>
    </form>
    <br>
    <a href="index.php">Kembali ke Data Pengguna</a>
</body>
</html>