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
if($fromDate =='' && $endDate ==''){
$fromDate=date("Y-m-01");
$endDate=date('Y-m-t');
}

$select_points=mysqli_query($conn,"select *, sum(points) AS total_points  from daily_point where mobile='$user_mobile' and (date(date) BETWEEN '".$fromDate."' and '".$endDate."') group by date, type ORDER BY date desc "); 
$count_num = mysqli_num_rows($select_points);
  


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
<link rel="stylesheet" href="adminln/assets/plugins/datatable/css/dataTables.bootstrap5.min.css" />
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

<form action="<?=$_SERVER['PHP_SELF'];?>" class="mb-3" method="post">
<div class="row gap-2">

<div class="col-lg-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>"  name="fromDate">

</div>
<div class="col-lg-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>"  name="endDate">

</div>

<div class="col-lg-3 d-flex gap-2 flex-wrap mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">
<a href="list-point.php" class="btn btn-danger">Clear</a>
</div>

</div> 
</form>

<? if($count_num !=0 ){ ?>
<!--   <h5 class="mb-3 lh-base">Total Points: <span class="text-danger"><?=$TotalPoints;?></span></h5>
 --><div class="card">
<div class="col px-3 mt-3 d-flex justify-space-between">
<h4 class="mb-0 lh-base">List Points</h4>

</div>
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-bordered w-100">
<thead>
<tr>
<th class="d-none">Sno</th>
<th>Task Date</th>
<th>Total Point</th>
<th>Capture Date & Time</th>
<th>View</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_points=mysqli_fetch_array($select_points))
{ 
$SNo = $SNo + 1; 
$khm_id=$row_points['id'];
$task_name=$row_points['task_name'];
$mobile=$row_points['mobile'];
$type=$row_points['type'];
$date=$row_points['date'];
$created_datetime=$row_points['created_datetime'];
$points = $row_points['total_points'];
?>
<tr>
<td class="d-none"><?=$SNo;?></td>
<td ><?=date('d-m-Y', strtotime($date)); ?>
  <? if($type=='Admin'){echo "<br> <span class=\"text-success fw-bold\">Admin</span>";} ?>
</td>
<td><?=$points; ?></td>
<td><?=date('d-m-Y', strtotime($created_datetime));?><br>
   <?=date('h:i A', strtotime($created_datetime));?>
 </td> 
 <td><div class="d-flex gap-2 order-actions">
    <a href="view-points.php?date=<?=$date;?>&type=<?=$type;?>" class="btn btn-add btn-sm"><i class="fas fa-eye"></i></a>
    </div></td> 
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>

<? } else{
  echo "No Records Found";
} ?>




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
<script src="adminln/assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
      var table = $('#example2').DataTable( {
        lengthChange: false,
        buttons: [ 'copy', 'excel', 'pdf', 'print']
      } );

      table.buttons().container()
        .appendTo( '#example2_wrapper .col-md-6:eq(0)' );
    } );
</script>
</body>
</html>