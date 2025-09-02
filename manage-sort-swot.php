<?php
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$user_mobile=$_SESSION['mobile'];
$user_id=$_SESSION['id'];
$Type=$_GET['type'];
if($Type ==''){
header("Location:list-swot.php");
}
if($user_mobile==''){header("Location:user-login.php");}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');

$select_swot=mysqli_query($conn,"select * from swot where mobile='$user_mobile' and type='$Type' order by sorting_order  asc ");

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

<div class="row justify-content-center">
<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-3">
<div class="card-title justify-space-between d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </h5>
<a href="list-swot.php" class="btn btn-danger px-3 py-1 rounded-1">Back</a>
</div>
<hr />
<div class="row">
<div class="table-responsive">
<table id="" class="table table-bordered" style="width:100%">
<thead>
<tr>

<th width="4%" class="text-center"><i class="fa fa-sort"></i></th>

<th>Topic</th>
</tr>
</thead>
<tbody class="row_position" style="cursor: move;">
<?   
$SNo = 0;
while($row_swot=mysqli_fetch_array($select_swot))
{ 
$SNo = $SNo + 1; 
$swot_id=$row_swot['id'];
$topic=$row_swot['topic'];

?>
<tr  id="<?php echo $swot_id; ?>">

<td class="dot-btn text-center"><img src="assets/img/dots.png" class="dot-img"></td>
<td><?=$topic; ?></td>
</tr>
<? } ?>
</tbody>
</table>


</div>
<div class="col-12 ">
<a href="list-swot.php?msg=Topic Updated Successfully" class="btn btn-primary px-3 py-1 rounded-1">Update</a>
</div> 
</div>
</div>
</div>
</div>



</div>



</main>

<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/jquery-3.6.0.min.js"></script>
<script src="adminln/assets/js/jquery-ui.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>
<script type="text/javascript">
$(".row_position").sortable({
delay: 150,
stop: function() {

var selectedData = new Array();
$(".row_position>tr").each(function() {
selectedData.push($(this).attr("id"));
});
updateOrder(selectedData);
}
});

function updateOrder(aData) {
$.ajax({
url: 'ajaxswot.php',
type: 'POST',
data: {
allData : aData
},
success: function(result) {
}
});
}

</script>
</body>
</html>