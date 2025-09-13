<?php
include("conn.php");
$id=$_GET['eid'];

if(isset($id))
{
    $q="select * from enquiry where id='$id'";

    $res=mysqli_query($conn,$q);

    while($row=mysqli_fetch_array($res))
    {
        $name=$row['name'];
        $email=$row['email'];
        $course=$row['course'];
        $education=$row['education'];
        $contact=$row['contact'];
        $address=$row['address'];
    }

    

    ?>

<form action="" method="post">
    Name <input type="text" name="Name" value="<?php echo $name; ?>"><br><br>
    Email ID<input type="email" name="Email" value="<?php echo $email; ?>"><br><br>
    Course<input type="text" name="Course" value="<?php echo $course; ?>"><br><br>
    Education<input type="text" name="Education" value="<?php echo $education; ?>"><br><br>
    Contact No.<input type="number" name="Contact" value="<?php echo $contact; ?>"><br><br>
    Address<input type="text" name="Address" value="<?php echo $address; ?>"><br><br>
    <input type="submit" name="upd" value="Update">
</form>

    <?php

}

?>

<?php

$a=@$_POST['Name'];
$b=@$_POST['Email'];
$c=@$_POST['Course'];
$d=@$_POST['Education'];
$e=@$_POST['Contact'];
$f=@$_POST['Address'];

if(isset($_POST['upd']))
{
           $q="update enquiry set name='$a',email='$b',education='$d',course='$c',contact='$e',address='$f' where id='$id'";

        $res=mysqli_query($conn,$q);

        if($res)
        {
            ?>
            <script>alert("Update success");window.location.href="enquiryform.php";</script>
            <?php
        }
        else
        {
            echo "something went wrong";
        }
    }
?>