 <?php
    $age = "";
    if (isset($_POST['birthYear'])) {
        $birthYear = $_POST['birthYear'];
        $age = calculateAge($birthYear);
    }

    function calculateAge($birthYear)
    {
        $currentYear = date('Y');
        return $currentYear - $birthYear;
    }

    ?>

 <!DOCTYPE html>
 <html>

 <head>
     <title>Age Calculator</title>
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
         <label>Enter your birth year:</label>
         <input type="text" name="birthYear" required>
         <button type="submit">Calculate Age</button>
     </form>

     <h2 id="result">Your age is: <?php echo $age; ?></h2>

 </body>

 </html>