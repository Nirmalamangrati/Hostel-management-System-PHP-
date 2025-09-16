<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="./css/addstudent.css">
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
    
<?php include"header.php";
include 'validate.php';
 ?>

    <main class="admin-pannel-main ">
        <aside class="admin-pannel-aside">
            <div class="admin-pannel-logo"><a href="#">ADMIN PANNEL</a></div>
            <nav class="admin-pannel-navigation">

                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="addStudent.php">Add Student</a></li>
                    <li><a href="manageRoom.php">Manage Room</a></li>
                    <li><a href="#">Student Details</a></li>
                    <li><a href="payment.php">Payments</a></li>
                    <li><a href="Refund.php">Student's Refund</a></li>
                    <li><a href="newemployee.php">New Employee</a></li>
                    <li><a href="employeepayment.php"> Employee Payment</a></li>
                    <li><a href="logout.php">Logout</a> </li>
                </ul>
            </nav>
        </aside>
        <section class="admin-pannel-content">
            <h1 class="heading">View Students</h1>
            <section>
                
            <?php
                    include 'search.php';
                    echo"<br>";
            ?>


             <?php
                include 'constud.php';
                
                $query = "SELECT * FROM addstudent";
                $res = $conn->query($query);

                if($res -> num_rows > 0){
                    $a=1;
                echo "<table>";
                echo "<tr><th>S.No.</th><th>Students Name</th><th>Contact</th><th>Parent's Name</th><th>Parent's Contact</th><th>Room Number</th><th>Address</th><th>Seater<th>Actions</th></tr>";
                while($row = $res->fetch_assoc() ){
                    echo "<tr>";
                    echo "<td>" .$a."</td>";
                    echo "<td>" .$row["name"] ."</td>";
                    echo "<td>" .$row["phone"] ."</td>";
                    echo "<td>" .$row["pname"] ."</td>";
                    echo "<td>" .$row["pnumber"] ."</td>";
                    echo "<td>" .$row["roomnumber"] ."</td>";
                    echo "<td>" .$row["address"]. "</td>";
                    echo "<td>" .$row["seater"]. "</td>";
                    echo "<td><a href="."update.php?id=". $row["sid"]. ">Edit<a href="."delete.php?id=". $row["sid"]. ">/Delete</td>";
    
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