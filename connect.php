<?php
// Connecting to the Database
$servername = "localhost";
$username = "root";
$password = "";
$database = "payment";
// Create a connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Die if connection was not successful
if (!$conn){
    die("Sorry we failed to connect: ". mysqli_connect_error());
}
else{
    
}


$servername1 = "localhost";
$username1 = "root";
$password1 = "";
$database1 = "addstudent";
// Create a connection
$con = mysqli_connect($servername1, $username1, $password1, $database1);

// Die if connection was not successful
if (!$con){
    die("Sorry we failed to connect: ". mysqli_connect_error());
}
else{
    
}

?>