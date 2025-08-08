<!-- task2.php -->
<?php include 'menu.inc'; ?>
<h2>Task 2(a): Number Display, Sum, and Average</h2>

<form method="GET" action="">
    <label for="n">Enter a positive integer:</label>
    <input type="number" name="n" id="n" min="1">
    <input type="submit" value="Submit">
</form>

<?php
if (isset($_GET['n']) && is_numeric($_GET['n']) && $_GET['n'] > 0) {
    $n = intval($_GET['n']);
    $sum = 0;

    echo "<p><strong>Numbers:</strong> ";
    for ($i = 1; $i <= $n; $i++) {
        echo $i . ($i < $n ? ", " : "");
        $sum += $i;
    }
    $average = $sum / $n;
    echo "<br><strong>Sum:</strong> $sum";
    echo "<br><strong>Average:</strong> $average</p>";
}
?>

<h2>Task 2(b): Final Mark Calculation</h2>

<?php
function calculateFinalMark($exam, $year) {
    $final = ($exam < 40) ? $exam : (0.75 * $exam + 0.25 * $year);
    echo "<p>Exam Mark: $exam%, Year Mark: $year% → Final Mark: $final%</p>";
}

// Invoking the function with given parameters
calculateFinalMark(35, 50);
calculateFinalMark(40, 55);
calculateFinalMark(55, 60);
?>

<h2>Task 2(c): SADC Country Capital Lookup</h2>

<form method="GET" action="">
    <label for="country">Select a SADC Country:</label>
    <select name="country" id="country">
        <option value="">--Select--</option>
        <option value="Angola">Angola</option>
        <option value="Botswana">Botswana</option>
        <option value="DRC">DRC</option>
        <option value="Lesotho">Lesotho</option>
        <option value="Madagascar">Madagascar</option>
        <option value="Malawi">Malawi</option>
        <option value="Mauritius">Mauritius</option>
        <option value="Mozambique">Mozambique</option>
        <option value="Namibia">Namibia</option>
        <option value="South Africa">South Africa</option>
    </select>
    <input type="submit" value="Show Capital">
</form>

<?php
if (isset($_GET['country']) && $_GET['country'] != "") {
    $country = $_GET['country'];
    echo "<p><strong>Selected Country:</strong> $country<br>";

    switch ($country) {
        case "Angola": echo "Capital: Luanda"; break;
        case "Botswana": echo "Capital: Gaborone"; break;
        case "DRC": echo "Capital: Kinshasa"; break;
        case "Lesotho": echo "Capital: Maseru"; break;
        case "Madagascar": echo "Capital: Antananarivo"; break;
        case "Malawi": echo "Capital: Lilongwe"; break;
        case "Mauritius": echo "Capital: Port Louis"; break;
        case "Mozambique": echo "Capital: Maputo"; break;
        case "Namibia": echo "Capital: Windhoek"; break;
        case "South Africa": echo "Capital: Pretoria"; break; // One of three
        default: echo "Capital not found.";
    }
    echo "</p>";
}
?>
<center>
    <iframe src="task2.txt" height="400" width="1200">
        Your browser does not support iframes.
    </iframe>
</center>
