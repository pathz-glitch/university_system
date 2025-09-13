<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: list_registration.php');
    exit();
}

$id = intval($_GET['id']);

$students = $conn->query('SELECT student_id, first_name, last_name FROM Student');
$subjects = $conn->query('SELECT subject_id, subject_name FROM Subject');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id'] ?? 0);
    $subject_id = intval($_POST['subject_id'] ?? 0);
    $semester = $conn->real_escape_string($_POST['semester'] ?? '');
    $year = intval($_POST['year'] ?? 0);

    $sql = "UPDATE Registration SET student_id = $student_id, subject_id = $subject_id, semester = '$semester', year = $year WHERE registration_id = $id";
    $conn->query($sql);

    header('Location: list_registration.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM Registration WHERE registration_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$reg = $result->fetch_assoc();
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
<meta charset="utf-8"><title>แก้ไขการลงทะเบียน</title></head>
<body>
<h2>แก้ไขการลงทะเบียน</h2>
<form method="post">
    นักศึกษา:
    <select name="student_id">
        <?php
        while ($s = $students->fetch_assoc()) {
            $sel = ($s['student_id'] == $reg['student_id']) ? 'selected' : '';
            echo "<option value=\"{$s['student_id']}\" $sel>{$s['first_name']} {$s['last_name']}</option>";
        }
        ?>
    </select><br>
    วิชา:
    <select name="subject_id">
        <?php
        while ($su = $subjects->fetch_assoc()) {
            $sel = ($su['subject_id'] == $reg['subject_id']) ? 'selected' : '';
            echo "<option value=\"{$su['subject_id']}\" $sel>{$su['subject_name']}</option>";
        }
        ?>
    </select><br>
    เทอม: <input type="text" name="semester" value="<?= htmlspecialchars($reg['semester']) ?>"><br>
    ปี: <input type="number" name="year" value="<?= htmlspecialchars($reg['year']) ?>"><br><br>
    <button type="submit">บันทึก</button>
</form>
</body>
</html>
