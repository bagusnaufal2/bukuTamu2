<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Buku Tamu</h1>
    <form action="simpan.php" method="POST">
        <label>Nama:</label>
        <input type="text" name="nama" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Pesan:</label>
        <input type="text" name="pesan" required><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>