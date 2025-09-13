<form action="saveenquiry.php" method="post">
    Name <input type="text" name="Name"><br><br>
    Email ID<input type="email" name="Email"><br><br>
    Course<input type="text" name="Course"><br><br>
    Education<input type="text" name="Education"><br><br>
    Contact No.<input type="number" name="Contact"><br><br>
    Address<input type="text" name="Address"><br><br>
    <input type="submit" value="Save">
</form>

<a href="show.php">Show Data</a>

<form method="post">
    <input type="submit" name="show1" value="Show Enquiry">
</form>



<?php
/*
$x=@$_POST['show2'];
if(isset($x))
{
    include("show.php");
}
*/

include('show.php');
?>
