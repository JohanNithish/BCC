<?php
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$user_mobile=$_SESSION['mobile'];
$user_id=$_SESSION['id'];
if($user_mobile==''){header("Location:user-login.php");}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');

$Date=$_GET['date'];
$Type=$_GET['type'];


$sel_date = mysqli_query($conn,"select task_name, points from daily_point where mobile='$user_mobile' and type='$Type' and date ='$Date' ");
$today_count=mysqli_num_rows($sel_date);

$sel_tot_points = mysqli_query($conn,"select  COALESCE(SUM(points),0) AS total_points from daily_point where mobile='$user_mobile' and type='$Type' and date ='$Date' ");
$fetch_points = mysqli_fetch_array($sel_tot_points);
$today_points = $fetch_points['total_points'];

if($today_points!=''){
 $Today_points =$today_points;
}else{
 $Today_points =0; 
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Business Championz Community</title>
<link rel="shortcut icon" type="image/x-icon" href="assets/img/fav-icon.png">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
<link rel="stylesheet" href="assets/css/all.min.css">
<link rel="stylesheet" href="assets/css/plugins/magnificpopup.css">
<style type="text/css">
  .container{
    display: block !important;
  }
</style>
</head>
<body class="">

<? include "header-post.php"; ?>

<main class="container ms-sidebar">

<? include "side-bar.php"; ?>

<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bx-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Successfully</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bx-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Error</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="row">
<div class="col-lg-6">
<div class="col-lg-12 mt-3">
  <label for="date" class="form-label mb-0">Date: <span class="fw-bold"><?=date('d-m-Y', strtotime($Date))?> </span></label> 
</div>
<div class="col-lg-12 mt-2" id=totpoints>
  <label for="date" class="form-label mb-0" >Your Total Points</label>
<label id="total" class="mar-l-10 fw-bold"><?=$Today_points;?></label>
</div>
</div>
<div class="col-lg-6 text-end"><a href="list-point.php" class="btn btn-danger px-3 py-1 rounded-1">Back</a></div>
<div class="col-xl-12 mt-4" id="showpoint">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-4 ">
<div class="row g-3">
<h5 class="heading-5 fw-bold">View Points <?if($Type=='Admin'){echo "<small class=\"text-success\">(Admin)</small>";}?></h5>

<? $SNO = 0;
$TotalPoints = 0;
while($rowspoints = mysqli_fetch_array($sel_date)){ 
  $Points = $rowspoints['points'];
  $task_name = $rowspoints['task_name'];
$TotalPoints = $TotalPoints+$Points;
  $SNO=$SNO+1; ?>
<div class="col-lg-6 col-xl-6 act-label">
  <label for="p2"><b><?=$SNO;?>) </b> <?=$task_name;?> </label>
<input type="hidden" name="task_name[]" value="Review and Plan the Day Before 7 AM" >
</div>
<div class="col-md-3">
    <? if($Points==0){ echo "<span class=\"text-danger fw-bold\">".$Points."</span>";}else{echo "<span class=\"text-success fw-bold\">".$Points."</span>";} ?>              
             

</div>
<?}?>




</div>




</div>

</div>
</div>
</div>





</main>


<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>