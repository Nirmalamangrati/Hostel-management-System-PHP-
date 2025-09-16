<?php
include 'constud.php';
$idresult=mysqli_query($conn,"SELECT * FROM newemployee WHERE sid='".$_GET['id']."' ");
$row= mysqli_fetch_array($idresult);

if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE ){
    
    $query= "UPDATE newemployee SET name='".$_POST['name']."',mobilenumber='".$_POST['mobilenumber']."',fathername='".$_POST['fathername']."',mothername='".$_POST['mothername']."',email='".$_POST['email']."',permanentaddress='".$_POST['permanentaddress']."',role='".$_POST['role']."' WHERE sid='".$_GET['id']."';";
    if($conn->query($query)=== TRUE){
        $conn->close();  
        header('Location: index.php'); 
    }
$conn->close();  
header('Location: newemployee.php');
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
            <h1 class="heading">Update employee Information : </h1>
            <section>
                <form method="post" actions="" class="newemployeeForm"> 
                    <div class="form-label-input">
                        <label for="employename">Employee Name </label>
                        <input type="text" name="name" value="<?php echo $row['name']; ?>">
                    </div>
                    <div class="form-label-input">
                        <label for="employephone">Mobile  Number</label>
                        <input type="number" name="mobilenumber" value="<?php echo $row['mobilenumber'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="fathername">Father Name</label>
                        <input type="text" name="fathername" value="<?php echo $row['fathername'];?>">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="mothername">Mother Number</label>
                        <input type="text" name="mothername" value="<?php echo $row['mothername'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="email">Email</label>
                        <input type="email" name="email" value="<?php echo $row['email'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="address">Permanent Address</label>
                        <input type="text" name="permanentaddress" value="<?php echo $row['permanentaddress'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="address">Role</label>
                        <input type="text" name="role" value="<?php echo $row['role'];?>">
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