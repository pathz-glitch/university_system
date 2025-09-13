<head>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        a.button {
            padding: 6px 12px;
            margin: 2px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
        }
        a.edit {
            background: #2196F3;
        }
        a.delete {
            background: #f44336;
        }
    </style>
</head>
<?php
include 'db.php';

$sql = "SELECT s.student_id, s.first_name, s.last_name, s.email, t.first_name AS teacher_first, t.last_name AS teacher_last
        FROM Student s
        LEFT JOIN Teacher t ON s.teacher_id = t.teacher_id";
$result = $conn->query($sql);

echo "<h2>รายชื่อนักเรียน</h2>";
echo "<a href='add_student.php'>เพิ่มนักศึกษา</a><br><br>";
echo "<table border='1' cellpadding='5'>
        <tr><th>ID</th><th>ชื่อ</th><th>นามสกุล</th><th>Email</th><th>อาจารย์ที่ปรึกษา</th><th>จัดการ</th></tr>";

while ($row = $result->fetch_assoc()) {
    $id = $row['student_id'];
    echo "<tr>
            <td>{$row['student_id']}</td>
            <td>{$row['first_name']}</td>
            <td>{$row['last_name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['teacher_first']} {$row['teacher_last']}</td>
            <td>
                <a href='edit_student.php?id={$id}'>แก้ไข</a> |
                <a href='delete_student.php?id={$id}' onclick=\"return confirm('ยืนยันการลบนักศึกษา ID {$id}?')\">ลบ</a>
            </td>
          </tr>";
}
echo "</table>";
?><br><br>

<a href="add_registration.php">ไปสู่หน้าการลงทะเบียนเรียน</a>