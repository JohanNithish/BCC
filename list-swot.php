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


$sel_strengths=mysqli_query($conn,"select * from swot where 1=1 and type='Strengths' and mobile='$user_mobile' order by sorting_order asc");
if(mysqli_num_rows($sel_strengths)>>0){ 
$output='';
$SNo=0;
while($rows_stengths=mysqli_fetch_array($sel_strengths))
{ 
$SNo=$SNo+1;
$user_id=$rows_stengths['id'];
$topic=$rows_stengths['topic'];
$output .= '<p class="mb-1 ds-flex"><img src="assets/img/strength.png" class="wdth-20">  
<span class="swoticonstrng">'.$topic.'</span></p> <hr class="mb-1 mt-1"/>';
}
}

$sel_week=mysqli_query($conn,"select * from swot where 1=1 and type='Weaknesses' and mobile='$user_mobile' order by sorting_order asc"); 
if(mysqli_num_rows($sel_week)>>0){ 
$output1='';
$SNo=0;
while($rows_week=mysqli_fetch_array($sel_week))
{ 
$SNo=$SNo+1;
$user_id=$rows_week['id'];
$topic=$rows_week['topic'];
$output1 .= '<p class="mb-1 ds-flex"><img src="assets/img/weakness.png" class="wdth-20">  
<span class="swoticonstrng">'.$topic.'</span></p> <hr class="mb-1 mt-1"/>';
}
}

$sel_opp=mysqli_query($conn,"select * from swot where 1=1 and type='Opportunities' and mobile='$user_mobile' order by sorting_order asc"); 
if(mysqli_num_rows($sel_opp)>>0){ 
$output2='';
$SNo=0;
while($rows_opp=mysqli_fetch_array($sel_opp))
{ 
$SNo=$SNo+1;
$user_id=$rows_opp['id'];
$topic=$rows_opp['topic'];
$output2 .= '<p class="mb-1 ds-flex"><img src="assets/img/oppurtun.png" class="wdth-20">  
<span class="swoticonstrng">'.$topic.'</span></p> <hr class="mb-1 mt-1"/>';
}
}


$sel_threats=mysqli_query($conn,"select * from swot where 1=1 and type='Threats' and mobile='$user_mobile' order by sorting_order asc"); 
if(mysqli_num_rows($sel_threats)>>0){ 
$output3='';
$SNo=0;
while($rows_threats=mysqli_fetch_array($sel_threats))
{ 
$SNo=$SNo+1;
$user_id=$rows_threats['id'];
$topic=$rows_threats['topic'];
$output3 .= '<p class="mb-1 ds-flex"><img src="assets/img/threats.png" class="wdth-20">  
<span class="swoticonstrng">'.$topic.'</span></p> <hr class="mb-1 mt-1"/>';
}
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
<body >

<? include "header-post.php"; ?>
 

<main class="container ms-sidebar">

    <? include "side-bar.php"; ?>

<div class="row swot-sec">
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
<div class="col-md-6  mb-2 mob-spc">
<div class="pad-tb-50 strength bg-a57s9d5">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase"><span class="khm-head">Strength</span><span class="bottom-0 streopp border-s">S</span><a href="manage-swot.php?type=Strengths" class=""><? if(mysqli_num_rows($sel_strengths)>>0){  ?> <i class="fa fa-edit swot-edit-icon"></i>
<? }else{ ?> <img src="assets/img/plus.png" style="width: 25px;"><? } ?></a>
<? if(mysqli_num_rows($sel_strengths)>>1){  ?>
<a href="manage-sort-swot.php?type=Strengths" class="">
<i class="fa fa-sort bg-040404 swot-edit-icon"></i>
</a><? } ?>
</div> 


</div>
<? if(mysqli_num_rows($sel_strengths)>>0){  ?>
<div class="card-body pb-1 pt-1 px-3">
<div class="table-responsives mb-8 pr-35">
<?=$output; ?>
</div>
</div><? } ?>
</div>
</div>

<div class="col-md-6  mb-2 mob-spc">
<div class="pad-tb-50 week bg-a57s9d5">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase "><span class="khm-head">Weakness</span><span class="bottom-0 weekthreats border-w">W</span><a href="manage-swot.php?type=Weaknesses" class=""><? if(mysqli_num_rows($sel_week)>>0){  ?> <i class="fa fa-edit swot-edit-icon"></i><? }else{ ?> <img src="assets/img/plus.png" style="width: 25px;"><? } ?></a>
<? if(mysqli_num_rows($sel_week)>>1){  ?>
<a href="manage-sort-swot.php?type=Weaknesses" class="">
<i class="fa fa-sort bg-040404 swot-edit-icon"></i>
</a><? } ?>

</div> 

</div>
<? if(mysqli_num_rows($sel_week)>>0){  ?>
<div class="card-body pb-1 pt-1 px-3">
<div class="table-responsives mb-8 ">
<?=$output1; ?>
</div>
</div><? } ?>
</div>
</div>

<div class="col-md-6  mb-2 mob-spc">
<div class="pad-tb-50 oppert bg-a57s9d5">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase"><span class=" khm-head">Opportunities</span><span class="top-0 streopp border-o">O</span><a href="manage-swot.php?type=Opportunities" class=""><? if(mysqli_num_rows($sel_opp)>>0){  ?> <i class="fa fa-edit swot-edit-icon"></i><? }else{ ?> <img src="assets/img/plus.png" style="width: 25px;"><? } ?></a>
<? if(mysqli_num_rows($sel_opp)>>1){  ?>
<a href="manage-sort-swot.php?type=Opportunities" class="">
<i class="fa fa-sort bg-040404 swot-edit-icon"></i>
</a><? } ?>
</div> 


</div>
<? if(mysqli_num_rows($sel_opp)>>0){  ?>
<div class="card-body pb-1 pt-1 px-3">
<div class="table-responsives pr-35">

<?=$output2; ?>
</div>
</div><? } ?>
</div>
</div>

<div class="col-md-6  mb-2 mob-spc">
<div class="pad-tb-50 pl-50s threats bg-a57s9d5">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase"><span class=" khm-head">Threats</span><span class="top-0 weekthreats border-t">T</span><a href="manage-swot.php?type=Threats" class=""><? if(mysqli_num_rows($sel_threats)>>0){  ?> <i class="fa fa-edit swot-edit-icon"></i><? }else{ ?> <img src="assets/img/plus.png" style="width: 25px;"><? } ?></a>
<? if(mysqli_num_rows($sel_threats)>>1){  ?>
<a href="manage-sort-swot.php?type=Threats" class="">
<i class="fa fa-sort bg-040404 swot-edit-icon"></i>
</a><? } ?>
</div> 

</div>
<? if(mysqli_num_rows($sel_threats)>>0){  ?>
<div class="card-body pb-1 pt-1 px-3">
<div class="table-responsivess">
<?=$output3; ?>
</div>
</div><? } ?>
</div>
</div>

</div>

</div>



</main>

<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>