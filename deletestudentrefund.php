<?php
include 'constud.php';
if($conn==TRUE) {
    $id = $_GET['id'];

    // SQL to delete a record
    $sql = "DELETE FROM studentrefund WHERE sid = $id";

    if ($conn->query($sql) == TRUE) {
        header('Location: refund.php');
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>