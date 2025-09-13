<?php
echo "<!DOCTYPE html>
<html lang='th'>
<head>
<meta charset='UTF-8'>
<title>University Management System</title>
<style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
    h1 { background: #2c3e50; color: white; padding: 20px; margin: 0; text-align: center; }
    ul { list-style: none; padding: 0; margin: 40px auto; width: 300px; }
    li { margin: 15px 0; }
    a { display: block; padding: 12px; background: #3498db; color: white; text-decoration: none; border-radius: 6px; text-align: center; }
    a:hover { background: #2980b9; }
</style>
</head>
<body>
    <h1>University Management System</h1>
    <ul>
        <li><a href='add_student.php'>👨‍🎓 เพิ่มรายชื่อนักศึกษา</a></li>
        <li><a href='list_student.php'>📋 รายชื่อนักศึกษา</a></li>
        <li><a href='add_teacher.php'>🧑‍🏫 เพิ่มรายชื่ออาจารย์</a></li>
        <li><a href='list_teacher.php'>📋 รายชื่ออาจารย์</a></li>
        <li><a href='add_subject.php'>📖 เพิ่มรายวิชา</a></li>
        <li><a href='list_subject.php'>📋 รายวิชา</a></li>
        <li><a href='add_registration.php'>🗳️ เพิ่มการลงทะเบียน</a></li>
        <li><a href='list_registration.php'>📋 รายการลงทะเบียน</a></li>
    </ul>
</body>
</html>";
?>