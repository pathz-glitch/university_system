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

echo "<h2>เพิ่มชื่ออาจารย์</h2>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept = $_POST['department'];

    $sql = "INSERT INTO Teacher (first_name, last_name, email, phone, department) 
            VALUES ('$first','$last','$email','$phone','$dept')";
    
    if ($conn->query($sql) === TRUE) {
        echo "เพิ่มอาจารย์สำเร็จ";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="post">
    ชื่อ: <input type="text" name="first_name"><br><br>
    นามสกุล: <input type="text" name="last_name"><br><br>
    อีเมล: <input type="email" name="email"><br><br>
    เบอร์: <input type="text" name="phone"><br><br>
    ภาควิชา: <input type="text" name="department"><br><br>
    <input type="submit" value="บันทึก">
    <input type="reset" value="รีเซ็ต">
</form>

<a href="list_teacher.php">กลับไปหน้ารายชื่ออาจารย์</a>