<?php
include 'constud.php';
include 'validate.php';

    if(($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE)){

    $fullname=$_POST['flname'];
    $contact=$_POST['scon'];
    $parentname=$_POST['parentname'];
    $parentcontact=$_POST['parentcon'];
    $roomno=$_POST['roomno'];
    $address=$_POST['studadd'];
    $query= "INSERT INTO addstudent (name, phone, pname, pnumber, roomnumber, address) VALUES ('$fullname','$contact','$parentname','$parentcontact','$roomno','$address')";
    $conn->query($query);

        $conn->close();

    header('Location: studentdetails.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="addstudent.css">
</head>
<body>
<?php include"header.php"; ?>

    <main class="admin-pannel-main ">
        <aside class="admin-pannel-aside">
            <div class="admin-pannel-logo"><a href="#">ADMIN PANNEL</a></div>
            <nav class="admin-pannel-navigation">

                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="#">Add Student</a></li>
                    <li><a href="manageRoom.php">Manage Room</a></li>
                    <li><a href="studentDetails.php">Student Details</a></li>
                    <li><a href="payment.php">Payments</a></li>
                    <li><a href="Refund.php"> Student's Refund</a></li>
                    <li><a href="newemployee.php">New Employee</a></li>
                    <li><a href="employeepayment.php"> Employee Payment</a></li>
                    <li><a href="logout.php">Logout</a> </li>
                </ul>
            </nav>
        </aside>
        <section class="admin-pannel-content">
            <h1 class="heading">Add Students</h1>

            <section>
                <form method="post"   action="" class="addStudentForm">
                    <div class="form-label-input">
                        <label for="studentname">Student Name </label>
                        <input type="text" name="flname">
                    </div>
                    <div class="form-label-input">
                        <label for="Studentphone">Phone</label>
                        <input type="number" name="scon">
                    </div>

                    <div class="form-label-input">
                        <label for="parentname">Parent Name</label>
                        <input type="text" name="parentname">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="parentnumber">Parent Number</label>
                        <input type="number" id="phone" name="parentcon" onkeypress="phoneno()" maxlength="10">
                    </div>
                    <div class="form-label-input">
                        <label for="roomno">Room Number</label>
                        <input type="number" name="roomno">
                    </div>
                    <div class="form-label-input">
                        <label for="address">Address</label>
                        <input type="text" name="studadd">
                    </div>
                    <div class="form-label-input">
                        <label for="seater">Seater</label>
                        <input type="number" name="seater">
                    </div>

                    <div>
                        <input type="submit" value="Submit">
                    </div>

                </form>
            </section>
            
        </section>
        
    </main>
    
</body>
</html>