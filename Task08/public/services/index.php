<?php
require_once __DIR__ . '/../../src/db.php';

$doctor_id = $_GET['doctor_id'] ?? null;
if (!$doctor_id || !ctype_digit($doctor_id)) {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT w.work_id, w.patient_name, w.work_start, w.actual_price, s.name AS service_name
    FROM WorkRecord w
    JOIN Service s ON w.service_id = s.service_id
    WHERE w.employee_id = ?
    ORDER BY w.work_start DESC
");
$stmt->execute([$doctor_id]);
$works = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    <title>Оказанные услуги</title>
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
    <h2>Оказанные услуги: <?= htmlspecialchars($doctor['full_name']) ?></h2>

    <a href="../index.php" class="back">← Назад к списку врачей</a>
    <a href="create.php?doctor_id=<?= $doctor_id ?>" class="btn-add">+ Добавить услугу</a>

    <?php if ($works): ?>
        <table>
            <thead>
                <tr>
                    <th>Пациент</th>
                    <th>Дата</th>
                    <th>Услуга</th>
                    <th>Стоимость</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($works as $w): ?>
                    <tr>
                        <td><?= htmlspecialchars($w['patient_name']) ?></td>
                        <td><?= htmlspecialchars($w['work_start']) ?></td>
                        <td><?= htmlspecialchars($w['service_name']) ?></td>
                        <td><?= number_format($w['actual_price'], 2, ',', ' ') ?> руб.</td>
                        <td class="actions">
                            <a href="edit.php?id=<?= $w['work_id'] ?>&doctor_id=<?= $doctor_id ?>">Изменить</a>
                            <a href="delete.php?id=<?= $w['work_id'] ?>&doctor_id=<?= $doctor_id ?>" style="color: #d32f2f;">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Нет оказанных услуг.</p>
    <?php endif; ?>
</body>
</html>