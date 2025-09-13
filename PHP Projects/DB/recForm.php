<form method="post">
Enroll ID<input type="text" name="Id"><br><br>
<input type="submit" name="Check" value="Fetch Data">
</form>

<?php

include("conn.php");

$id=@$_POST['Id'];
if(isset($_POST['Check']))
{
    $q="select * from enrollment where id='$id'";

    $res=mysqli_query($conn,$q);

    while($row=mysqli_fetch_array($res))
    {
        $name=$row['name'];
        $email=$row['email'];
        $course=$row['course'];
        $fees=$row['fees'];
    }
}

?>

<form method="post" action="recSave.php">
    Name<input type="text" name="Name" value="<?php echo @$name; ?>" readonly><br><br>
    Course<input type="text" name="Course" value="<?php echo @$course; ?>" readonly><br><br>
    Email ID<input type="email" name="Email" value="<?php echo @$email; ?>" readonly><br><br>
    Fees<input type="text" name="Fees" value="<?php echo @$fees; ?>" readonly><br><br>
    DOP<input type="date" name="Dop"><br><br>
    Mode<select name="Mode">
            <option>Check</option>
            <option>Cash</option>
        </select><br><br>
    Paid<input type="text" name="Paid"><br><br>
    <input type="submit" value="Payment Done">
</form>

