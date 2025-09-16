<?php
include 'constud.php';
include 'validate.php';
if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE ){
    
    $employeename=$_POST['employeename'];
    $contact=$_POST['contact'];
    $email=$_POST['email'];
    $designation=$_POST['designation'];
    $date=$_POST['date'];
    $payment=$_POST['payment'];
    $query= "INSERT INTO employepayment (employeename, contact, email, designation, date, payment) VALUES ('$employeename','$contact','$email','$designation','$date','$payment')";
    $conn->query($query);
    $conn->close();
    header('Location: employeepayment.php');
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
             padding: 7px 0px;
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
            <h1 class="heading">Employee payment</h1>

            <section>
           
                <form method="post" action=""  class="employeepaymentForm"> 
                    <div class="form-label-input">
                        <label for="employeename">Employee Name </label>
                        <input type="text" name="employeename">
                    </div>
                    <div class="form-label-input">
                        <label for="Studentphone">Contact</label>
                        <input type="number" name="contact">
                    </div>

                    <div class="form-label-input">
                        <label for="email">Email</label>
                        <input type="email" name="email">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="designation">Designation</label>
                        <input type="text" name="designation">
                    </div>
                    <div class="form-label-input">
                        <label for="month">Date</label>
                        <input type="datetime" name="date">
                    </div>
                    <div class="form-label-input">
                        <label for="amount">Payment Amount</label>
                        <input type="number" name="paymentamount">
                    </div>

                    <div>
                        <input type="submit" value="Submit">
                    </div>
                    

                </form>
            </section>
            <section>
             <?php
                include 'epayment.php';
                
                $query = "SELECT * FROM employepayment";
                $res = $conn->query($query);

                if($res -> num_rows > 0){
                    $a=1;
                echo "<table>";
                echo "<tr><th>S.No.</th><th>Employee Name</th><th>Contact</th><th>Email</th><th>Designation</th><th>Date</th><th>Payment Amount</th><th>Actions</th></tr>";
                while($row = $res->fetch_assoc() ){
                    echo "<tr>";
                    echo "<td>" .$a."</td>";
                    echo "<td>" .$row["employeename"] ."</td>";
                    echo "<td>" .$row["contact"] ."</td>";
                    echo "<td>" .$row["email"] ."</td>";
                    echo "<td>" .$row["designation"] ."</td>";
                    echo "<td>" .$row["date"] ."</td>";
                    echo "<td>" .$row["payment"]. "</td>";
                    echo "<td><a href="."updateofemployepayment.php?id=". $row["sid"]. ">Edit<a href="."deleteemployepayment.php?id=". $row["sid"]. ">/  Delete</td>";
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