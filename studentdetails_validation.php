<?php

include 'connect.php';
session_start(); 
    $sid = $_POST['sid'];  
    $name = $_POST['name'];  
    $phone = $_POST['phone']; 
    $pname = $_POST['pname']; 
    $pnumber= $_POST['pnumber']; 
    $roomnumber = $_POST['roomnumber'];   
    $address= $_POST['address'];   
    $seater= $_POST['seater'];   
      
        //to prevent from mysqli injection  
        $sid  = stripcslashes($sid);  
        $name= stripcslashes($name);
        $phone = stripcslashes($phone);  
        $pname= stripcslashes($pname);
        $pnumber = stripcslashes($pnumber);  
        $roomnumber= stripcslashes($roomnumber);
        $address = stripcslashes($address);  
        $seater= stripcslashes($seater);
      
        $sql = "select * from addstudent where sid = '$sid' and name= '$name' phone='$phone' and pname='$pname' and pnumber='$pnumber' and roomnumber='$roomnumber' and address='$address' and seater='seater' ";  
        $result = mysqli_query($con, $sql);  
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);  
        $count = mysqli_num_rows($result);  
         
        if($count == 1){  
            $_SESSION["sid"] = $row['sid'];
            $_SESSION["name"] = $row['name']; 
            $_SESSION["phone"] = $row['phone']; 
            $_SESSION["pname"] = $row['pname']; 
            $_SESSION["pnumber"] = $row['pnumber']; 
            $_SESSION["roomnumber"] = $row['roomnumber'];
            $_SESSION["address"] = $row['address']; 
            $_SESSION["seater"] = $row['seater'];
            header('Location: studentdetails.php');

        }  
        else{  
            echo "<h1> please enter correct information</h1>";  
        }     



?>