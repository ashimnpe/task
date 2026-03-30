<?php
$randomName = "";

$names = ["Ashim", "Prashant", "Ujal", "Amrit", "Arun", "Prakash"];

if (isset($_POST['pick'])) {
    $randomName = $names[array_rand($names)];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Random Name Picker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            text-align: center;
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

    <h1>Random Name Picker</h1>

    <form method="POST">
        <button name="pick">Pick Random Name</button>
    </form>

    <h2>Name: <?php echo $randomName; ?></h2>

</body>

</html>