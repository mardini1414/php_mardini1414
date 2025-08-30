<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nama'])) {
        $_SESSION['nama'] = $_POST['nama'];
    }
    if (isset($_POST['umur'])) {
        $_SESSION['umur'] = $_POST['umur'];
    }
    if (isset($_POST['hobi'])) {
        $_SESSION['hobi'] = $_POST['hobi'];
    }
}

$nama = $_SESSION['nama'];
$umur = $_SESSION['umur'];
$hobi = $_SESSION['hobi'];
?>

<!DOCTYPE html>
<html>

<body>
    <form method="POST">

        <?php if (!$nama): ?>
            <label>Nama Anda:</label>
            <input type="text" name="nama" required>
            <br><br>
        <?php elseif (!$umur): ?>
            <label>Umur Anda:</label>
            <input type="number" name="umur" required>
            <br><br>
        <?php elseif (!$hobi): ?>
            <label>Hobi Anda:</label>
            <input type="text" name="hobi" required>
            <br><br>
        <?php endif; ?>

        <?php if (!$nama || !$umur || !$hobi): ?>
            <button type="submit">SUBMIT</button>
        <?php endif; ?>
    </form>

    <?php if ($nama && $umur && $hobi): ?>
        Nama: <?= htmlspecialchars($nama) ?><br>
        Umur: <?= htmlspecialchars($umur) ?><br>
        Hobi: <?= htmlspecialchars($hobi) ?><br>

        <?php
        $_SESSION = [];
        ?>
    <?php endif; ?>

</body>

</html>