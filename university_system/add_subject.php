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

echo "<h2>เพิ่มวิชา</h2>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['subject_name'];
    $credits = intval($_POST['credits']);
    $teacher_id = intval($_POST['teacher_id']);

    $sql = "INSERT INTO Subject (subject_name, credits, teacher_id) 
            VALUES ('$name', '$credits', '$teacher_id')";
    
    if ($conn->query($sql) === TRUE) {
        echo "เพิ่มวิชาสำเร็จ";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="post">
    รายวิชา: <input type="text" name="subject_name" required><br><br>

    หน่วยกิต: <input type="number" name="credits" required><br><br>

    อาจารย์ผู้สอน:
    <select name="teacher_id" required>
        <option value="">เลือกอาจารย์</option>
        <?php
        $teacher_sql = "SELECT * FROM Teacher";
        $teacher_result = $conn->query($teacher_sql);
        while ($teacher = $teacher_result->fetch_assoc()) {
            echo "<option value='{$teacher['teacher_id']}'>{$teacher['first_name']} {$teacher['last_name']}</option>";
        }
        ?>
    </select><br><br>

    <input type="submit" value="บันทึก">
    <input type="reset" value="รีเซ็ต">
</form>

<a href="list_subject.php">กลับไปหน้ารายชื่อรายวิชา</a>