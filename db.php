////////////////////////////// Database Connection //////////////////////////
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "model/db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

////////////////////////////// Learner Model //////////////////////////
<?php
function getAllLearners($conn) {
    return $conn->query("SELECT * FROM learners");
}

function addLearner($conn, $name, $surname, $grade) {
    $stmt = $conn->prepare("INSERT INTO learners (name, surname, grade) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $surname, $grade);
    $stmt->execute();
}
?>

////////////////////////////// Registration Logic //////////////////////////
<?php
function registerLearner($conn, $learner_id, $tour_id) {
    // Check if learner grade matches tour grade
    $learner = $conn->query("SELECT grade FROM learners WHERE id=$learner_id")->fetch_assoc();
    $tour = $conn->query("SELECT grade FROM tours WHERE id=$tour_id")->fetch_assoc();

    if ($learner['grade'] == $tour['grade']) {
        $conn->query("INSERT INTO registrations (learner_id, tour_id) VALUES ($learner_id, $tour_id)");
        echo "Learner registered successfully.";
    } else {
        echo "Grade mismatch. Cannot register learner for this tour.";
    }
}
?>
