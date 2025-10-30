<?php
// Membuat array 2 dimensi
$mahasiswa = [
    ["Jaka", "22001", "Informatika"],
    ["Sinta", "22002", "Sistem Informasi"],
    ["Budi", "22003", "Teknik Komputer"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>
    <h3>Data Mahasiswa</h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
        </tr>
        <?php
        // Menampilkan data mahasiswa
        for ($i = 0; $i < count($mahasiswa); $i++) {
            echo "<tr>";
            echo "<td>" . ($i + 1) . "</td>";
            echo "<td>" . $mahasiswa[$i][0] . "</td>";
            echo "<td>" . $mahasiswa[$i][1] . "</td>";
            echo "<td>" . $mahasiswa[$i][2] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
