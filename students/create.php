<?php 
include "../config/db.php";
$sql = "SELECT * FROM students";
$data = $conn->prepare($sql);
$data->execute();
$students = $data->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Student qo'shish</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #007bff;
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            border: none;
            background: #007bff;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Student qo‘shish</h2>
    <form action="store.php" method="POST">
        
        <label>Ism</label>
        <input type="text" name="first_name" required>

        <label>Familiya</label>
        <input type="text" name="last_name" required>

        <label>Yosh</label>
        <input type="number" name="age" required>

        <label>Sinf</label>
        <input type="text" name="class_name" required>

        <label>Telefon</label>
        <input type="text" name="phone" required>
        <select name="teacher_id" id="">
            <?php foreach($students as $teacher): ?>
                <option value="<?= $teacher['id'] ?>"><?= $teacher['first_name'] ?> <?= $teacher['last_name'] ?></option>
            <?php endforeach; ?>
        </select>
        

        <label>Manzil</label>
        <textarea name="address" rows="3" required></textarea>

        <button type="submit">Saqlash</button>
    </form>
</div>

</body>
</html>