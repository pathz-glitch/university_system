<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: list_subject.php');
    exit();
}

$id = intval($_GET['id']);

$teachers = $conn->query('SELECT teacher_id, first_name, last_name FROM Teacher');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['subject_name'] ?? '';
    $credits = intval($_POST['credits'] ?? 0);
    $teacher_id = intval($_POST['teacher_id'] ?? 0);

    $stmt = $conn->prepare('UPDATE Subject SET subject_name = ?, credits = ?, teacher_id = ? WHERE subject_id = ?');
    $stmt->bind_param('siii', $name, $credits, $teacher_id, $id);
    $stmt->execute();

    header('Location: list_subject.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM Subject WHERE subject_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$subject = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        form {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #4CAF50;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
    </style>
<meta charset="utf-8"><title>แก้ไขรายวิชา</title></head>
<body>
<h2>แก้ไขรายวิชา</h2>
<form method="post">
    ชื่อวิชา: <input type="text" name="subject_name" value="<?= htmlspecialchars($subject['subject_name']) ?>" required><br>
    หน่วยกิต: <input type="number" name="credits" value="<?= htmlspecialchars($subject['credits']) ?>"><br>
    อาจารย์ผู้สอน:
    <select name="teacher_id">
        <option value="0">-- เลือก --</option>
        <?php
        while ($t = $teachers->fetch_assoc()) {
            $sel = ($t['teacher_id'] == $subject['teacher_id']) ? 'selected' : '';
            echo "<option value=\"{$t['teacher_id']}\" $sel>{$t['first_name']} {$t['last_name']}</option>";
        }
        ?>
    </select><br><br>
    <button type="submit">บันทึก</button>
</form>
</body>
</html>
