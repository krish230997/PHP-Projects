






   

<?php
session_start();

if(empty($_SESSION['user']))
{
    ?>
    <script>
        alert("You need to Login!");window.location.href='index.php';
        </script>
    <?php
}


?>

<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<style>
img{
   height:91%;
    width:99%;
}


</style>
</head>

<nav class="navbar navbar-expand-lg navbar-dark" style="background:#ede5f2;width:99%;border:none;">
  <a class="navbar-brand" href="#" style="color:black"><b>Web Portal</b></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
  <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="Admin.php" style="color:black">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" style="color:black" data-toggle="modal" data-target="#exampleModal">Upload Media</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="showMediaAdmin.php" style="color:black">All Media</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="" style="color:black" data-toggle="modal" data-target="#exampleModal2">New User</b></a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link" href="" style="color:black"><b>Hello <?php echo $_SESSION['user']; ?> !!</b></a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="logout.php" style="color:black">Logout</a>
      </li>
    </ul>

  </div>
</nav>

<br>


<?php
include("conn.php");
$id=$_GET['eid'];
if(isset($_GET['eid']))
{
    $q="select * from upload where id='$id'";

$res=mysqli_query($conn,$q);

  while($row=mysqli_fetch_array($res))
{
    $vid=$row['photo'];

    ?>
    
       
        <video class="card-img-top" autoplay controls height="100%" width="100%">
              <source src="<?php echo $vid; ?>">
          </video>
<?php

}
}
?>