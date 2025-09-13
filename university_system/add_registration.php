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
</head>
<?php
include 'db.php';

echo "<h2>เพิ่มการลงทะเบียน</h2>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $semester = $_POST['semester'];
    $year = $_POST['year'];

    $sql = "INSERT INTO Registration (student_id, subject_id, semester, year) 
            VALUES ('$student_id','$subject_id','$semester','$year')";
    
    if ($conn->query($sql) === TRUE) {
        echo "เพิ่มการลงทะเบียนสำเร็จ";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="post">
    รหัสนักเรียน: <select name="student_id">
        <option value="">เลือกนักเรียน</option>
        <?php
        $student_sql = "SELECT * FROM Student";
        $student_result = $conn->query($student_sql);
        while ($student = $student_result->fetch_assoc()) {
            echo "<option value='{$student['student_id']}'>{$student['first_name']} {$student['last_name']}</option>";
        }
        ?>
    </select><br><br>

    รหัสวิชา: <select name="subject_id">
        <option value="">เลือกวิชา</option>
        <?php
        $subject_sql = "SELECT * FROM Subject";
        $subject_result = $conn->query($subject_sql);
        while ($subject = $subject_result->fetch_assoc()) {
            echo "<option value='{$subject['subject_id']}'>{$subject['subject_name']}</option>";
        }
        ?>
    </select><br><br>

    ภาคเรียนที่: <input type="text" name="semester"><br><br>
    ปีการศึกษา: <input type="number" name="year"><br><br>
    <input type="submit" value="บันทึก">
    <input type="reset" value="รีเซ็ต">
</form>

<a href="list_registration.php">กลับไปหน้ารายชื่อการลงทะเบียน</a><br>