<?php
$nama = $_POST['nama'] ?? null;
$umur = $_POST['umur'] ?? null;
$hobi = $_POST['hobi'] ?? null;

if (!$nama) {
    echo '<form method="post">
            Nama anda: <input type="text" name="nama" required>
            <button type="submit">Submit</button>
          </form>';
} elseif (!$umur) {
    echo '<form method="post">
            <input type="hidden" name="nama" value="'.$nama.'">
            Umur anda: <input type="number" name="umur" required>
            <button type="submit">Submit</button>
          </form>';
} elseif (!$hobi) {
    echo '<form method="post">
            <input type="hidden" name="nama" value="'.$nama.'">
            <input type="hidden" name="umur" value="'.$umur.'">
            Hobi anda: <input type="text" name="hobi" required>
            <button type="submit">Submit</button>
          </form>';
} else {
    echo "<p><b>Nama:</b> $nama</p>";
    echo "<p><b>Umur:</b> $umur</p>";
    echo "<p><b>Hobi:</b> $hobi</p>";
}
?>
