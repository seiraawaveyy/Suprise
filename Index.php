<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Masukkan Nama</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f0f8ff;
        }

        form {
            width: 90%;
            max-width: 400px;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 18px;
            font-size: 18px;
            border-radius: 12px;
            border: 2px solid #7ecbff;
            outline: none;
            color: #4da6ff;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 18px;
            font-size: 18px;
            border-radius: 12px;
            border: none;
            background: #7ecbff;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5ab8ff;
        }

        .error {
            margin-top: 15px;
            color: red;
        }
    </style>
</head>
<body>

<?php
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = strtolower(trim($_POST["nama"]));
    $allowed = ["fikri", "mijon", "onta"];

    if (in_array($nama, $allowed)) {
        header("Location: suprise.php");
        exit;
    } else {
        $error = "Nama tidak dikenali";
    }
}
?>

<form method="post">
    <input type="text" name="nama" placeholder="Masukkan nama..." required>
    <button type="submit">Submit</button>
    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
</form>

</body>
</html>
