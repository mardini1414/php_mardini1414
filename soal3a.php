<?php
require 'soal3b.php';

$search_name = isset($_GET['nama']) ? $_GET['nama'] : '';
$search_alamat = isset($_GET['alamat']) ? $_GET['alamat'] : '';
$search_hobi = isset($_GET['hobi']) ? $_GET['hobi'] : '';

$persons = getPersonsWithHobi($search_name, $search_alamat, $search_hobi);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Person & Hobi</title>
</head>

<body>

    <table border="1" cellpadding="5">
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Hobi</th>
        </tr>
        <?php foreach ($persons as $person): ?>
            <tr>
                <td><?= htmlspecialchars($person['nama']) ?></td>
                <td><?= htmlspecialchars($person['alamat']) ?></td>
                <td><?= htmlspecialchars($person['hobi']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <form method="get" action="">
        Nama: <input type="text" name="nama" value="<?= htmlspecialchars($search_name) ?>"><br>
        Alamat: <input type="text" name="alamat" value="<?= htmlspecialchars($search_alamat) ?>"><br>
        Hobi: <input type="text" name="hobi" value="<?= htmlspecialchars($search_hobi) ?>"><br>
        <button type="submit">SEARCH</button>
    </form>
</body>

</html>