<!DOCTYPE html>
<html lang="en">
<?php include 'menu.inc'; ?>
<head>
    <meta charset="UTF-8">
    <title>Customer Feedback Form</title>
</head>
<body>
    <h2>Customer Feedback Form</h2>
    <form method="GET" action="">
        <!-- Shop Selection -->
        <label for="shop">Select Shop:</label>
        <select name="shop" id="shop">
            <option value="">--Select a Shop--</option>
            <option value="Rosebank">Rosebank</option>
            <option value="Sandton">Sandton</option>
            <option value="Midrand">Midrand</option>
            <option value="Fourways">Fourways</option>
            <option value="Randburg">Randburg</option>
        </select>
        <br><br>

        <!-- Customer Name -->
        <label for="name">Your Name:</label>
        <input type="text" name="name" id="name">
        <br><br>

        <!-- Customer Email -->
        <label for="email">Your Email:</label>
        <input type="email" name="email" id="email">
        <br><br>

        <!-- Rating -->
        <label>Rating (1 = Poor, 5 = Excellent):</label><br>
        <?php
        for ($i = 1; $i <= 5; $i++) {
            echo "<input type='radio' name='rating' value='$i' id='rate$i'>
                  <label for='rate$i'>$i</label> ";
        }
        ?>
        <br><br>

        <!-- Justification -->
        <label for="justification">Justify Your Rating (optional):</label><br>
        <textarea name="justification" id="justification" rows="4" cols="50"></textarea>
        <br><br>

        <!-- Submit Button -->
        <input type="submit" value="Submit Feedback">
    </form>

    <?php
    // Process form data
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['shop'])) {
        $shop = trim($_GET['shop']);
        $name = trim($_GET['name']);
        $email = trim($_GET['email']);
        $rating = isset($_GET['rating']) ? $_GET['rating'] : '';
        $justification = trim($_GET['justification']);

        // Validation
        $errors = [];
        if ($shop == "") $errors[] = "Shop selection is required.";
        if ($name == "") $errors[] = "Name is required.";
        if ($email == "") $errors[] = "Email is required.";
        if ($rating == "") $errors[] = "Rating is required.";

        if (!empty($errors)) {
            echo "<p style='color:red;'><strong>Form Incomplete:</strong><br>";
            foreach ($errors as $error) {
                echo "- $error<br>";
            }
            echo "</p>";
        } else {
            // Display submitted data
            echo "<h3>Thank you for your feedback!</h3>";
            echo "<p><strong>Shop:</strong> $shop<br>";
            echo "<strong>Name:</strong> $name<br>";
            echo "<strong>Email:</strong> $email<br>";
            echo "<strong>Rating:</strong> $rating<br>";
            if ($justification != "") {
                echo "<strong>Justification:</strong> $justification<br>";
            } else {
                echo "<strong>Justification:</strong> Not provided<br>";
            }
            echo "</p>";
        }
    }
    ?>
	<center>
    <iframe src="task1.txt" height="400" width="1200">
        Your browser does not support iframes.
    </iframe>
</center>

</body>
</html>
