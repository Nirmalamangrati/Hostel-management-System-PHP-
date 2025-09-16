<?php
include 'constud.php';
if($conn==TRUE) {
    $id = $_GET['id'];

    // SQL to delete a record
    $sql = "DELETE FROM addstudent WHERE sid = $id";

    if ($conn->query($sql) == TRUE) {
        header('Location: studentdetails.php');
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>