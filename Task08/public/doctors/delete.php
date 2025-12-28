<?php
require_once __DIR__ . '/../../src/db.php';

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit($id)) {
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT full_name FROM Employee WHERE employee_id = ?");
$stmt->execute([$id]);
$doctor = $stmt->fetch();

if (!$doctor) {
    header('Location: ../index.php');
    exit;
}

if ($_POST['confirm'] ?? false) {
    try {
        $pdo->prepare("DELETE FROM Employee WHERE employee_id = ?")->execute([$id]);
    } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'FOREIGN KEY')) {
            die('Нельзя удалить врача: существуют связанные записи (график или услуги).');
        }
        throw $e;
    }
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удаление врача</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .btn { padding: 8px 16px; background: #d32f2f; color: white; border: none; cursor: pointer; margin-right: 10px; }
        .back { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Подтверждение удаления</h2>
    <p>Вы действительно хотите удалить врача:<br>
       <strong><?= htmlspecialchars($doctor['full_name']) ?></strong>?</p>
    <p style="color: #d32f2f; font-weight: bold;">Внимание: удаление невозможно, если у врача есть записи в графике или оказанные услуги.</p>

    <form method="POST" style="margin: 15px 0;">
        <button type="submit" name="confirm" value="1" class="btn">Да, удалить</button>
        <a href="../index.php" class="back">Отмена</a>
    </form>
</body>
</html>