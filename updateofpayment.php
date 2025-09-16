<?php
include 'connect.php';
$idresult=mysqli_query($conn,"SELECT * FROM payment WHERE sid='".$_GET['id']."' ");
$row= mysqli_fetch_array($idresult);

if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE ){
    
    $query= "UPDATE payment SET name='".$_POST['name']."',amount='".$_POST['amount']."',roomno='".$_POST['roomno']."',date='".$_POST['date']."' WHERE sid='".$_GET['id']."';";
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
            <h1 class="heading">Update payment Information : <?php echo $row['name']; ?> </h1>
            <section>
                <form method="post" actions="" class="paymentForm"> 
                    <div class="form-label-input">
                        <label for="payment"> Name </label>
                        <input type="text" name="name" value="<?php echo $row['name']; ?>">
                    </div>
                    <div class="form-label-input">
                        <label for="amount">Amount</label>
                        <input type="number" name="amount" value="<?php echo $row['amount'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="roomno">Room Number</label>
                        <input type="number" name="roomno" value="<?php echo $row['roomno'];?>">
                    </div>
                    <div class="form-label-input">
                        <label for="date">Date</label>
                        <input type="datetime" name="date" value="<?php echo $row['date'];?>">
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