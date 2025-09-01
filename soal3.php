<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_soal3";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$nama   = isset($_GET['nama']) ? $conn->real_escape_string($_GET['nama']) : '';
$alamat = isset($_GET['alamat']) ? $conn->real_escape_string($_GET['alamat']) : '';
$hobi   = isset($_GET['hobi']) ? $conn->real_escape_string($_GET['hobi']) : '';

$sql = "
    SELECT p.id, p.nama, p.alamat, GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobi
    FROM person p
    LEFT JOIN hobi h ON p.id = h.person_id
    WHERE 1=1
";

if ($nama != '') {
    $sql .= " AND p.nama LIKE '%$nama%'";
}
if ($alamat != '') {
    $sql .= " AND p.alamat LIKE '%$alamat%'";
}

$sql .= " GROUP BY p.id, p.nama, p.alamat";

if ($hobi != '') {
    $sql .= " HAVING GROUP_CONCAT(h.hobi SEPARATOR ', ') LIKE '%$hobi%'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>SOAL 3</title>
    <style>
        table { width: 80%; }
        th, td { border: 1px solid black; padding: 5px;}
    </style>
</head>
<body>

<h2 style="text-align:center;">Soal 3</h2>

<form method="GET">
    <input type="text" name="nama" placeholder="Cari Nama" value="<?= htmlspecialchars($nama) ?>">
    <input type="text" name="alamat" placeholder="Cari Alamat" value="<?= htmlspecialchars($alamat) ?>">
    <input type="text" name="hobi" placeholder="Cari Hobi" value="<?= htmlspecialchars($hobi) ?>">
    <button type="submit">SEARCH</button>
</form>

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Hobi</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td><?= htmlspecialchars($row['hobi']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" style="text-align:center;">Tidak ada data ditemukan</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>