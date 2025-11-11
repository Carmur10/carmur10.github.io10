PHP

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Paycheck Result</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .result { width: 400px; padding: 20px; border: 1px solid #007bff; background-color: #e6f0ff; border-radius: 5px; }
        h2 { color: #007bff; }
        p { font-size: 1.1em; }
        .amount { font-weight: bold; color: #d9534f; font-size: 1.5em; }
    </style>
</head>
<body>

    <h1>✅ Paycheck Calculation Result</h1>

    <div class="result">
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $hours = $_POST['hours'];
            $rate = $_POST['rate'];

            if (is_numeric($hours) && is_numeric($rate)) {

                $salary = $hours * $rate;
                
                echo "<h2>Calculation Details</h2>";
                echo "<p>Hours Worked: **$hours**</p>";
                echo "<p>Rate of Pay: **$" . number_format($rate, 2) . "** per hour</p>";
                echo "<hr>";
                echo "<p>Total Gross Salary: <span class='amount'>$" . number_format($salary, 2) . "</span></p>";

            } else {
                echo "<h2>❌ Error</h2>";
                echo "<p>Please enter valid numerical values for hours worked and rate of pay.</p>";
            }

        } else {
            echo "<h2>⚠️ Access Denied</h2>";
            echo "<p>Please submit the form via **paycheck.html** to calculate your salary.</p>";
        }
    ?>
    </div>

</body>
</html>