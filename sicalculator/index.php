<?php
$si = "";

function calculateSI($p, $t, $r)
{
    return ($p * $t * $r) / 100;
}

if (isset($_POST['principal']) && isset($_POST['time']) && isset($_POST['rate'])) {
    $p = $_POST['principal'];
    $t = $_POST['time'];
    $r = $_POST['rate'];

    if ($p && $t && $r) {
        $si = calculateSI($p, $t, $r);
    } else {
        $si = "Please fill all fields.";
    }
}



?>

<!DOCTYPE html>
<html>

<head>
    <title>Simple Interest Calculator</title>
    <style>
        .container {
            background: #f0f0f0;
            padding: 20px;
            border-radius: 10px;
            max-width: 400px;
            margin: 50px auto;
        }

        h2 {
            text-align: center;
            color: #f00;
        }

        label {
            display: block;
            text-transform: uppercase;
            margin-bottom: 0;
        }

        input {
            width: 80%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn-submit {
            background: #f00;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .answer {
            color: #f00;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Simple Interest Calculator</h2>

        <form method="post">
            <label>Principal:</label><br>
            <input type="number" name="principal" required><br><br>

            <label>Rate (%):</label><br>
            <input type="number" name="rate" required><br><br>

            <label>Time (years):</label><br>
            <input type="number" name="time" required><br><br>

            <button type="submit" class="btn-submit">Calculate</button>
        </form>

        <h3>Simple Interest: Rs. <b class="answer"><?php echo $si; ?></b></h3>
    </div>

</body>

</html>