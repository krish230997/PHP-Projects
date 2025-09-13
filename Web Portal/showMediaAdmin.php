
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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

$q="select * from upload";

$res=mysqli_query($conn,$q);
?>

    
<div class="container-fluid">
  
  <div class="row" class="col-sm-12">
  <?php
  while($row=mysqli_fetch_array($res))
{
    $vid=$row['photo'];
    $des=$row['name'];
    $id=$row['id'];
    //echo $vid;

    ?>
    <div class="col-sm-3">
        <div class="card" style="width: 18rem;">
       
        <video class="card-img-top" controls height="20%" width="20%">
              <source src="<?php echo $vid; ?>">
          </video>

          <div class="card-body">
            <h5 class="card-title"><?php echo $des; ?></h5>
            
            <a href="fullscreenadmin.php?eid=<?php echo $id; ?>" class="btn btn-success"><i class="fa fa-eye" style="font-size:20px"></i></a>
            <a href="deletemedia.php?eid=<?php echo $id; ?>" class="btn btn-danger"><i class="fa fa-trash" style="font-size:20px"></i></a>
            <a href="downloadmedia.php?eid=<?php echo $id; ?>" class="btn btn-info"><i class="fa fa-download" style="font-size:20px"></i></a>
          </div>
        </div>
    </div>
    <?php
}
?>
    
  </div>
</div>
    
<!--    endbody   -->





<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Upload Media</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
        <form method="post" action="UploadValidate.php" enctype="multipart/form-data">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Select Video File</label>
            <input type="file" class="form-control" name="myfile" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="">
            </div>
            
          <div class="form-group">
            <label for="exampleInputEmail1">Description</label>
            <input type="text" class="form-control" name="Des" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Description">
          </div>


          <button type="submit" class="btn btn-primary">Upload</button>
        </form>



      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
    </div>
  </div>
</div>






<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Student</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        

      <form method="post" action="SaveStudent.php">
  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" name="Email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email"> 
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Username</label>
    <input type="text" name="Username" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Username"> 
  </div>
  
  <div class="form-group">
    <label for="exampleInputPassword1">Password</label>
    <input type="password" name="Password" class="form-control" id="exampleInputPassword1" placeholder="Password">
  </div>
  
  <button type="submit" class="btn btn-primary">Register</button>
</form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Sign In</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
        <form method="post" action="UploadValidate.php" enctype="multipart/form-data">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Upload File</label>
            <input type="file" class="form-control" name="myfile" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="">
            </div>
            
          <div class="form-group">
            <label for="exampleInputEmail1">Description</label>
            <input type="text" class="form-control" name="Des" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Description">
          </div>


          <button type="submit" class="btn btn-primary">Upload</button>
        </form>



      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
    </div>
  </div>
</div>