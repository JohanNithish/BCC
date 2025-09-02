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
$Comp=$_GET['comp'];
$Khm_group=$_GET['khm_group'];
$Khm_title=$_GET['khm_title'];
$purpose_khm=$_GET['purpose_khm'];
if($user_mobile==''){header("Location:user-login.php");}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
$select_user_name=mysqli_query($conn,"select * from registration where mobile='$user_mobile' ");
$row_user_name=mysqli_fetch_array($select_user_name);
$UserName=$row_user_name['name'];
$profile_picture=$row_user_name['profile_picture'];
$profile_percentage=$row_user_name['profile_percentage'];

if($Submit=='Save')
{
   $select_same=mysqli_query($conn,"select * from bulb_on where mobile='$user_mobile'and topic='$topic'");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0){
$insert_traffic=mysqli_query($conn,"insert bulb_on set mobile='$user_mobile', topic='$topic', created_datetime='$currentTime'");
if($insert_traffic)
{
$msg = 'New Idea Added Successfully';
header('Location:bulb-on.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
else
{
$alert_msg = 'Already exists!!!';
}

}

if($Submit=='Update'){

$select_same=mysqli_query($conn,"select * from bulb_on where mobile='$user_mobile'and topic='$topic' and id!='$MenuId'");
$count_valid = mysqli_num_rows($select_same);
 if($count_valid==0 ){
$insert_traffic=mysqli_query($conn,"update bulb_on set mobile='$user_mobile', topic='$topic', modified_datetime='$currentTime' where id='$MenuId' ");
if($insert_traffic)
{
$msg = 'Idea Updated Successfully';
header('Location:bulb-on.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}
else
{
$alert_msg = 'Already exists!!!';
}
}

if($ACT != ''){
  $select_del_topic=mysqli_query($conn,"select topic from bulb_on where  id ='$ID' ");
$row_del_topics=mysqli_fetch_array($select_del_topic);
$del_topic=$row_del_topics['topic'];
$delete_bulb_on = mysqli_query($conn,"delete from bulb_on where id ='$ID' and mobile='$user_mobile' ");
$delete_list_ideas = mysqli_query($conn,"delete from bulb_on_ideas where topic = '$del_topic' and mobile='$user_mobile' ");
   if($delete_bulb_on &&  $delete_list_ideas){
    $msg = 'Idea Deleted Successfully';
   header('Location:bulb-on.php?msg='.$msg);
   }
   else{
    $alert_msg = 'Could not able to delete try once again!!!';
   }

}
$currentTime = date('Y-m-d H:i:s');

$select_count=mysqli_query($conn,"select * from bulb_on where mobile='$user_mobile' order by id  desc ");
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
    <div class="row justify-content-center px-3">
<div class="card col-lg-9 wow fadeInUp">
  <div class="col mt-3 d-flex justify-space-between">
    <h4 class="mb-0 lh-base">List My Ideas</h4>
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getedit(0)">Add Ideas</button>

</div>
<? if($count_num !=0 ){ ?>

<div class="card-body px-1">
<div class="table-responsive">
<table id="example" class="table table-bordered" style="width:100%">
<thead>
<tr>
<th>#</th>
<th>Idea Topics</th>
<th>Inside Idea's</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_traffic=mysqli_fetch_array($select_count))
{ 
$SNo = $SNo + 1; 
$traffic_id=$row_traffic['id'];
$Topic=$row_traffic['topic'];
$Time_period=$row_traffic['time_period'];
$status=$row_traffic['status'];
$created_datetime=$row_traffic['created_datetime'];
$sel_idea=mysqli_query($conn,"select * from bulb_on_ideas where 1=1 and  topic = '$Topic' and mobile='$user_mobile' order by id asc"); 
$Countidea = mysqli_num_rows($sel_idea); 

?>
<tr>

<td width="5%"><?=$SNo; ?></td>
<td><?if($Countidea !=0){   echo"<a class=\"text-dark\" href=\"add-bulb-on.php?topic=".$Topic."\">".$Topic." <small class=\"text-danger\">(".$Countidea." Idea's)</small> </a>";}else{  echo $Topic;}?></td>
<td width="10%">
  <div class="d-flex gap-2">
<? 
if($Countidea >>0){
?>
<a href="add-bulb-on.php?topic=<?=$Topic; ?>" ><img src="assets/img/eye.png" width="25px" class="mx-1"></a>
<?}else{?>
<a href="add-bulb-on.php?topic=<?=$Topic; ?>" ><img src="assets/img/plus.png" width="33px"></a>
<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$traffic_id; ?>)"><i class="fa fa-edit"></i></a><?}?>
<a href="#" class="btn btn-add btn-sm " data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='bulb-on.php?act=delete&id=<?=$traffic_id ?>' }"><i class="fa fa-trash"></i></a>

</div>
</td>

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
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>
<script>
function getedit(val){

$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=bulb_on",
success: function(result){
$("#output").html(result);
}});
}
</script>

</body>
</html>