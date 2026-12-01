
<?php
session_start();

$nama = $_SESSION['nama'];
$matrik = $_SESSION['matrik'];
$umur = $_SESSION['umur'];
$jantina = $_SESSION['jantina'];
$kursus = $_SESSION['kursus'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>
</head>
<body>

    <h2>Biodata Pelajar</h2>

    Nama: <?php echo htmlspecialchars($nama); ?>
    <br><br>

    No. Matrik: <?php echo htmlspecialchars($matrik); ?>
    <br><br>

    Umur: <?php echo htmlspecialchars($umur); ?>
    <br><br>

    Jantina: <?php echo htmlspecialchars($jantina); ?>
    <br><br>

    Kursus: <?php echo htmlspecialchars($kursus); ?>
    <br><br>

</body>
</html>
