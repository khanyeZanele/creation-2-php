//////////////////////////////Task 3(a) //////////////////////////
<?php
include 'menu.inc'; 
echo "<h3>strrev()</h3>";
$word = "Unisa";
echo "Original: $word<br>";
echo "Reversed: " . strrev($word); // Output: "asinU"

echo "<h3>strtolower()</h3>";
$phrase = "HELLO World!";
echo "Original: $phrase<br>";
echo "Lowercase: " . strtolower($phrase); // Output: "hello world!"

echo "<h3>strlen()</h3>";
$name = "Thabo";
echo "Name: $name<br>";
echo "Length: " . strlen($name); // Output: 5

echo "<h3>explode()</h3>";
$csv = "apple,banana,grape";
$fruits = explode(",", $csv);
echo "Original string: $csv<br>";
echo "Exploded array:<br>";
foreach ($fruits as $fruit) {
    echo "$fruit<br>";
}

echo "<h3>str_repeat()</h3>";
echo "Repeating '*': " . str_repeat("*", 10); // Output: **********
?>

//////////////////////////////Task 3(b) //////////////////////////
<?php
$today = new DateTime();
$christmas = new DateTime("2025-12-25");

echo "<h3>Today's Date Info</h3>";
echo "Year: " . $today->format("Y") . "<br>";
echo "Month: " . $today->format("F") . "<br>";
echo "Day of Week: " . $today->format("l") . "<br>";
echo "Week Number: " . $today->format("W") . "<br>";

$diff = $today->diff($christmas);
echo "Days until Christmas 2025: " . $diff->days . " days";
?>

//////////////////////////////Task 3(c) //////////////////////////
<?php
$sadc = ["Angola", "Botswana", "DRC", "Lesotho", "Madagascar", "Malawi", "Mauritius", "Mozambique", "Namibia", "South Africa"];

echo "<h3>Original List</h3>";
foreach ($sadc as $country) {
    echo "$country<br>";
}

rsort($sadc); // Sort descending

echo "<h3>Sorted List (Z to A)</h3>";
foreach ($sadc as $country) {
    echo "$country<br>";
}
?>

//////////////////////////////Task 3(d) //////////////////////////
<form method="post" action="">
    <label for="country">Select a SADC country:</label>
    <select name="country" id="country">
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
if (isset($_POST['country'])) {
    $capitals = [
        "Angola" => "Luanda",
        "Botswana" => "Gaborone",
        "DRC" => "Kinshasa",
        "Lesotho" => "Maseru",
        "Madagascar" => "Antananarivo",
        "Malawi" => "Lilongwe",
        "Mauritius" => "Port Louis",
        "Mozambique" => "Maputo",
        "Namibia" => "Windhoek",
        "South Africa" => "Pretoria"
    ];

    $selected = $_POST['country'];
    echo "<p>Selected Country: $selected</p>";
    echo "<p>Capital City: " . $capitals[$selected] . "</p>";
}
?>








<center>
    <iframe src="task3.txt" height="400" width="1200">
        Your browser does not support iframes.
    </iframe>
</center>
