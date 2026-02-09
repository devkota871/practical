<!DOCTYPE html>
<html>
<head>
    <title>Simple Interest Calculator</title>
</head>
<body>
    <h2>Simple Interest Calculator</h2>
    <form method="post" action="">
        <label>Principal Amount (P):</label>
        <input type="number" name="principal" required><br><br>

        <label>Rate of Interest (R in %):</label>
        <input type="number" name="rate" step="0.01" required><br><br>

        <label>Time (T in years):</label>
        <input type="number" name="time" step="0.01" required><br><br>

        <input type="submit" name="calculate" value="Calculate">
    </form>

    <?php
    if(isset($_POST['calculate'])){
        // Get form values
        $principal = $_POST['principal'];
        $rate = $_POST['rate'];
        $time = $_POST['time'];

        // Calculate simple interest
        $simple_interest = ($principal * $rate * $time) / 100;

        echo "<h3>Simple Interest: $simple_interest</h3>";
        $total_amount = $principal + $simple_interest;
        echo "<h3>Total Amount: $total_amount</h3>";
    }
    ?>
</body>
</html>
