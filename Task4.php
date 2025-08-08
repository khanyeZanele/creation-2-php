<?php include 'menu.inc'; ?>
<h2>Task 4: Learner and Tour Management</h2>
<!-- Include forms and views here -->
<form method="post" action="task4.php">
  <h3>Register a Learner</h3>

  <label for="name">Name:</label><br>
  <input type="text" id="name" name="name" required><br><br>

  <label for="surname">Surname:</label><br>
  <input type="text" id="surname" name="surname" required><br><br>

  <label for="grade">Grade:</label><br>
  <select id="grade" name="grade" required>
    <option value="">--Select Grade--</option>
    <option value="8">Grade 8</option>
    <option value="9">Grade 9</option>
    <option value="10">Grade 10</option>
    <option value="11">Grade 11</option>
    <option value="12">Grade 12</option>
  </select><br><br>

  <input type="submit" name="addLearner" value="Add Learner">
</form>

<?php
include 'db.php'; // Connect to database

if (isset($_POST['addLearner'])) {
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $grade = $_POST['grade'];

    // Basic validation
    if (!empty($name) && !empty($surname) && !empty($grade)) {
        $stmt = $conn->prepare("INSERT INTO learners (name, surname, grade) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $surname, $grade);
        $stmt->execute();
        echo "<p>Learner added successfully!</p>";
    } else {
        echo "<p>Please fill in all fields.</p>";
    }
}

?>


<center>
    <iframe src="task4.txt" height="400" width="1200">
        Your browser does not support iframes.
    </iframe>
</center>
