<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: list_teacher.php');
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $dept = $_POST['department'] ?? '';

    $stmt = $conn->prepare('UPDATE Teacher SET first_name = ?, last_name = ?, email = ?, phone = ?, department = ? WHERE teacher_id = ?');
    $stmt->bind_param('sssssi', $first, $last, $email, $phone, $dept, $id);
    $stmt->execute();

    header('Location: list_teacher.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM Teacher WHERE teacher_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();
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
<meta charset="utf-8"><title>แก้ไขข้อมูลอาจารย์</title></head>
<body>
<h2>แก้ไขข้อมูลอาจารย์</h2>
<form method="post">
    ชื่อ: <input type="text" name="first_name" value="<?= htmlspecialchars($teacher['first_name']) ?>" required><br>
    นามสกุล: <input type="text" name="last_name" value="<?= htmlspecialchars($teacher['last_name']) ?>" required><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($teacher['email']) ?>"><br>
    เบอร์โทร: <input type="text" name="phone" value="<?= htmlspecialchars($teacher['phone']) ?>"><br>
    ภาควิชา: <input type="text" name="department" value="<?= htmlspecialchars($teacher['department']) ?>"><br><br>
    <button type="submit">บันทึก</button>
</form>
</body>
</html>
