<?php

include 'constud.php';
include 'validate.php';
if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE ){
    
    $roomnumber=$_POST['roomno'];
    $studentname=$_POST['name'];
    $monthlyfees=$_POST['monthlyfee'];
    $refundfees=$_POST['refundfee'];
    $query= "INSERT INTO studentrefund (roomnumber, name, monthlyfee, refundfee ) VALUES (' $roomnumber','$studentname','$monthlyfees',' $refundfees')";
    $conn->query($query);
    $conn->close();
   header('Location: refund.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="refund.css">
    <style>
        table{
            width : 100%;
            border-collapse: collapse;
            border:0px;
        }

        table,td,th{
            border: 1px solid #000000;
            padding: 5px;
            text-align: Left;
        }
        th{
            background-color: #4393a3;
            color:white;
        }
    </style>
</head>
<body>
    <header class="headerNav p-1">
        <div class="logo">
        <a href="#">K&N HMS</a>
        </div>
        <nav>
            <ul class="navul">
                <li><a href="">HOSTEL MANAGEMENT SYSTEM</a></li>
            </ul>
        </nav>
    </header>

    <main class="admin-pannel-main ">
        <aside class="admin-pannel-aside">
            <div class="admin-pannel-logo"><a href="#">ADMIN PANNEL</a></div>
            <nav class="admin-pannel-navigation">

                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="addStudent.php">Add Student</a></li>
                    <li><a href="#">Manage Room</a></li>
                    <li><a href="studentDetails.php">Student Details</a></li>
                    <li><a href="payment.php">Payments</a></li>
                    <li><a href="Refund.php">Student's Refund</a></li>
                    <li><a href="newemployee.php">New Employee</a></li>
                    <li><a href="employeepayment.php"> Employee Payment</a></li>
                    <li><a href="logout.php">Logout</a> </li>
                </ul>
            </nav>
        </aside>
        <section class="admin-pannel-content">
            <h1 class="heading">Refund</h1>

            <section>
                <form method="post" action="" class="refundForm" > 
                    <div class="form-label-input">
                        <label for="addRoom">Room no </label>
                        <input type="number" name="roomno">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="name">Student Name    </label>
                        <input type="text" name="name">
                    </div>

                    <div class="form-label-input">
                        <label for="monthlyfees">Monthly Fees</label>
                        <input type="number" name="monthlyfee">
                    </div>

                    
                    <div class="form-label-input">
                        <label for="refundfees">Refund Fees</label>
                        <input type="number" name="refundfee">
                    </div>

                    <div>
                        <input type="submit" value="Submit">
                    </div>

                </form>
                <?php echo "<br>"; ?>
                <?php
                include 'constud.php';
                
                $query =" SELECT * FROM studentrefund";
                $res = $conn->query($query);

                if($res -> num_rows > 0){
                    $a=1;
                echo "<table>";
                echo "<tr><th>S.Id.</th><th>Room Number</th><th>Student Name</th><th>Monthly Fees</th><th>Refund Fees</th><th>Action</th></tr>";
                while($row = $res->fetch_assoc() ){
                    echo "<tr>";
                    echo "<td>" .$a."</td>";
                    echo "<td>" .$row["roomnumber"] ."</td>";
                    echo "<td>" .$row["name"] ."</td>";
                    echo "<td>" .$row["monthlyfee"] ."</td>";
                    echo "<td>" .$row["refundfee"] ."</td>";
                    echo "<td><a href="."updateofrefund.php?id=". $row["sid"]. ">Edit<a href="."deletestudentrefund.php?id=". $row["sid"]. ">Delete</td>";
                    echo "</tr>";
                    $a=$a+1;
                    
                }
                echo "</table>";
                }
                else{
                    echo "No Data Found";
                }
                ?>   
            </section>
            
        </section>
        
    </main>
    
</body>
</html>