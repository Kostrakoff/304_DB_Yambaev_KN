<?php
require_once __DIR__ . '/../src/db.php';

$stmt = $pdo->query("
    SELECT employee_id, full_name, specialization
    FROM Employee
    ORDER BY full_name
");
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Врачи клиники</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { margin: 0 6px; text-decoration: none; color: #0066cc; }
        .btn-add { display: inline-block; margin-top: 10px; padding: 8px 16px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Список врачей стоматологической клиники</h1>

    <table>
        <thead>
            <tr>
                <th>ФИО</th>
                <th>Специализация</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($doctors as $doc): ?>
                <tr>
                    <td><?= htmlspecialchars($doc['full_name']) ?></td>
                    <td><?= htmlspecialchars($doc['specialization']) ?></td>
                    <td class="actions">
                        <a href="doctors/edit.php?id=<?= $doc['employee_id'] ?>">Редактировать</a>
                        <a href="doctors/delete.php?id=<?= $doc['employee_id'] ?>" style="color: #d32f2f;">Удалить</a>
                        <a href="schedule/index.php?doctor_id=<?= $doc['employee_id'] ?>">График</a>
                        <a href="services/index.php?doctor_id=<?= $doc['employee_id'] ?>">Оказанные услуги</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="doctors/create.php" class="btn-add">Добавить врача</a>
</body>
</html>