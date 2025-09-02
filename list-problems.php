<?php
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$user_mobile=$_SESSION['mobile'];
$user_id=$_SESSION['id'];
$ID=$_GET['id'];
$ACT=$_GET['act'];
$sort=$_GET['soritng_star'];
if($user_mobile==''){header("Location:user-login.php");}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');

if($sort!=''){
   $subqry="and num_stars='".$sort."'";
}
if($Submit=='Save')
{

$insert_khm=mysqli_query($conn,"insert problem set  mobile='$user_mobile', problem_name='$problem_name', description='$description', num_stars='$num_stars', created_datetime='$currentTime'");
if($insert_khm)
{
$msg = 'Problems Added Successfully';
header('Location:list-problems.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}

if($Submit=='Update'){

$update_prob=mysqli_query($conn,"update problem set  problem_name='$problem_name', description='$description', num_stars='$num_stars', modified_datetime ='$currentTime' where id='$MenuId' ");

if($update_prob)
{
$msg = 'Problems Updated Successfully';
header('Location:list-problems.php?msg='.$msg);

}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

if($ACT != ''){
   $delete_group_khm = mysqli_query($conn,"delete from problem where id ='$ID' and mobile='$user_mobile' ");
   
   if($delete_group_khm){
    $msg = 'Problems Deleted Successfully';
   }
   else{
    $alert_msg = 'Could not able to delete try once again!!!';
   }

}
$currentTime = date('Y-m-d H:i:s');

$select_count=mysqli_query($conn,"select * from problem where mobile='$user_mobile' $subqry order by sorting_order asc");
$count_num = mysqli_num_rows($select_count);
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
<? if($count_num>>0 || $sort!=''){?>


<div class="page-breadcrumb gap-2 gap-2 d-flex flex-wrap mb-lg-4 mb-2 flex-wrap align-items-center title-wob star-size">
<a href="list-problems.php?soritng_star=1" class="wow fadeInLeft btn btn<? if($sort==1) { ?>-outline<?}?>-green padx-5 radius-10"> 1 </a>
<a href="list-problems.php?soritng_star=2" class="wow fadeInLeft btn btn<? if($sort==2){?>-outline<?}?>-blue padx-5 radius-10" data-wow-delay=".2s"> 2 </a>
<a href="list-problems.php?soritng_star=3" class="wow fadeInLeft btn btn<? if($sort==3){?>-outline<?}?>-yellow padx-5 radius-10" data-wow-delay=".4s"> 3 </a>
<a href="list-problems.php?soritng_star=4" class="wow fadeInLeft btn btn<? if($sort==4){?>-outline<?}?>-orange padx-5 radius-10" data-wow-delay=".6s"> 4</a>
<a href="list-problems.php?soritng_star=5" class="wow fadeInLeft btn btn<? if($sort==5){?>-outline<?}?>-red padx-5 radius-10" data-wow-delay=".8s"> 5 </a>
<a href="list-problems.php" class="wow fadeInLeft btn btn<? if($sort==''){?>-outline<?}?>-all padx-5 radius-10" data-wow-delay="1s">All </a>

</div>


<? } ?>

    <div class="row justify-content-center px-2">
<div class="card col-lg-9 wow fadeInUp">
  <div class="col mt-3 d-flex justify-space-between">
    <h4 class="mb-0 lh-base">List of Challenges</h4>
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getedit(0)">Add Challenges</button>

</div>
<? if($count_num !=0 ){ ?>

<div class="card-body px-1">
<div class="table-responsive">
<table id="" class="table table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="text-center w-10"><? if($sort==''){?><i class="fa fa-sort"></i><?}else{echo "#";}?></th>
<!-- <th>#</th> -->
<th>Challenges</th>
<th>Description</th>
<th>Urgency & Importance</th>
<th>Action</th>
</tr>
</thead>
<tbody <? if($sort==''){ ?>class="row_position" style="cursor: move;touch-action: auto;"<?}?>>
<?   
$SNo = 0;
while($row_khm=mysqli_fetch_array($select_count))
{ 
$SNo = $SNo + 1; 
$row_id=$row_khm['id'];
$problem_name=$row_khm['problem_name'];
$description=$row_khm['description'];
$num_stars=$row_khm['num_stars'];
?>
<tr id="<?php echo $row_id; ?>">
<td class="dot-btn text-center"><? if($sort==''){ ?><img src="assets/img/dots.png" class="dot-img op-6"><?}else{echo $SNo;}?></td>
<!-- <td><?=$SNo; ?></td> -->
<td><?=$problem_name; ?></td>
<td><?=wordwrap($description, 30, "<br />\n"); ?></td>
<td class="w-25">
<div class="d-flex gap-1 color-urgent-<?=$num_stars;?>"><?for ($x = 1; $x <= $num_stars; $x++) {
  echo "<i class=\"fa fa-circle-dot\"></i>";
} ?></div></td>
<td class="w-10">
<div class="d-flex gap-2 order-actions">
  
<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$row_id; ?>)"><i class="fa fa-edit"></i></a>
<a href="#" class="btn btn-add btn-sm" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-problems.php?act=delete&id=<?=$row_id ?>' }"><i class="fa fa-trash"></i></a>
</div>
</td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
<? } else{
  echo "<p class=\"mb-3\">No Records Found</p>";
} ?>
</div>
</div>


</div>



</main>


<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content bg-theme">
<div class="modal-header">
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card bg-theme-li border-top border-0 border-4 border-primary">
<div class="card-body card-bg mb-3 p-2">
<div id="output"></div>
</div>
</div>
</div>

</div>
</div>
</div>
<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/jquery-ui.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/jquery.ui.touch-punch.min.js"></script>
<script>

function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=problem",
success: function(result){
$("#output").html(result);
}});
}
</script>

<script type="text/javascript">
  if ("ontouchstart" in document.documentElement) {
    dragelement=".dot-btn";
  }else{
    dragelement="";
  }
    $(".row_position").sortable({
        handle: dragelement,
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
            url: 'ajax-problem.php',
            type: 'POST',
            data: {
                allData : aData
            },
            success: function(result) {

              $("#outss").html(result);
            }
        });
    }

</script>
<script type="text/javascript">
    function checkForm(){
        if(! $('input[name="num_stars"]:checked').val()) {
            $('#category').addClass('alert-radio');
            event.preventDefault();return
        } 
    }
</script>

</body>
</html>