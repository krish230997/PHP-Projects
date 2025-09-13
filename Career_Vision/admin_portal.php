
<?php

session_start();


if(empty($_SESSION['User']))
{
session_destroy();
echo "<script>alert('You need to Login');window.location.href='index.php';</script>";
}


date_default_timezone_set('Asia/Kolkata');

$date = date("Y-m-d");

include("conn.php");

$q1="select sum(paid_amount) from student_fees where dof='$date'";

$e1=mysqli_query($conn,$q1);

$r1=mysqli_fetch_array($e1);

$ca=$r1['sum(paid_amount)'];



?>

					<?php

						//$conn=mysqli_connect('localhost','root','','prime');
						$s=$_SESSION['User'];
						$query="select * from admin_login where user='$s'";
						$res=mysqli_query($conn,$query);
						while($row=mysqli_fetch_assoc($res))
						{
							$x=$row['email'];
							
							$im="<img src='".$row['path']."' height='48' width='48'></img>";
						}
						
						

						
					?>
					


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Career Vision</title> 
    <!-- Favicon-->
    <link rel="icon" href="images/icon.png" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap Core Css -->
    <link href="plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="plugins/node-waves/waves.css" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="plugins/animate-css/animate.css" rel="stylesheet" />

    <!-- Morris Chart Css-->
    <link href="plugins/morrisjs/morris.css" rel="stylesheet" />

    <!-- Custom Css -->
    <link href="css/style.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="css/themes/all-themes.css" rel="stylesheet" />
</head>

<body class="theme-red">
    <!-- Page Loader -->
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>
    <!-- #END# Overlay For Sidebars -->
    <!-- Top Bar -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="javascript:void(0);" class="bars"></a>
                <a class="navbar-brand" href="index.html">Career Vision Computer Education</a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <!-- Notifications -->
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <i class="material-icons">notifications</i>
                            <span class="label-count">7</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">NOTIFICATIONS</li>
                            <li class="body">
                                <ul class="menu">
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-light-green">
                                                <i class="material-icons">person_add</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>12 new members joined</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 14 mins ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-cyan">
                                                <i class="material-icons">add_shopping_cart</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>4 sales made</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 22 mins ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-red">
                                                <i class="material-icons">delete_forever</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4><b>Nancy Doe</b> deleted account</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 3 hours ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-orange">
                                                <i class="material-icons">mode_edit</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4><b>Nancy</b> changed name</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 2 hours ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-blue-grey">
                                                <i class="material-icons">comment</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4><b>John</b> commented your post</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 4 hours ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-light-green">
                                                <i class="material-icons">cached</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4><b>John</b> updated status</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> 3 hours ago
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-purple">
                                                <i class="material-icons">settings</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>Settings updated</h4>
                                                <p>
                                                    <i class="material-icons">access_time</i> Yesterday
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="footer">
                                <a href="javascript:void(0);">View All Notifications</a>
                            </li>
                        </ul>
                    </li>
                    <!-- #END# Notifications -->
                    <!-- Tasks -->
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <i class="material-icons">flag</i>
                            <span class="label-count">9</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">TASKS</li>
                            <li class="body">
                                <ul class="menu tasks">
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Footer display issue
                                                <small>32%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-pink" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 32%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Make new buttons
                                                <small>45%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-cyan" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 45%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Create new dashboard
                                                <small>54%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-teal" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 54%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Solve transition issue
                                                <small>65%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-orange" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 65%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <h4>
                                                Answer GitHub questions
                                                <small>92%</small>
                                            </h4>
                                            <div class="progress">
                                                <div class="progress-bar bg-purple" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" style="width: 92%">
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="footer">
                                <a href="javascript:void(0);">View All Tasks</a>
                            </li>
                        </ul>
                    </li>
                    <!-- #END# Tasks -->
                    <li class="pull-right"><a href="javascript:void(0);" class="js-right-sidebar" data-close="true"><i class="material-icons">more_vert</i></a></li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- #Top Bar -->
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">
                <div class="image">
					<?php echo $im; ?>
                </div>
                <div class="info-container">
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><b>Hello <?php echo @$_SESSION['User']; ?></b></div>
                    <div class="email">
					<?php echo $x; ?>
					</div>
                    <div class="btn-group user-helper-dropdown">
                        <i class="material-icons" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">keyboard_arrow_down</i>
                        <ul class="dropdown-menu pull-right">
                            <li><a href="pages/tables/user_profile.php"><i class="material-icons">person</i>Profile</a></li>
                            <li role="separator" class="divider"></li>
							<li><a href="#" data-toggle="modal" data-target="#smallModal"><i class="material-icons">lock</i>New Password</a></li>
                            <li><a href="#" data-toggle="modal" data-target="#updProfile"><i class="material-icons">add_a_photo</i>Change Profile</a></li>
                            
                            <li><a href="javascript:void(0);"><i class="material-icons">favorite</i>Likes</a></li>
                            <li role="separator" class="divider"></li>
                            <li><a href="logout.php"><i class="material-icons">input</i>Sign Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- #User Info -->
			
			
            <!-- Menu -->
			<?php
				if($s=="Admin")
				{
			?>
            <div class="menu">
                <ul class="list">
                    
                    <li class="active">
                        <a href="admin_portal.php">
                            <i class="material-icons">home</i>
                            <span>Home</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">layers</i>
                            <span>Institute Master</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="pages/tables/branch_list.php"><i class="material-icons">chevron_right</i><span>Branch Master</span></a>
                                    </li>
                                    <li>
                                        <a href="pages/tables/courses_list.php"><i class="material-icons">chevron_right</i><span>Courses</span></a>
                                    </li>
                                    <li>
                                        <a href="pages/tables/student_batches_list.php"><i class="material-icons">chevron_right</i><span>Batches</span></a>
                                    </li>
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">group</i>
                            <span>User Master</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="pages/tables/register_user_list.php">
											<i class="material-icons">chevron_right</i>
											<span>Registered Users</span>
										</a>
					
                                    </li>
                                    <li>
                                        <a href="pages/tables/block_users.php">
											<i class="material-icons">chevron_right</i>
											<span>Block Users</span>
										</a>
					
                                    </li>
                                    
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">help</i>
                            <span>Enquiry</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="student_enquiry.php">
											<i class="material-icons">chevron_right</i>
											<span>Add Enquiry</span>
										</a>
					
                                    </li>
									
                                    <li>
                                        <a href="pages/tables/student_enquiry_list.php">
											<i class="material-icons">chevron_right</i>
											<span>Search Enquiry</span>
										</a>
					
                                    </li>
									<li>
                                        <a href="pages/tables/follow_up_enquiry.php">
											<i class="material-icons">chevron_right</i>
											<span>Follow-Up Enquiry</span>
										</a>
					
                                    </li>
                                    
                                    
                        </ul>
                    </li>
	
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">person_add</i>
                            <span>Students</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="student_enroll.php"><i class="material-icons">chevron_right</i><span>Student Enrollment</span></a>
                                    </li>
									
									<li>
                                        <a href="pages/tables/student_enroll_list.php"><i class="material-icons">chevron_right</i><span>Student Master</span></a>
                                    </li>
									
                                    
									
                                    
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">playlist_add_check</i>
                            <span>Attendance</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="pages/tables/student_attendance.php"><i class="material-icons">chevron_right</i><span>Student Attendance</span></a>
                                    </li>
                                    <li>
                                        <a href="emp_attendance.php"><i class="material-icons">chevron_right</i><span>Employee Attendace</span></a>
                                    </li>
									
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">speaker_group</i>
                            <span>Accounts</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="pages/tables/fees_collection_list.php"><i class="material-icons">chevron_right</i><span>Fees Collection</span></a>
                                    </li>
                                    <li>
                                        <a href="pages/tables/emp_salray_list.php"><i class="material-icons">chevron_right</i><span>Employee Salary</span></a>
                                    </li>
									
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">report</i>
                            <span>Report</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="pages/tables/expense_list.php"><i class="material-icons">chevron_right</i><span>Expense Report</span></a>
                                    </li>
                                    <li>
                                        <a href="pages/tables/emp_att_list.php"><i class="material-icons">chevron_right</i><span>Employee Attendace Report</span></a>
                                    </li>
									
									<li>
                                        <a href="pages/tables/student_attendance.php"><i class="material-icons">chevron_right</i><span>Student Attendace Report</span></a>
                                    </li>
									
									<li>
                                        <a href="pages/tables/fees_collection_list.php"><i class="material-icons">chevron_right</i><span>Fees Collection Report</span></a>
                                    </li>
                                    
                        </ul>
                    </li>
			
                    <li class="header">LABELS</li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-red">donut_large</i>
                            <span>Important</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-amber">donut_large</i>
                            <span>Warning</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-light-blue">donut_large</i>
                            <span>Information</span>
                        </a>
                    </li>
                </ul>
            </div>
		   <?php
				}
				else
				{
			?>
			
			            <div class="menu">
                <ul class="list">
                    
                    <li class="active">
                        <a href="admin_portal.php">
                            <i class="material-icons">home</i>
                            <span>Home</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">layers</i>
                            <span>Institute Master</span>
                        </a>
						
						<ul class="ml-menu">
                                    
                                    <li>
                                        <a href="student_batches.php"><i class="material-icons">chevron_right</i><span>Batches</span></a>
                                    </li>
                                    
                        </ul>
                    </li>
					
					
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">help</i>
                            <span>Enquiry</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="student_enquiry.php">
											<i class="material-icons">chevron_right</i>
											<span>Add Enquiry</span>
										</a>
					
                                    </li>
									
                                    <li>
                                        <a href="pages/tables/student_enquiry_list.php">
											<i class="material-icons">chevron_right</i>
											<span>Search Enquiry</span>
										</a>
					
                                    </li>
									<li>
                                        <a href="pages/tabels/follow_enquiry_list.php">
											<i class="material-icons">chevron_right</i>
											<span>Follow-Up Enquiry</span>
										</a>
					
                                    </li>
                                    
                                    
                        </ul>
                    </li>
	
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">person_add</i>
                            <span>Students</span>
                        </a>
						
						<ul class="ml-menu">
                                    
                                    
									<li>
                                        <a href="#"><i class="material-icons">chevron_right</i><span>Certificates Allow List</span></a>
                                    </li>
                                    
                                    
                        </ul>
                    </li>
					
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">playlist_add_check</i>
                            <span>Attendance</span>
                        </a>
						
						<ul class="ml-menu">
                                    <li>
                                        <a href="student_attendance.php"><i class="material-icons">chevron_right</i><span>Student Attendance</span></a>
                                    </li>
                                    
                                    
                        </ul>
                    </li>
					
										
					<li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">report</i>
                            <span>Report</span>
                        </a>
						
						<ul class="ml-menu">
                                    
									
									<li>
                                        <a href="pages/tables/student_attendance.php"><i class="material-icons">chevron_right</i><span>Student Attendace Report</span></a>
                                    </li>
									
									<li>
                                        <a href="pages/tables/fees_collection_list.php"><i class="material-icons">chevron_right</i><span>Fees Collection Report</span></a>
                                    </li>
                                    
                        </ul>
                    </li>
			
                    <li class="header">LABELS</li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-red">donut_large</i>
                            <span>Important</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-amber">donut_large</i>
                            <span>Warning</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);">
                            <i class="material-icons col-light-blue">donut_large</i>
                            <span>Information</span>
                        </a>
                    </li>
                </ul>
            </div>
				<?php }?>
            <!-- #Menu -->
            <!-- Footer -->
            
            <!-- #Footer -->
        </aside>
        <!-- #END# Left Sidebar -->
        <!-- Right Sidebar -->
        <aside id="rightsidebar" class="right-sidebar">
            <ul class="nav nav-tabs tab-nav-right" role="tablist">
                <li role="presentation" class="active"><a href="#skins" data-toggle="tab">SKINS</a></li>
                <li role="presentation"><a href="#settings" data-toggle="tab">SETTINGS</a></li>
            </ul>
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane fade in active in active" id="skins">
                    <ul class="demo-choose-skin">
                        <li data-theme="red" class="active">
                            <div class="red"></div>
                            <span>Red</span>
                        </li>
                        <li data-theme="pink">
                            <div class="pink"></div>
                            <span>Pink</span>
                        </li>
                        <li data-theme="purple">
                            <div class="purple"></div>
                            <span>Purple</span>
                        </li>
                        <li data-theme="deep-purple">
                            <div class="deep-purple"></div>
                            <span>Deep Purple</span>
                        </li>
                        <li data-theme="indigo">
                            <div class="indigo"></div>
                            <span>Indigo</span>
                        </li>
                        <li data-theme="blue">
                            <div class="blue"></div>
                            <span>Blue</span>
                        </li>
                        <li data-theme="light-blue">
                            <div class="light-blue"></div>
                            <span>Light Blue</span>
                        </li>
                        <li data-theme="cyan">
                            <div class="cyan"></div>
                            <span>Cyan</span>
                        </li>
                        <li data-theme="teal">
                            <div class="teal"></div>
                            <span>Teal</span>
                        </li>
                        <li data-theme="green">
                            <div class="green"></div>
                            <span>Green</span>
                        </li>
                        <li data-theme="light-green">
                            <div class="light-green"></div>
                            <span>Light Green</span>
                        </li>
                        <li data-theme="lime">
                            <div class="lime"></div>
                            <span>Lime</span>
                        </li>
                        <li data-theme="yellow">
                            <div class="yellow"></div>
                            <span>Yellow</span>
                        </li>
                        <li data-theme="amber">
                            <div class="amber"></div>
                            <span>Amber</span>
                        </li>
                        <li data-theme="orange">
                            <div class="orange"></div>
                            <span>Orange</span>
                        </li>
                        <li data-theme="deep-orange">
                            <div class="deep-orange"></div>
                            <span>Deep Orange</span>
                        </li>
                        <li data-theme="brown">
                            <div class="brown"></div>
                            <span>Brown</span>
                        </li>
                        <li data-theme="grey">
                            <div class="grey"></div>
                            <span>Grey</span>
                        </li>
                        <li data-theme="blue-grey">
                            <div class="blue-grey"></div>
                            <span>Blue Grey</span>
                        </li>
                        <li data-theme="black">
                            <div class="black"></div>
                            <span>Black</span>
                        </li>
                    </ul>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="settings">
                    <div class="demo-settings">
                        <p>GENERAL SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Report Panel Usage</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Email Redirect</span>
                                <div class="switch">
                                    <label><input type="checkbox"><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                        <p>SYSTEM SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Notifications</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Auto Updates</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                        <p>ACCOUNT SETTINGS</p>
                        <ul class="setting-list">
                            <li>
                                <span>Offline</span>
                                <div class="switch">
                                    <label><input type="checkbox"><span class="lever"></span></label>
                                </div>
                            </li>
                            <li>
                                <span>Location Permission</span>
                                <div class="switch">
                                    <label><input type="checkbox" checked><span class="lever"></span></label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </aside>
        <!-- #END# Right Sidebar -->
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>DASHBOARD</h2>
            </div>

            <!-- Widgets -->
            <div class="row clearfix">
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
						<div class="info-box bg-pink hover-expand-effect">
							<div class="icon">
								<i class="material-icons">account_balance</i>
							</div>
							<div class="content">
								<div class="text">TOTAL AMOUNT</div>
								
								<div class="number count-to" data-from="0" data-to="<?php echo $ca; ?>" data-speed="1000" data-fresh-interval="20"></div>
							</div>
						</div>
					</div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
						<div class="info-box bg-cyan hover-expand-effect">
							<div class="icon">
								<i class="material-icons">help</i>
							</div>
							<div class="content">
								<div class="text">ENQUIRIES</div>
								<div class="number count-to" data-from="0" data-to="
									<?php
									
									//enquiry

										$eq="select count(id) from student_enquiry";
																
										$eq2=mysqli_query($conn,$eq);
																
										while($rf=mysqli_fetch_array($eq2))
										{
											$fe=$rf['count(id)'];
										}
										echo $fe;
									?>
								
								" data-speed="1000" data-fresh-interval="20"></div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
						<div class="info-box bg-light-green hover-expand-effect">
							<div class="icon">
								<i class="material-icons">watch_later</i>
							</div>
							<div class="content">
								<div class="text">RUNNING COURSES</div>
								<div class="number count-to" data-from="0" data-to="
								
								<?php 
								include("conn.php");
								
								$q="select count(cname) from courses";
								
								$r=mysqli_query($conn,$q);
								
								while($row=mysqli_fetch_array($r))
								{
									$x=$row['count(cname)'];
								echo $x; 
								}?>
								" data-speed="1000" data-fresh-interval="20"></div>
							</div>
						</div>
					</div>
                
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
						<div class="info-box bg-orange hover-expand-effect">
							<div class="icon">
								<i class="material-icons">group_add</i>
							</div>
							<div class="content">
								<div class="text">ENROLLED STUDENTS</div>
								<div class="number count-to" data-from="0" data-to="
								<?php
									
									//enquiry

										$eq="select count(id) from student_enroll";
																
										$eq2=mysqli_query($conn,$eq);
																
										while($rf=mysqli_fetch_array($eq2))
										{
											$fe=$rf['count(id)'];
										}
										echo $fe;
									?>
								" data-speed="1000" data-fresh-interval="20"></div>
							</div>
						</div>
				</div>
            </div>
            <!-- #END# Widgets -->
            <!-- CPU Usage -->
            <div class="row clearfix">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <div class="row clearfix">
                                <div class="col-xs-12 col-sm-6">
                                    <h2 style="font-size:25px;font-weight:bold">Collection Report</h2>
                                </div>
                                
                            </div>
                            
                        </div>
                        <div class="body">
                            <?php
		/*					
							$q1="select year(dof) from student_fees group by year(dof)";
							
$s1=mysqli_query($conn,$q1);
while($e1=mysqli_fetch_array($s1))
{
	$x1=$e1['year(dof)'];
}
echo $x1;

			*/				$q="select year(dof),month(dof),sum(paid_amount) from student_fees group by month(dof)";

//$q="select year(dof),month(dof),sum(paid_amount) from student_fees group by year(dof),month(dof)";


//for month
//$q="select sum(paid_amount),year(dof) from student_fees group by year(dof)";
	 
$s=mysqli_query($conn,$q);

while($e=mysqli_fetch_array($s))
{
	//echo $e['year(dof)']."<br>";
	//echo $e['month(dof)']."<br>";
	//echo $e['sum(paid_amount)']."<br>";
	$a=$e['sum(paid_amount)'];
	$b=$e['year(dof)'];
		if($e['month(dof)']==1)
		{
			$x1=$a;
		}
		
		if($b==2021)
		{
			$y1=$a;
		}
		
		
		
		if($e['month(dof)']==2)
		{
			$x2=$a;
		}
		
		if($e['month(dof)']==3)
		{
			$x3=$a;
		}
		
		if($e['month(dof)']==4)
		{
			$x4=$a;
		}
		
		if($e['month(dof)']==5)
		{
			$x5=$a;
		}
		
		if($e['month(dof)']==6)
		{
			$x6=$a;
		}
		
		if($e['month(dof)']==7)
		{
			$x7=$a;
		}
		
		if($e['month(dof)']==8)
		{
			$x8=$a;
		}
		
		if($e['month(dof)']==9)
		{
			$x9=$a;
		}
		
		if($e['month(dof)']==10)
		{
			$x10=$a;
		}
		
		if($e['month(dof)']==11)
		{
			$x11=$a;
		}
		
		if($e['month(dof)']==12)
		{
			$x12=$a;
		}
}

 
$dataPoints = array( 
	array("y" => @$x1, "label" => "Jan" ),
	array("y" => @$x2, "label" => "Feb" ),
	array("y" => @$x3, "label" => "March" ),
	array("y" => @$x4, "label" => "April" ),
	array("y" => @$x5, "label" => "May" ),
	array("y" => @$x6, "label" => "June" ),
	array("y" => @$x7, "label" => "July" ),
	array("y" => @$x8, "label" => "Aug" ),
	array("y" => @$x9, "label" => "Sept" ),
	array("y" => @$x10, "label" => "Oct" ),
	array("y" => @$x11, "label" => "Nov" ),
	array("y" => @$x12, "label" => "Dec" )
	
);


							?>
							
							<script>
window.onload = function() {
 
var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	theme: "dark3",
	title:{
		text: ""
	},
	axisY: {
		title: "Total Fees (in ₹)"
	},
	data: [{
		type: "column",
		yValueFormatString: "#,##0.## ₹",
		dataPoints: [{"y":16247,"label":"Jan"},{"y":3374,"label":"Feb"},{"y":null,"label":"March"},{"y":null,"label":"April"},{"y":null,"label":"May"},{"y":null,"label":"June"},{"y":null,"label":"July"},{"y":null,"label":"Aug"},{"y":null,"label":"Sept"},{"y":null,"label":"Oct"},{"y":5000,"label":"Nov"},{"y":200,"label":"Dec"}]	}]
});
chart.render();
 
}
</script>

<div id="chartContainer" style="height: 370px; width: 80%;"></div>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# CPU Usage -->
            <div class="row clearfix">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
                        <div class="header">
                            <div class="row clearfix">
                                <div class="col-xs-12 col-sm-6">
                                    <h2>CPU USAGE (%)</h2>
                                </div>
                                <div class="col-xs-12 col-sm-6 align-right">
                                    <div class="switch panel-switch-btn">
                                        <span class="m-r-10 font-12">REAL TIME</span>
                                        <label>OFF<input type="checkbox" id="realtime" checked><span class="lever switch-col-cyan"></span>ON</label>
                                    </div>
                                </div>
                            </div>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="javascript:void(0);">Action</a></li>
                                        <li><a href="javascript:void(0);">Another action</a></li>
                                        <li><a href="javascript:void(0);">Something else here</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div id="real_time_chart" class="dashboard-flot-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
                <!-- #END# Visitors -->
                <!-- Latest Social Trends -->
                
                <!-- #END# Answered Tickets -->
            </div>

            
                <!-- #END# Browser Usage -->
            </div>
        </div>
    </section>

    <!-- Jquery Core Js -->
    <script src="plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core Js -->
    <script src="plugins/bootstrap/js/bootstrap.js"></script>

    <!-- Select Plugin Js -->
    <script src="plugins/bootstrap-select/js/bootstrap-select.js"></script>

    <!-- Slimscroll Plugin Js -->
    <script src="plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="plugins/node-waves/waves.js"></script>

    <!-- Jquery CountTo Plugin Js -->
    <script src="plugins/jquery-countto/jquery.countTo.js"></script>

    <!-- Morris Plugin Js -->
    <script src="plugins/raphael/raphael.min.js"></script>
    <script src="plugins/morrisjs/morris.js"></script>

    <!-- ChartJs -->
    <script src="plugins/chartjs/Chart.bundle.js"></script>

    <!-- Flot Charts Plugin Js -->
    <script src="plugins/flot-charts/jquery.flot.js"></script>
    <script src="plugins/flot-charts/jquery.flot.resize.js"></script>
    <script src="plugins/flot-charts/jquery.flot.pie.js"></script>
    <script src="plugins/flot-charts/jquery.flot.categories.js"></script>
    <script src="plugins/flot-charts/jquery.flot.time.js"></script>

    <!-- Sparkline Chart Plugin Js -->
    <script src="plugins/jquery-sparkline/jquery.sparkline.js"></script>

    <!-- Custom Js -->
    <script src="js/admin.js"></script>
    <script src="js/pages/index.js"></script>

    <!-- Demo Js -->
    <script src="js/demo.js"></script>
</body>

<div class="modal fade" id="smallModal" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-bg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title" id="smallModalLabel" style="font-size:25px">Update Password</h2>
                        <hr>
						</div>
                        <div class="modal-body">
                           <form method="post" action="pages/tables/update_password_admin.php">
                                
                                
                                
                                    <div class="form-line">
                                        <input type="password" id="password" class="form-control" placeholder="Enter your Old password" name="opass" required>
                                    </div>
                                

                                
                                <br>
                                    <div class="form-line">
                                        <input type="password" id="password" class="form-control" placeholder="Enter your New password" name="npass" required>
                                    </div>
                                
								
                                <button type="submit" class="btn btn-primary m-t-15 waves-effect">Update</button>
                            </form>
                        </div>
                        <div class="modal-footer">
                            
                            <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>
                    </div>
                </div>
            </div>
			
			
			
<div class="modal fade" id="updProfile" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-bg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title" id="smallModalLabel" style="font-size:25px">Update Profile</h2>
                        <hr>
						</div>
                        <div class="modal-body">
						
							
								
                           <form method="post" action="" enctype="multipart/form-data">
                                
                                <label for="password">Profile Photo</label>
                                <div class="input-group">
								<span class="input-group-addon">
									<i class="material-icons">camera_alt</i>
								</span>
                                    <div class="form-line">
                                        <input type="file" id="password" class="form-control" placeholder="Enter your Old password" name="uploadfile" required>
                                    </div>
                                </div>

                                <button type="submit" name="chg" class="btn btn-primary m-t-15 waves-effect">Change</button>
                            </form>
							
							<?php

								error_reporting(0);

								?>



								<?php

								if(isset($_POST['chg']))
								{
									$conn=mysqli_connect('localhost','root','','prime');
								$user=$_SESSION['User'];

								$filename=$_FILES["uploadfile"]["name"];

								$tempname=$_FILES["uploadfile"]["tmp_name"];

								$folder="images/".$filename;

								move_uploaded_file($tempname,$folder);
								$q="update admin_login set path='$folder' where user='$user'";
								$r=mysqli_query($conn,$q);
								
								if($r)
								{
									echo "<script>window.location.href='admin_portal.php';</script>";
								}
								}
							?>
                        </div>
                        <div class="modal-footer">
                            
                            <button type="button" class="btn btn-danger waves-effect" data-dismiss="modal">CLOSE</button>
                        </div>
                    </div>
                </div>
            </div>

</html>
