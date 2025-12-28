<?php
require_once __DIR__ . '/../../src/db.php';

$id = $_GET['id'] ?? null;
$doctor_id = $_GET['doctor_id'] ?? null;
if (!$id || !ctype_digit($id) || !$doctor_id || !ctype_digit($doctor_id)) {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT patient_name, work_start, actual_price FROM WorkRecord WHERE work_id = ?");
$stmt->execute([$id]);
$work = $stmt->fetch();
if (!$work) {
    header("Location: index.php?doctor_id=$doctor_id");
    exit;
}

if ($_POST['confirm'] ?? false) {
    $pdo->prepare("DELETE FROM WorkRecord WHERE work_id = ?")->execute([$id]);
    header("Location: index.php?doctor_id=$doctor_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить оказанную услугу</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .btn { padding: 8px 16px; background: #d32f2f; color: white; border: none; cursor: pointer; margin-right: 10px; }
        .back { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Удалить оказанную услугу?</h2>
    <p>
        Пациент: <strong><?= htmlspecialchars($work['patient_name']) ?></strong><br>
        Дата: <?= htmlspecialchars($work['work_start']) ?><br>
        Стоимость: <?= number_format($work['actual_price'], 2, ',', ' ') ?> руб.
    </p>

    <form method="POST">
        <button type="submit" name="confirm" value="1" class="btn">Да, удалить</button>
        <a href="index.php?doctor_id=<?= $doctor_id ?>" class="back">Отмена</a>
    </form>
</body>
</html>