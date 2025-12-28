<?php
require_once __DIR__ . '/../../src/db.php';

$id = $_GET['id'] ?? null;
$doctor_id = $_GET['doctor_id'] ?? null;
if (!$id || !ctype_digit($id) || !$doctor_id || !ctype_digit($doctor_id)) {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM Booking WHERE booking_id = ?");
$stmt->execute([$id]);
$booking = $stmt->fetch();
if (!$booking || $booking['employee_id'] != $doctor_id) {
    header("Location: index.php?doctor_id=$doctor_id");
    exit;
}

$boxes = $pdo->query("SELECT box_id, number FROM DentalBox ORDER BY number")->fetchAll();
$services = $pdo->query("SELECT service_id, name FROM Service ORDER BY name")->fetchAll();

$error = '';
if ($_POST) {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $booking_time = $_POST['booking_time'] ?? '';
    $box_id = $_POST['box_id'] ?? '';
    $service_id = $_POST['service_id'] ?? '';
    $status = $_POST['status'] ?? 'planned';

    if ($patient_name && $booking_time && ctype_digit($box_id) && ctype_digit($service_id)) {
        $stmt = $pdo->prepare("
            UPDATE Booking
            SET box_id = ?, service_id = ?, patient_name = ?, booking_time = ?, status = ?
            WHERE booking_id = ?
        ");
        try {
            $stmt->execute([$box_id, $service_id, $patient_name, $booking_time, $status, $id]);
            header("Location: index.php?doctor_id=$doctor_id");
            exit;
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'UNIQUE constraint failed')) {
                $error = 'Конфликт времени: кабинет уже занят в это время.';
            } else {
                $error = 'Ошибка при сохранении.';
            }
        }
    } else {
        $error = 'Заполните все обязательные поля.';
    }
} else {
    $patient_name = $booking['patient_name'];
    $booking_time = (new DateTime($booking['booking_time']))->format('Y-m-d\TH:i');
    $box_id = $booking['box_id'];
    $service_id = $booking['service_id'];
    $status = $booking['status'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать запись</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        label { display: block; margin: 12px 0 4px; }
        input, select { padding: 6px; width: 300px; }
        .btn { padding: 8px 16px; background: #17a2b8; color: white; border: none; cursor: pointer; margin-top: 10px; }
        .back { display: inline-block; margin-top: 15px; color: #007bff; text-decoration: none; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Редактировать запись</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Имя пациента:
            <input type="text" name="patient_name" value="<?= htmlspecialchars($patient_name) ?>" required>
        </label>
        <label>Дата и время:
            <input type="datetime-local" name="booking_time" value="<?= htmlspecialchars($booking_time) ?>" required>
        </label>
        <label>Кабинет:
            <select name="box_id" required>
                <?php foreach ($boxes as $box): ?>
                    <option value="<?= $box['box_id'] ?>" <?= $box_id == $box['box_id'] ? 'selected' : '' ?>>
                        Кабинет №<?= $box['number'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Услуга:
            <select name="service_id" required>
                <?php foreach ($services as $s): ?>
                    <option value="<?= $s['service_id'] ?>" <?= $service_id == $s['service_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Статус:
            <select name="status">
                <option value="planned" <?= $status === 'planned' ? 'selected' : '' ?>>Запланировано</option>
                <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Выполнено</option>
                <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Отменено</option>
            </select>
        </label>
        <br>
        <button type="submit" class="btn">Сохранить</button>
    </form>

    <a href="index.php?doctor_id=<?= $doctor_id ?>" class="back">← Назад к графику</a>
</body>
</html>