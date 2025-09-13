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

$sql = "SELECT * FROM Teacher";
$result = $conn->query($sql);

echo "<h2 class ='text-align:center'>รายชื่ออาจารย์</h2>";
echo "<a href='add_teacher.php'>เพิ่มอาจารย์</a><br><br>";
echo "<table border='1' cellpadding='5'><tr><th>ID</th><th>ชื่อ</th><th>นามสกุล</th><th>Email</th><th>จัดการ</th></tr>";
while ($row = $result->fetch_assoc()) {
    $id = $row['teacher_id'];
    echo "<tr>
            <td>{$row['teacher_id']}</td>
            <td>{$row['first_name']}</td>
            <td>{$row['last_name']}</td>
            <td>{$row['email']}</td>
            <td><a href='edit_teacher.php?id={$id}'>แก้ไข</a> | <a href='delete_teacher.php?id={$id}' onclick=\"return confirm('ยืนยันการลบอาจารย์ ID {$id}?')\">ลบ</a></td>
          </tr>";
}
echo "</table>";
echo "<a href='add_subject.php'>เพิ่มรายวิชา</a><br><br>";

?>