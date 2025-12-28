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

$boxes = $pdo->query("SELECT box_id, number FROM DentalBox ORDER BY number")->fetchAll();
$services = $pdo->query("SELECT service_id, name, base_price FROM Service ORDER BY name")->fetchAll();

$error = '';
$patient_name = '';
$work_start = date('Y-m-d\TH:i');
$work_end = date('Y-m-d\TH:i', strtotime('+30 minutes'));
$box_id = '';
$service_id = '';
$actual_price = '';

if ($_POST) {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $work_start = $_POST['work_start'] ?? '';
    $work_end = $_POST['work_end'] ?? '';
    $box_id = $_POST['box_id'] ?? '';
    $service_id = $_POST['service_id'] ?? '';
    $actual_price = $_POST['actual_price'] ?? '';

    if ($patient_name && $work_start && $work_end && $actual_price && ctype_digit($box_id) && ctype_digit($service_id)) {
        if (strtotime($work_end) > strtotime($work_start)) {
            $stmt = $pdo->prepare("
                INSERT INTO WorkRecord (employee_id, service_id, box_id, patient_name, work_start, work_end, actual_price, is_paid)
                VALUES (?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([$doctor_id, $service_id, $box_id, $patient_name, $work_start, $work_end, $actual_price]);
            header("Location: index.php?doctor_id=$doctor_id");
            exit;
        } else {
            $error = 'Время окончания должно быть позже начала.';
        }
    } else {
        $error = 'Заполните все обязательные поля.';
    }
} else {
    // Предзаполнение цены при выборе услуги — через JS в реальном проекте, здесь — базовая цена
    if ($services) {
        $actual_price = $services[0]['base_price'];
        $service_id = $services[0]['service_id'];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить оказанную услугу</title>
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
    <h2>Добавить оказанную услугу для: <?= htmlspecialchars($doctor['full_name']) ?></h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Имя пациента:
            <input type="text" name="patient_name" value="<?= htmlspecialchars($patient_name) ?>" required>
        </label>
        <label>Начало (ГГГГ-ММ-ДД ЧЧ:ММ):
            <input type="datetime-local" name="work_start" value="<?= htmlspecialchars($work_start) ?>" required>
        </label>
        <label>Окончание:
            <input type="datetime-local" name="work_end" value="<?= htmlspecialchars($work_end) ?>" required>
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
        <label>Фактическая стоимость (руб.):
            <input type="number" step="0.01" min="0" name="actual_price"
                   value="<?= htmlspecialchars($actual_price) ?>" required>
        </label>
        <br>
        <button type="submit" class="btn">Добавить услугу</button>
    </form>

    <a href="index.php?doctor_id=<?= $doctor_id ?>" class="back">← Назад к списку услуг</a>
</body>
</html>