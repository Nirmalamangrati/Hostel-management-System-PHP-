<?php
include 'connect.php';
if($conn==TRUE) {
    $id = $_GET['id'];

    // SQL to delete a record
    $sql = "DELETE FROM payment WHERE sid = $id";

    if ($conn->query($sql) == TRUE) {
        header('Location: payment.php');
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>