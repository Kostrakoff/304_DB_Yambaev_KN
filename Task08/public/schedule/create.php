<?php
require_once __DIR__ . '/../../src/db.php';

$doctor_id = $_GET['doctor_id'] ?? null;
if (!$doctor_id || !ctype_digit($doctor_id)) {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT full_name FROM Employee WHERE employee_id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();
if (!$doctor) {
    header('Location: ../index.php');
    exit;
}

// Получаем кабинеты и услуги
$boxes = $pdo->query("SELECT box_id, number FROM DentalBox ORDER BY number")->fetchAll();
$services = $pdo->query("SELECT service_id, name FROM Service ORDER BY name")->fetchAll();

$error = '';
$patient_name = '';
$booking_time = date('Y-m-d\TH:i');
$box_id = '';
$service_id = '';
$status = 'planned';

if ($_POST) {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $booking_time = $_POST['booking_time'] ?? '';
    $box_id = $_POST['box_id'] ?? '';
    $service_id = $_POST['service_id'] ?? '';
    $status = $_POST['status'] ?? 'planned';

    if ($patient_name && $booking_time && ctype_digit($box_id) && ctype_digit($service_id)) {
        $stmt = $pdo->prepare("
            INSERT INTO Booking (employee_id, box_id, service_id, patient_name, booking_time, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        try {
            $stmt->execute([$doctor_id, $box_id, $service_id, $patient_name, $booking_time, $status]);
            header("Location: index.php?doctor_id=$doctor_id");
            exit;
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'UNIQUE constraint failed')) {
                $error = 'Конфликт времени: кабинет уже занят в это время.';
            } else {
                $error = 'Ошибка при сохранении: ' . $e->getMessage();
            }
        }
    } else {
        $error = 'Заполните все обязательные поля.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить запись в график</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        label { display: block; margin: 12px 0 4px; }
        input, select { padding: 6px; width: 300px; }
        .btn { padding: 8px 16px; background: #28a745; color: white; border: none; cursor: pointer; margin-top: 10px; }
        .back { display: inline-block; margin-top: 15px; color: #007bff; text-decoration: none; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Добавить запись для: <?= htmlspecialchars($doctor['full_name']) ?></h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Имя пациента:
            <input type="text" name="patient_name" value="<?= htmlspecialchars($patient_name) ?>" required>
        </label>
        <label>Дата и время (формат: ГГГГ-ММ-ДД ЧЧ:ММ):
            <input type="datetime-local" name="booking_time" value="<?= htmlspecialchars($booking_time) ?>" required>
        </label>
        <label>Кабинет:
            <select name="box_id" required>
                <option value="">— Выберите —</option>
                <?php foreach ($boxes as $box): ?>
                    <option value="<?= $box['box_id'] ?>" <?= $box_id == $box['box_id'] ? 'selected' : '' ?>>
                        Кабинет №<?= $box['number'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Услуга:
            <select name="service_id" required>
                <option value="">— Выберите —</option>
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
        <button type="submit" class="btn">Добавить запись</button>
    </form>

    <a href="index.php?doctor_id=<?= $doctor_id ?>" class="back">← Назад к графику</a>
</body>
</html>