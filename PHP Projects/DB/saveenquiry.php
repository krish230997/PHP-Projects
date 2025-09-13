<?php
include("conn.php");

$a=$_POST['Name'];
$b=$_POST['Email'];
$c=$_POST['Course'];
$d=$_POST['Education'];
$e=$_POST['Contact'];
$f=$_POST['Address'];

$q1="select * from enquiry";

$res1=mysqli_query($conn,$q1);

while($row=mysqli_fetch_array($res1))
{
    $email=$row['email'];
    echo $email;
}
    

    if($email==$b)
    {
        ?>
    <script>alert("Already Exists");window.location.href="enquiryform.php";</script>
    <?php
    }
    else
    {
        $q="insert into enquiry(name,email,course,education,contact,address) values('$a','$b','$c','$d','$e','$f')";

        $res=mysqli_query($conn,$q);

        if($res)
        {
            ?>
            <script>alert("save success");window.location.href="enquiryform.php";</script>
            <?php
        }
        else
        {
            echo "something went wrong";
        }
    
    }
?>