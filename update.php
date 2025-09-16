<?php
include 'constud.php';
$idresult=mysqli_query($conn,"SELECT * FROM addstudent WHERE sid='".$_GET['id']."' ");
$row= mysqli_fetch_array($idresult);

if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE ){

    
    $query= "UPDATE addstudent SET name='".$_POST['flname']."',phone='".$_POST['scon']."',pname='".$_POST['parentname']."',pnumber='".$_POST['parentcon']."',roomnumber='".$_POST['roomno']."',address='".$_POST['studadd']."',seater='".$_POST['seater']."' WHERE sid='".$_GET['id']."';";
    if($conn->query($query)=== TRUE){
        $conn->close();  
        header('Location: index.php'); 
    }
$conn->close();  
header('Location: update.php');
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
                </ul>
            </nav>
        </aside>
        <section class="admin-pannel-content">
            <h1 class="heading">Update Students Information : <?php echo $row['name']; ?> </h1>
            <section>
                <form method="post" actions="update.php" class="addStudentForm"> 
                    <div class="form-label-input">
                        <label for="studentname">Student Name </label>
                        <input type="text" name="flname" value="<?php echo $row['name']; ?>">
                    </div>
                    <div class="form-label-input">
                        <label for="Studentphone">Phone</label>
                        <input type="text" name="scon" value="<?php echo $row['phone'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="parentname">Parent Name</label>
                        <input type="text" name="parentname" value="<?php echo $row['pname'];?>">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="parentnumber">Parent Number</label>
                        <input type="text" name="parentcon" value="<?php echo $row['pnumber'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="roomno">Room Number</label>
                        <input type="text" name="roomno" value="<?php echo $row['roomnumber'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="address">Address</label>
                        <input type="text" name="studadd" value="<?php echo $row['address'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="seater">Seater</label>
                        <input type="number" name="seater" value="<?php echo $row['seater'];?>">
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