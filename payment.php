<?php

include 'connect.php';
include 'validate.php';
if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE )
{
    $name=$_POST['name'];
    $amount=$_POST['amount'];
    $roomno=$_POST['roomno'];
    $date=$_POST['date'];
    $query= "INSERT INTO payment (name, amount,roomno,date) VALUES ('$name','$amount','$roomno','$date')";
    $conn->query($query);
    $conn->close();
    header('Location: payment.php');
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
    <style>
           button{
            background-color: #4393a3;
            border: 1px solid #000000;
            color: white;
             padding: 5px 0px;
             text-align: center;
                 text-decoration: none;
                     display: inline-block;
                         font-size: 1.3rem;
        }
        input{
        border: 1 px #000000;
        padding: 5px 0;
        font-size: 1.3rem;
        box-sizing: border-box;
    }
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
                    <li><a href="manageRoom.php">Manage Room</a></li>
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
            <h1 class="heading">Payments</h1>

            <section>
           

                <form method="post" action="" class="paymentForm"> 
                    <div class="form-label-input">
                        <label for="name"> Name </label>
                        <input type="text" name="name">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="amount">Amount</label>
                        <input type="number" name="amount">
                    </div>

                    <div class="form-label-input">
                        <label for="roomnumber">Room Number</label>
                        <input type="number" name="roomno">
                    </div>

                    <div class="form-label-input">
                        <label for="date">Date </label>
                        <input type="date" name="date">
                        
                    </div>
                    <div>
                        <input type="submit" value="Submit">
                    </div>

                </form><br>
              
                <?php
                include 'payments.php';
                
                $query =" SELECT * FROM payment" ;
                $res = $conn->query($query);

                if($res -> num_rows > 0){
                    $a=1;
                echo "<table>";
                echo "<tr><th>S.No.</th><th>Name</th><th>Amount</th><th>Room Number</th><th>Payment Date/Time</th><th>Action</th></tr>";
                while($row = $res->fetch_assoc() ){
                    echo "<tr>";
                    echo "<td>" .$a."</td>";
                    echo "<td>" .$row["name"] ."</td>";
                    echo "<td>" .$row["amount"] ."</td>";
                    echo "<td>" .$row["roomno"] ."</td>";
                    echo "<td>" .$row["date"] ."</td>";
                    echo "<td><a href="."updateofpayment.php?id=". $row["sid"]. ">Edit<a href="."deletepayment.php?id=". $row["sid"]. ">/Delete</td>";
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