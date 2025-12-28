<?php
require_once __DIR__ . '/../../src/db.php';

$id = $_GET['id'] ?? null;
$doctor_id = $_GET['doctor_id'] ?? null;
if (!$id || !ctype_digit($id) || !$doctor_id || !ctype_digit($doctor_id)) {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT patient_name, booking_time FROM Booking WHERE booking_id = ?");
$stmt->execute([$id]);
$booking = $stmt->fetch();
if (!$booking) {
    header("Location: index.php?doctor_id=$doctor_id");
    exit;
}

if ($_POST['confirm'] ?? false) {
    $pdo->prepare("DELETE FROM Booking WHERE booking_id = ?")->execute([$id]);
    header("Location: index.php?doctor_id=$doctor_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить запись</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .btn { padding: 8px 16px; background: #d32f2f; color: white; border: none; cursor: pointer; margin-right: 10px; }
        .back { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Удалить запись?</h2>
    <p>Пациент: <strong><?= htmlspecialchars($booking['patient_name']) ?></strong><br>
       Время: <?= htmlspecialchars($booking['booking_time']) ?></p>

    <form method="POST">
        <button type="submit" name="confirm" value="1" class="btn">Да, удалить</button>
        <a href="index.php?doctor_id=<?= $doctor_id ?>" class="back">Отмена</a>
    </form>
</body>
</html>