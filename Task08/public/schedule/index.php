<?php
require_once __DIR__ . '/../../src/db.php';

$doctor_id = $_GET['doctor_id'] ?? null;
if (!$doctor_id || !ctype_digit($doctor_id)) {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT b.booking_id, b.patient_name, b.booking_time, b.status, s.name AS service_name
    FROM Booking b
    JOIN Service s ON b.service_id = s.service_id
    WHERE b.employee_id = ?
    ORDER BY b.booking_time DESC
");
$stmt->execute([$doctor_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT full_name FROM Employee WHERE employee_id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();
if (!$doctor) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>График врача</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { margin: 0 6px; text-decoration: none; color: #0066cc; }
        .btn-add { display: inline-block; margin: 10px 0; padding: 6px 12px; background: #28a745; color: white; text-decoration: none; border-radius: 3px; }
        .back { display: inline-block; margin-bottom: 10px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h2>График врача: <?= htmlspecialchars($doctor['full_name']) ?></h2>

    <a href="../index.php" class="back">← Назад к списку врачей</a>
    <a href="create.php?doctor_id=<?= $doctor_id ?>" class="btn-add">+ Добавить запись</a>

    <?php if ($bookings): ?>
        <table>
            <thead>
                <tr>
                    <th>Пациент</th>
                    <th>Время</th>
                    <th>Услуга</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['patient_name']) ?></td>
                        <td><?= htmlspecialchars($b['booking_time']) ?></td>
                        <td><?= htmlspecialchars($b['service_name']) ?></td>
                        <td><?= htmlspecialchars($b['status']) ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?= $b['booking_id'] ?>&doctor_id=<?= $doctor_id ?>">Изменить</a>
                            <a href="delete.php?id=<?= $b['booking_id'] ?>&doctor_id=<?= $doctor_id ?>" style="color: #d32f2f;">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Нет записей в графике.</p>
    <?php endif; ?>
</body>
</html>