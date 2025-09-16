<?php
include 'constud.php';
$idresult=mysqli_query($conn,"SELECT * FROM employepayment WHERE sid='".$_GET['id']."' ");
$row= mysqli_fetch_array($idresult);

if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE ){
    $query= "UPDATE employepayment SET employeename='".$_POST['employeename']."',contact='".$_POST['contact']."',email='".$_POST['email']."',designation='".$_POST['designation']."',date='".$_POST['date']."',payment='".$_POST['payment']."' WHERE sid='".$_GET['id']."';";
    if($conn->query($query)=== TRUE){
        $conn->close();  
        header('Location: index.php'); 
    }
$conn->close();  
header('Location: employepayment.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update of employe payment</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="addstudent.css">
    <style>
       label{
           
           font-size: 1.3rem;
    
  
               }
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
                    <li><a href="addstudent.php">Add Student</a></li>
                    <li><a href="manageRoom.php">Manage Room</a></li>
                    <li><a href="studentDetails.php">Student Details</a></li>
                    <li><a href="payment.php">Payments</a></li>
                    <li><a href="Refund.php"> Student's Refund</a></li>
                    <li><a href="newemployee.php">New Employee</a></li>
                    <li><a href="employeepayment.php"> Employee Payment</a></li>
                </ul>
            </nav>
        </aside>
        <section class="admin-pannel-content">
            <h1 class="heading">Update Employee Information : <?php echo $row['employeename']; ?> </h1>
            <section>
                <form method="post" actions="" class="employepaymentForm"> 
                    <div class="form-label-input">
                        <label for="employename">Employee Name </label>
                        <input type="text" name="employeename" value="<?php echo $row['employeename']; ?>">
                    </div>
                    <div class="form-label-input">
                        <label for="employecontact">Contact</label>
                        <input type="number" name="contact" value="<?php echo $row['contact'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="email">Email</label>
                        <input type="email" name="email" value="<?php echo $row['email'];?>">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="designation">Designation</label>
                        <input type="text" name="designation" value="<?php echo $row['designation'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="date">Date</label>
                        <input type="date" name="date" value="<?php echo $row['date'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="payment">Payment</label>
                        <input type="number" name="payment" value="<?php echo $row['payment'];?>">
                    </div>

                    <div>
                        <input type="submit" value="Update">
                    </div>

                </form>
            </section>
            
        </section>
        
    </main>
    
</body>
</html>