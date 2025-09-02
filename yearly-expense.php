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

$sel_yearly=mysqli_query($conn,"select * from expenses where 1=1 and type='Yearly Expense' and mobile='$user_mobile' order by id asc"); 
if(mysqli_num_rows($sel_yearly)>>0){ 
$output3='';
$total_amount3=0;
$SNo3=0;
$Monthly_Total3=0;
while($rows_yearly=mysqli_fetch_array($sel_yearly))
{ 
$SNo3=$SNo3+1;
$user_id3=$rows_yearly['id'];
$expenses_name3=$rows_yearly['expenses_name'];
$amount3=$rows_yearly['amount'];
$monthly_amount3=$rows_yearly['monthly_amount'];
$output3 .= '<tr><td>'.$expenses_name3.'</td><td>₹ '.$monthly_amount3.'</td><td>₹ '.$amount3.'</td></tr>';
$total_amount3 = $total_amount3 + $amount3;
$Monthly_Total3 = $Monthly_Total3 + $monthly_amount3;
}
}
$sel_popup=mysqli_query($conn,"select * from tofeed where 1=1 and mobile='$user_mobile' order by id asc");
$num_ins=mysqli_num_rows($sel_popup);
if($num_ins==0){
header("Location:to-feed.php?alert_msg=Update To FEeD before Yearly Expense");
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
<body>

<? include "header-post.php"; ?>

<main class="container ms-sidebar">

<? include "side-bar.php"; ?>

<div class="row " >

  <?  
if($num_ins>>0){
 ?>
 <div class="row justify-content-center g-3">

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".4s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb  d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head"><? if(mysqli_num_rows($sel_yearly) == 0){  ?>Yearly Expense<? } ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<a href="manage-expenses.php?type=Yearly Expense" class="wob-editbtn btn btn-primary"><? if(mysqli_num_rows($sel_yearly)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
<!-- Modal -->
</div>
</div>
</div>
<? if(mysqli_num_rows($sel_yearly)>>0){  ?>
<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr class="vertical-middle">
<th class="text-center">Yearly Expense</th>
<th class="text-center">
Monthly ₹ <?=round($Monthly_Total3);?>
</th>
<th class="text-center">₹ <?=$total_amount3; ?></th>
</tr>
</thead>
<tbody>
<?=$output3; ?>
</tbody>
</table>
</div>
</div><? } ?>
</div>
</div>
</div>
</div>



<? }?>



</main>


<!-- popup area starts-->
<div class="comment-popup">
<div class="comment-container ">
<div id="comment-output">
</div>
</div>
</div>
<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>
<script>
function addPerc(val){
var total = 0;
$('.add_perc').each(function(){
let value = parseFloat($(this).val()) || 0;
    total += parseFloat(value.toFixed(2));
});
total=parseFloat(total.toFixed(2));
$('#rem_perc').html(total);
if(total==100 ){
$('#perc_submit').attr("disabled", false);
}else{
$('#perc_submit').attr("disabled", true);
}
}</script>

</body>
</html>