<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$status=$_GET['status'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
$Expire_date_before = date('Y-m-d',strtotime('+30 days',strtotime($currentdate)));


if($fromDate !='' && $endDate !=''){
$subqry=" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
}else{
$subquery=" limit 200 ";
}


if($status !='')
{
if($status == 1){
$expiry_dateqry = "and (date(expire_date) NOT BETWEEN '$currentdate' and '$Expire_date_before')";
}else{
$expiry_dateqry = "and expire_date is null";	
}
$subqry = " and status = '".$status."'";
}


if($act=='delete' && $id>0) 
{

$select_post_image=mysqli_query($conn,"select * from comment where id='$ID' "); 


    $comment_DeleteValues = mysqli_query($conn,"delete from comment where id = '$ID' ");
   if($comment_DeleteValues)
   {
      $alert_msg = 'Comment Details Deleted Successfully';
      header('Location:list-commands.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:list-commands.php?alert_msg='.$alert_msg);
   }

}



//ajax status activation ends
?>


<body onload="getrenewaltype();">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Comments</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Comments</li>
</ol>
</nav>
</div>
<!--  <div class="ms-auto">
<div class="col">

<a href="add-product.php" class="btn btn-primary">Add Product</a>

</div>
</div> -->
</div>

<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<hr/>

<form action="<?=$_SERVER['PHP_SELF'];?>" class="mb-3" method="post">
<div class="d-flex gap-2">

<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>"  name="fromDate">

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>"  name="endDate">

</div>

<div class="col-lg-3 d-flex gap-2 flex-wrap mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">
<a href="list-commands.php" class="btn btn-danger">Clear</a>
</div>

</div> 
</form>
<?  $sel_values=mysqli_query($conn,"select * from comment where 1=1 $subqry  order by id desc $subquery"); 

if(mysqli_num_rows($sel_values)>>0){ 

?>


<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="ds-none">SNO</th>
<th>Date & Time</th>
<th>User Details</th>
<th>Post Title</th>
<th>Comment</th>
 <th>Action</th>



</tr>
</thead>
<tbody>
<?   

$SNo = 0;
if($offset ==0)
{
$SNo = 0;
}
else
{
$SNo = $offset;
}

while($rows_values=mysqli_fetch_array($sel_values))

{ 
$SNo = $SNo + 1; 
$comment_id=$rows_values['id'];
$comment=$rows_values['comment'];
$mobile=$rows_values['mobile'];
$status=$rows_values['status'];
$post_id=$rows_values['post_id'];

$created_datetime=$rows_values['created_datetime'];
$select_user_name=mysqli_query($conn,"select * from registration where mobile='$mobile' ");
$row_user_name=mysqli_fetch_array($select_user_name);
$UserName=$row_user_name['name'];

$select_title=mysqli_query($conn,"select title from post where id='$post_id' ");
$row_title=mysqli_fetch_array($select_title);
$title=$row_title['title'];

if($status == 1){
$Status='<span class="btn btn-success padx-5 radius-30">Approved</span>';
}else{
$Status='<span class="btn btn-danger padx-5 radius-30">Pending</span>'; 
}



$formattedNameS = ucwords(strtolower($name.' '.$lname));
$formattedcompany_name = ucwords(strtolower($company_name));
?>
<tr>
<td class="ds-none"><?=$SNo; ?></td>
<td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>
<td><?=$UserName; ?><br><?=$mobile; ?></td>
<td><?=wordwrap($title, 40, "<br />\n"); ?></td>
<td><?=wordwrap($comment, 20, '<br />', true); ?></td>

<td>
<div class="d-flex gap-2 order-actions">
<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-commands.php?act=delete&id=<?=$comment_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
	

</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>
<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0d6f00"></i>
</div>
<h5 class="mb-0 text-primary color-0d6f00">Update Approval Date</h5>
</div>
<hr>

<div id="output"></div>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<!-- <button type="button" class="btn btn-primary">Save changes</button> -->
</div>
</div>
</div>
</div>
<script>


function getedit(val){
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=user",
success: function(result){

$("#output").html(result);
}});
}

function getrenewaltype(type){
renewal_type = $("input[name='premium_type']:checked").val();
if(renewal_type == '0'){
var NextDate = 360;
}else{
var NextDate = 180;
}

var bb = $('#register_date').val();
var date = new Date(bb);
date.setDate(date.getDate() + (+NextDate));
var dd = date.getDate();
var mm = date.getMonth() + 1;
var y = date.getFullYear();
mm = mm > 9 ? mm : "0"+mm;
dd = dd > 9 ? dd : "0"+dd;
var expiryDate = dd + '-' + mm + '-' + y;
$('#end_date').html('<b>'+expiryDate+'</b>');

}


</script>


<?php

}

include 'template.php';

?>