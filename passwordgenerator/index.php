<?php
$password = "";
if (isset($_POST['generatePassword'])) {
    $length = $_POST['passwordLength'];
    $data = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+";
    if ($length <= 5) {
        $password = "Input must be more than 5.";
    } else {
        for ($i = 0; $i < $length; $i++) {
            $password .= $data[rand(0, strlen($data) - 1)];
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Password Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            text-align: center;
        }

        form {
            margin: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        input[type="text"] {
            padding: 10px;
            margin: 10px 0;
            width: 200px;
        }

        button {
            padding: 10px;
            background-color: #f00;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: rgba(208, 29, 29, 1);
        }

        h1 {
            color: #333;
        }
    </style>
</head>

<body>
    <h1>Password Generator</h1>
    <form method="POST">
        <input type="text" name="passwordLength" placeholder="Password Length">
        <button name="generatePassword" type="submit">Generate Password</button>
    </form>

    <h3>Your Generated Password: <?php echo $password; ?></h3>
</body>

</html>