<?php
include 'constud.php';

$idresult=mysqli_query($conn,"SELECT * FROM manageroom WHERE sid='".$_GET['id']."' ");
$row= mysqli_fetch_array($idresult);

if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE ){
    $query= "UPDATE manageroom SET room='".$_POST['roomno']."',seater='".$_POST['seater']."',monthly_fees='".$_POST['monthlyfee']."' WHERE sid='".$_GET['id']."';";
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
                </ul>
            </nav>
        </aside>
        <section class="admin-pannel-content">
        <h1 class="heading">Update Manage Room :  <?php echo $row['room']; ?> </h1>
            <section>
            <form method="post" actions="" class="addStudentForm"> 
                    <div class="form-label-input">
                        <label for="addRoom">Room no </label>
                        <input type="text" name="roomno" value="<?php echo $row['room']; ?>">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="seater">Seater    </label>
                        <input type="text" name="seater" value="<?php echo $row['seater']; ?>">
                    </div>

                    <div class="form-label-input">
                        <label for="monthlyfees">Monthly Fees</label>
                        <input type="text" name="monthlyfee" value="<?php echo $row['monthly_fees']; ?>">
                    </div>
                    <div>
                        <input type="submit" value="Updated">
                    </div>

                </form>
               
            </section>
            
        </section>
        
    </main>
    
</body>
</html>