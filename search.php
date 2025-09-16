
<?php
 include 'constud.php';
     ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>search data</title>    <style>
      
      body{
             background-color: rgb(250, 242, 233);
            }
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
    <div class="container my-5">
        <form action="" method="post">
         <input type="text" placeholder="search here..." name="search">
         <button name="submit">Search</button> <br>
         <br> 
        </form>
        <div class="container"> 
            <table class="table">
                <?php
                if(isset($_POST['submit'])){
                    $search=$_POST['search'];
                    $sql = "SELECT * FROM addstudent where sid like '%$search%' or name like '%$search%' or phone like '%$search%' or pname like '%$search%' or pnumber like '%$search%' or roomnumber like '%$search%' or address like '%$search%'";
                    $result = mysqli_query($conn,$sql);
                    if($result)
                    {
                        if(mysqli_num_rows($result)>0)
                        {
                        echo '<thead>
                    <tr>
                    <th>sid </th>
                    <th> name </th>
                    <th>phone</th>
                    <th>pname</th>
                    <th>pnumber</th>
                    <th>roomnumber</th>
                    <th>address</th>
                    ';
                        $rows=mysqli_fetch_assoc($result);
                        echo'<tbody>
                        <tr>
                        <td>'.$rows['sid'].'</td>
                        <td>'.$rows['name'].'</td>
                         <td>'.$rows['phone'].'</td>
                          <td>'.$rows['pname'].'</td>
                           <td>'.$rows['pnumber'].'</td>
                            <td>'.$rows['roomnumber'].'</td>
                             <td>'.$rows['address'].'</td>
                        </tr>
                        </tbody>';
                         }else{
                            echo'<h2>Data are Not Found</h2>';
                         }
                }
                }
                ?>
                
            </table>
        </div>
    </div>
</body>
</html>