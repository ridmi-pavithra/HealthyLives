<?php
require_once "../config.php";

// Deleting a record in REMINDER TABLE

if (isset($_GET['RemID'])) {
    $RemID = $_GET['RemID'];

    // Delete record from the database
    $sql = "DELETE FROM reminder WHERE RemID = $RemID";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert ('Record Deleted Successfully');</sript>";
    } else {
        echo "Error deleting record: ". $conn->error;
    }

} else {
    echo "ID not provided in the URL";
}

header("Location: ../profile.php");

$conn->close();

?>