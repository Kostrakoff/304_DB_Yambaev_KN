<?php
require_once __DIR__ . '/../../src/db.php';

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit($id)) {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM Employee WHERE employee_id = ?");
$stmt->execute([$id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    header('Location: ../index.php');
    exit;
}

$error = '';
$full_name = $doctor['full_name'];
$specialization = $doctor['specialization'];
$hire_date = $doctor['hire_date'];
$commission_percent = $doctor['commission_percent'];

if ($_POST) {
    $full_name = trim($_POST['full_name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $hire_date = $_POST['hire_date'] ?? $doctor['hire_date'];
    $commission_percent = $_POST['commission_percent'] ?? '0';

    if ($full_name && $specialization && is_numeric($commission_percent)) {
        $comm = (float)$commission_percent;
        if ($comm >= 0 && $comm <= 100) {
            $stmt = $pdo->prepare("
                UPDATE Employee
                SET full_name = ?, specialization = ?, hire_date = ?, commission_percent = ?
                WHERE employee_id = ?
            ");
            $stmt->execute([$full_name, $specialization, $hire_date, $comm, $id]);
            header('Location: ../index.php');
            exit;
        }
    }
    $error = 'Проверьте корректность данных (комиссия от 0 до 100).';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать врача</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        label { display: block; margin: 12px 0 4px; }
        input { padding: 6px; width: 300px; }
        .btn { padding: 8px 16px; background: #17a2b8; color: white; border: none; cursor: pointer; margin-top: 10px; }
        .back { display: inline-block; margin-top: 15px; color: #007bff; text-decoration: none; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Редактировать врача</h1>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>ФИО:
            <input type="text" name="full_name" value="<?= htmlspecialchars($full_name) ?>" required>
        </label>
        <label>Специализация:
            <input type="text" name="specialization" value="<?= htmlspecialchars($specialization) ?>" required>
        </label>
        <label>Дата приёма на работу:
            <input type="date" name="hire_date" value="<?= htmlspecialchars($hire_date) ?>" required>
        </label>
        <label>Процент комиссии (%):
            <input type="number" step="0.1" min="0" max="100" name="commission_percent"
                   value="<?= htmlspecialchars($commission_percent) ?>" required>
        </label>
        <br>
        <button type="submit" class="btn">Сохранить изменения</button>
    </form>

    <a href="../index.php" class="back">← Назад к списку врачей</a>
</body>
</html>