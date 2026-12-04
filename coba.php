<?php
session_start();
// koneksi ke database
$host = "localhost";
$dbname ="portofolio";
$surname = "root";
$password = "";
$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8",
    $surname,
    $password 
);

//mengecek apakah formulir dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //mengambil data dari formulir 
    $nama = $_POST["nama"];
    $tanggal_lahir = $_POST["tanggal_lahir"];
    $alamat = $_POST["alamat"];
    $hobi = $_POST["hobi"];
    $pendidikan = $_POST["pendidikan"];

    $image = $_FILES["image"]["name"];
    $stmp = $_FILES["image"] ["tmp_name"];

    move_uploaded_file($tmp, "image/".$image);
    $sql = "INSERT INTO informasi (nama, tanggal_lahir, alamat, hobi, pendidikan, image) VALUES (?, ?, ?, ?, ?, ?)";
     
    $simpan = $pdo-> prepare ($sql);
    $simpan->execute([
        $nama,
        $tanggal_lahir, 
        $alamat, 
        $hobi,
        $pendidikan, 
        $image
    ]);

    //mengambil id data baru yang disimpan
    $id = $pdo->lastInsertID();

    //mengambil data dari database
    $cari = $pdo-> prepare(
        "SELECT * FROM informasi WHERE id = ?"
    );
    $cari->execute([$id]);
    $data = $cari->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Portofolio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Portofolio</h1>
    <form method="post" action="coba.php" 
    enctype="multipart/form-data">
      <label>Nama Lengkap: </label>
      <input type="text" name="nama" required><br>

      <label>Tanggal Lahir: </label>
      <input type="date" name="tanggal_lahir" required><br>

      <label>Alamat: </label>
      <input type="text" name="alamat" required><br>

      <label>Hobi: </label>
      <input type="text" name="hobi" required><br>

      <label>Pendidikan: </label>
      <input type="text" name="pendidikan" required><br>

      <label>Foto Profil: </label>
      <input type="file" name="image" accept="image/*" required><br>

      <button type="submit" value="Simpan">Simpan</button>



    </form> 

<a herf="portofolio.html">Lihat Project </a>
<p>&copy; 2026 Mutiara Tunjung Laras</p>

</ul>
</body>
</html>