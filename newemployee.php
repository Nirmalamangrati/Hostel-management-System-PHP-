<?php
include 'constud.php';
include 'validate.php';
if($_SERVER['REQUEST_METHOD']=='POST' && $conn==TRUE ){
    
    $fullname=$_POST['name'];
    $contact=$_POST['mobilenumber'];
    $fathername=$_POST['fathername'];
    $mothername=$_POST['mothername'];
    $email=$_POST['email'];
    $permanentaddress=$_POST['permanentaddress'];
    $role=$_POST['role'];
    $query= "INSERT INTO newemployee (name, mobilenumber, fathername, mothername, email, permanentaddress,role) VALUES ('$fullname','$contact','$fathername','$mothername','$email','$permanentaddress','$role')";
    $conn->query($query);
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
                    <li><a href="#">Add Student</a></li>
                    <li><a href="manageRoom.php">Manage Room</a></li>
                    <li><a href="studentDetails.php">Student Details</a></li>
                    <li><a href="payment.php">Payments</a></li>
                    <li><a href="Refund.php">Student's Refund</a></li>
                    <li><a href="employeepayment.php"> Employee Payment</a></li>
                    <li><a href="logout.php">Logout</a> </li>
                </ul>
            </nav>
        </aside>
        <section class="admin-pannel-content">
            <h1 class="heading">Employee</h1>
<div class="container">
            <section>
                <form method="post" class="newemployeeForm" action="" >  
                    <div class="form-label-input">
                        <label for="newemployeename"> Name </label>
                        <input type="text" name="name">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="mobilenumber">Mobile Number   </label>
                        <input type="number" name="mobilenumber">
                    </div>

                    <div class="form-label-input">
                        <label for="fathername">Father Name</label>
                        <input type="text" name="fathername">
                    </div>

                    <div class="form-label-input">
                        <label for="mothername">Mother Name</label>
                        <input type="text" name="mothername">
                    </div>
                    
                    <div class="form-label-input">
                        <label for="email">Email</label>
                        <input type="email" name="email">
                    </div>
                    <div class="form-label-input">
                        <label for="address">Permanent Address</label>
                        <input type="text" name="permanentaddress">
                    </div>
                        <div class="form-label-input">
                    <label for="designation">Role</label>
                        <br>
                    <select id="role" name="role" >
                            <option value="maintainance">Mainatainance</option>
                            <option value="Cook">Cook</option>
                            <option value="Housekeeping">Housekeeping</option>
                            <option value="PurchasingandInventoryControl">Purchasing and Inventory Control</option>
                            <option value="accounting">Accounting and Budgeting</option>
                            <option value="qualitycontrol">Quality Control</option>
                          </select>
                        </div>
                      <br>
                     <br>
                     <div class="form-label-input">
                        <input type="submit" value="Submit">
                        </div>
                </form>  
                 
                    <?php
                include 'newemploye.php';
                
                $query =" SELECT * FROM newemployee";
                $res = $conn->query($query);

                if($res -> num_rows > 0){
                    $a=1;
                echo "<table>";
                echo "<tr><th>S.No.</th><th>Name</th><th>Mobile Number</th><th>Father Name</th><th>Mother Name</th><th>Email</th><th>Permanent Address</th><th>Role</th><th>Action</th></tr>";
                while($row = $res->fetch_assoc() ){
                    echo "<tr>";
                    echo "<td>" .$a."</td>";
                    echo "<td>" .$row["name"] ."</td>";
                    echo "<td>" .$row["mobilenumber"] ."</td>";
                    echo "<td>" .$row["fathername"] ."</td>";
                    echo "<td>" .$row["mothername"] ."</td>";
                    echo "<td>" .$row["email"] ."</td>";
                    echo "<td>" .$row["permanentaddress"] ."</td>";
                    echo "<td>" .$row["role"] ."</td>";
                    echo "<td><a href="."updateofnewemploye.php?id=". $row["sid"]. ">Edit<a href="."deletenewemploye.php?id=". $row["sid"]. ">  Delete</td>";
                    echo "</tr>";
                    $a=$a+1;
                    
                }
                echo "</table>";
                }
                else{
                    echo "No Data Found";
                }
                ?>   
                </form>
            </section>
            
        </section>
        
    </main>
    
</body>
</html>