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

$sql = "SELECT r.registration_id, s.first_name AS student_first, s.last_name AS student_last, sub.subject_name, r.semester, r.year
        FROM Registration r
        LEFT JOIN Student s ON r.student_id = s.student_id
        LEFT JOIN Subject sub ON r.subject_id = sub.subject_id";
$result = $conn->query($sql);

echo "<h2>รายการลงทะเบียน</h2>";
echo "<a href='add_registration.php'>เพิ่มการลงทะเบียน</a><br><br>";
echo "<table border='1' cellpadding='5'><tr><th>ID</th><th>นักศึกษา</th><th>วิชา</th><th>เทอม</th><th>ปี</th><th>จัดการ</th></tr>";
while ($row = $result->fetch_assoc()) {
    $id = $row['registration_id'];
    echo "<tr>
            <td>{$row['registration_id']}</td>
            <td>{$row['student_first']} {$row['student_last']}</td>
            <td>{$row['subject_name']}</td>
            <td>{$row['semester']}</td>
            <td>{$row['year']}</td>
            <td>
                <a href='edit_registration.php?id={$id}'>แก้ไข</a> | 
                <a href='delete_registration.php?id={$id}' onclick=\"return confirm('ยืนยันการลบการลงทะเบียน ID {$id}?')\">ลบ</a>
            </td>
          </tr>";
}
echo "</table>";
?>