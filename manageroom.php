<?php
include 'constud.php';
include 'validate.php';
if(($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE)){
    
    $roomnumber=$_POST['roomnumber'];
    $seater=$_POST['seater'];
    $monthlyfee=$_POST['monthlyfee'];
    $query= "INSERT INTO manageroom (room,seater, monthly_fees) VALUES ('$roomnumber','$seater','$monthlyfee')";
    $conn->query($query);
    $conn->close();
    header('Location: manageroom.php');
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
            <h1 class="heading">Manage Room</h1>
            <section>
                <form method="post" action="" class="addStudentForm"> 
                    <div class="form-label-input">
                        <label for="addRoom">Room no </label>
                        <input type="number" name="roomnumber">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="seater">Seater    </label>
                        <input type="number" name="seater">
                    </div>

                    <div class="form-label-input">
                        <label for="monthlyfees">Monthly Fees</label>
                        <input type="number" name="monthlyfee">
                    </div>
                    <div>
                        <input type="submit" value="Submit">
                    </div>

                </form>
                <?php
             
             include 'constud.php';         
                $query =" SELECT * FROM manageroom";
                $res = $conn->query($query);

                if($res -> num_rows > 0){
                    $a=1;
                echo "<table>";
                echo "<tr><th>S.No.</th><th>Room Number</th><th>Seater</th><th>Monthly Fees</th><th>Action</th></tr>";
                while($row = $res->fetch_assoc() ){
                    echo "<tr>";
                    echo "<td>" .$a."</td>";
                    echo "<td>" .$row["room"] ."</td>";
                    echo "<td>" .$row["seater"] ."</td>";
                    echo "<td>" .$row["monthly_fees"] ."</td>";
                    echo "<td><a href="."updatemanageroom.php?id=". $row["sid"]. ">Edit<a href="."deletemanageroom.php?id=". $row["sid"]. ">/Delete</td>";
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