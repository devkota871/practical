<!DOCTYPE html>
<html>
<head>
    <title>Tax Calculator</title>
</head>
<body>
    <h2>Income Tax Calculator</h2>
    <form method="post" action="">
        <label>Annual Income:</label>
        <input type="number" name="income" required><br><br>

        <label>Marital Status:</label>
        <select name="marital_status" required>
            <option value="married">Married</option>
            <option value="unmarried">Unmarried</option>
        </select><br><br>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select><br><br>

        <input type="submit" name="submit" value="Calculate Tax">
    </form>

    <?php
    if(isset($_POST['submit'])){
        $income = floatval($_POST['income']);
        $marital_status = $_POST['marital_status'];
        $gender = $_POST['gender'];

        $tax = 0;

        if($marital_status == "married"){
            if($income <= 450000){
                $tax = $income * 0.01;
            } elseif($income <= 550000){
                $tax = 450000 * 0.01 + ($income - 450000) * 0.10;
            } elseif($income <= 750000){
                $tax = 450000 * 0.01 + 100000 * 0.10 + ($income - 550000) * 0.20;
            } elseif($income <= 1300000){
                $tax = 450000 * 0.01 + 100000 * 0.10 + 200000 * 0.20 + ($income - 750000) * 0.30;
            } else {
                $tax = 450000 * 0.01 + 100000 * 0.10 + 200000 * 0.20 + 550000 * 0.30 + ($income - 1300000) * 0.35;
            }
        } else { // unmarried
            if($income <= 400000){
                $tax = $income * 0.01;
            } elseif($income <= 500000){
                $tax = 400000 * 0.01 + ($income - 400000) * 0.10;
            } elseif($income <= 750000){
                $tax = 400000 * 0.01 + 100000 * 0.10 + ($income - 500000) * 0.20;
            } elseif($income <= 1300000){
                $tax = 400000 * 0.01 + 100000 * 0.10 + 250000 * 0.20 + ($income - 750000) * 0.30;
            } else {
                $tax = 400000 * 0.01 + 100000 * 0.10 + 250000 * 0.20 + 550000 * 0.30 + ($income - 1300000) * 0.35;
            }
        }

        // Apply female discount
        if($gender == "female"){
            $tax *= 0.9; // 10% discount
        }

        echo "<h3>Your calculated tax is: Rs " . number_format($tax, 2) . "</h3>";
    }
    ?>
</body>
</html>
