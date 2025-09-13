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

echo "<h2>เพิ่มชื่อนักศึกษา</h2>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $birth = $_POST['birth'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $teacher_id = $_POST['teacher_id'];

    $sql = "INSERT INTO Student (first_name, last_name, birth, email, phone, address, teacher_id) 
            VALUES ('$first','$last','$birth','$email','$phone','$address','$teacher_id')";
    
    if ($conn->query($sql) === TRUE) {
        echo "เพิ่มนักเรียนสำเร็จ";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="post">
    ชื่อ: <input type="text" name="first_name"></t>
    นามสกุล: <input type="text" name="last_name"><br><br>
    วันเกิด: <input type="date" name="birth"><br><br>
    อีเมล: <input type="email" name="email"><br><br>
    เบอร์: <input type="text" name="phone"><br><br>
    ที่อยู่: <input type="text" name="address"><br><br>
    ที่ปรึกษา: <select name="teacher_id">
        <option value="">เลือกอาจารย์</option>
        <?php
        $teacher_sql = "SELECT * FROM Teacher";
        $teacher_result = $conn->query($teacher_sql);
        while ($teacher = $teacher_result->fetch_assoc()) {
            echo "<option value='{$teacher['teacher_id']}'>{$teacher['first_name']} {$teacher['last_name']}</option>";
        }
        ?><br><br>
    </select><br><br>
    <input type="submit" value="บันทึก">
    <input type="reset" value="รีเซ็ต">
</form>

<a href="list_student.php">กลับไปหน้ารายชื่อนักศึกษา</a>