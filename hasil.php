<?php
// koneksi ke database
$host = "localhost";
$dbname ="portofolio";
$surname = "root";
$password = "";

$pdo = new PDO (
    "mysql:host=$host;dbname=$dbname;charset=utf8",
    $surname,
    $password
);

// mengambil data dari database
$sql = "SELECT * FROM informasi ORDER BY id DESC LIMIT 1";
$cari = $pdo->prepare($sql);
$cari->execute();

// menampung hasil data 
$data = $cari->fetch(PDO::FETCH_ASSOC);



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

    <?php if ($data) { ?>
    <img src="mylov.jpg/<?php echo htmlspecialchars($data
    ["image"])?>" alt="foto profil">

    
    <p>Mahasiswa</p>
<h3> Data Diri</h3>
<ul>
    <li><strong>Nama:</strong><?php echo htmlspecialchars($data
    ["nama"])?></li>
    <li><strong>Tanggal Lahir:</strong><?php echo htmlspecialchars($data
    ["tanggal_lahir"])?></li>
    <li><strong>Alamat:</strong><?php echo htmlspecialchars($data
    ["alamat"])?></li>
    <li><strong>Hobi:</strong><?php echo htmlspecialchars($data
    ["hobi"])?></li>
     <li><strong>Pendidikan:</strong><?php echo htmlspecialchars($data
    ["pendidikan"])?></li>
</ul>

<?php } else { ?>
    <p>Belum ada data disimpan</p>
<?php } ?>


<a herf="coba.php">Kembali ke formulir </a>

<p>&copy; 2026 Mutiara Tunjung Laras</p>

</body>
</html>