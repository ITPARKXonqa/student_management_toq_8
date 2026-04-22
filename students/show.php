<?php
include "../config/db.php";
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id = ?";
$data = $conn->prepare($sql);
$data->execute([$id]);
$student = $data->fetch();  ?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Student ma'lumotlari</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-btn:hover {
            background: #0069d9;
        }
    </style>
</head>
<body>  
    <div class="container">
        <h2>Student ma'lumotlari</h2>
        <p><strong>Ism:</strong> <?= $student['first_name']; ?></p>
        <p><strong>Familiya:</strong> <?= $student['last_name']; ?></p>
        <p><strong>Yosh:</strong> <?= $student['age']; ?></p>
        <p><strong>Sinf:</strong> <?= $student['class_name']; ?></p>
        <p><strong>Telefon:</strong> <?= $student['phone']; ?></p>
        <p><strong>Manzil:</strong> <?= $student['address']; ?></p>

        <a href="index.php" class="back-btn">Orqaga</a>
    </div>
</body>        
