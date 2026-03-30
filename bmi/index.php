<?php
$bmi = "";
$bmiStatus = "";

if (isset($_POST['height']) && isset($_POST['weight'])) {
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    if ($height && $weight) {
        $bmi = bmi($height, $weight);
        $bmiStatus = getBmiStatus($bmi);
    } else {
        $bmi = "Please fill all fields.";
    }
}

function bmi($height, $weight)
{
    return round(floatval($weight) / (floatval($height) * floatval($height)) * 10000, 2);
}

function getBmiStatus($bmi)
{
    if ($bmi < 18.5) {
        return "Underweight";
    } elseif ($bmi >= 18.5 && $bmi <= 24.9) {
        return "Normal weight";
    } elseif ($bmi >= 25 && $bmi <= 29.9) {
        return "Overweight";
    } elseif ($bmi >= 30 && $bmi <= 35) {
        return "Obese";
    } else {
        return "Morbid obesity";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <style>
        body {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        label {
            font-weight: bold;
        }

        input {
            padding: 5px;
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

        h2 {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <form method="POST">
        <label for="Height">Height (cm):</label>
        <input type="text" name="height" id="Height">
        <label for="Weight">Weight (kg):</label>
        <input type="text" name="weight" id="Weight">
        <button type="submit">Calculate</button>
    </form>

    <h2>BMI: <?php echo $bmi; ?></h2>
    <h2>Status: <?php echo $bmiStatus; ?></h2>
</body>

</html>

<!-- BMI Weight status
Below 18.5 Underweight
18.5–24.9 Normal weight
25–29.9 Overweight
30–35 Obese
Over 35 Morbid obesity -->