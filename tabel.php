<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kecamatan di Kabupaten Sleman</title>
</head>
<body>

<h2>Daftar Kecamatan di Kabupaten Sleman</h2>

<?php
// Membuat array daftar kecamatan di Kabupaten Sleman
$kecamatan = array(
    "Gamping",
    "Godean",
    "Moyudan",
    "Minggir",
    "Seyegan",
    "Mlati",
    "Depok",
    "Berbah",
    "Prambanan",
    "Kalasan",
    "Ngemplak",
    "Ngaglik",
    "Sleman",
    "Tempel",
    "Turi",
    "Pakem",
    "Cangkringan"
);
?>

<table border="1" cellspacing="0" cellpadding="5">
    <tr>
        <th>Nomor</th>
        <th>Kecamatan</th>
    </tr>
    <?php
    $no = 1;
    foreach ($kecamatan as $nama) {
        echo "<tr>";
        echo "<td>$no</td>";
        echo "<td>$nama</td>";
        echo "</tr>";
        $no++;
    }
    ?>
</table>

</body>
</html>
