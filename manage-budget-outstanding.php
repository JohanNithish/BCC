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

$Type=$_GET['type'];
if($Type ==''){
header("Location:home.php");
}
if($Submit=='Save')
{
$tot_count = 0;
$AmountCount = count($amount);
for($i=0; $i<$AmountCount; $i++)
{

$Amount=addslashes($amount[$i]);
$Name=addslashes($name[$i]);
$Description=addslashes($description[$i]);

$insert_monthlyoutstanding=mysqli_query($conn,"INSERT INTO budget_outstanding set type = '$Type', mobile = '$user_mobile', name='$Name',  amount='$Amount', description = '$Description', created_datetime='$currentTime'");
}

if($insert_monthlyoutstanding)
{
$msg = $Type.' Added Successfully';
header('Location:budget-tracker-entry.php?type='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_outstanding = mysqli_query($conn,"delete from budget_outstanding where type = '$Type' and mobile = '$user_mobile'");

$tot_count = 0;
if (!empty($amount)) {
$AmountCount = count($amount);
for($i=0; $i<$AmountCount; $i++)
{
$Amount=addslashes($amount[$i]);
$Name=addslashes($name[$i]);
$Description=addslashes($description[$i]);
$update_outstanding=mysqli_query($conn,"INSERT INTO budget_outstanding set type = '$Type', mobile = '$user_mobile', name='$Name',  amount='$Amount', description = '$Description', created_datetime='$currentTime'");
}


if($update_outstanding)
{
$msg = $Type.' Updated Successfully';
header('Location:budget-tracker-entry.php?type='.$Type.'&msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}else{
$msg = $Type.' Updated Successfully';
header('Location:budget-tracker-entry.php?type='.$Type.'&msg='.$msg);
}
}

$sel_values=mysqli_query($conn,"select * from budget_outstanding where 1=1 and type = '$Type' and mobile='$user_mobile' order by id asc"); 
$Countexpenses = mysqli_num_rows($sel_values); 

$Grid=3;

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


<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label ">

<div class="row pad-rm-0 justify-content-center">

<div class="col-xl-8 ">
<div class="card bg-theme border-top border-0 border-4 border-primary wow fadeInUp">
<div class="card-body p-3">
<div class="card-title justify-space-between d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </span></h5>
<a href="budget-tracker-entry.php?type=<?=$Type; ?>" class="btn btn-danger">Back</a>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countexpenses =='0') { ?>
<div class="row g-2 mt-1">


<div class="col-md-3 col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Title</label>
</div>
<div class="col-md-3 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Amount</label>
</div>

<div class="col-md-4 col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Description</label>
</div>

<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">#</label>
</div>
</div>
<div class="row g-2 mt-1" id="p_scents">


<div class="col-md-3 col-ms-35">
<input type="text" class="mft-13 form-control" id="name" name="name[]" placeholder="Title" required>
</div>

<div class="col-md-3 col-ms-35">
<input type="number" class="mft-13 form-control" id="amount" name="amount[]" placeholder="Rs." required>
</div>

<div class="col-md-4 col-ms-35">
<input type="text" class="mft-13 form-control" id="description" name="description[]" placeholder="Description" >
</div>

<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/img/minus.png" width="35px;"></a></div>
</div>

<? } else { ?>
<div class="row g-2 mt-1">
<div class="col-md-3 col-ms-55">
<label for="inputLastName" class="form-label mt-20 mb-0">Title</label>
</div>

<div class="col-md-3 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Amount</label>
</div>

<div class="col-md-4 col-ms-35">
<label for="inputLastName" class="form-label mt-20 mb-0">Description</label>
</div>

<div class="col-md-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">#</label>
</div>
</div>
<? 
$SNo = 0;
while($row_tracker=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 

$name=$row_tracker['name'];
$amount=$row_tracker['amount'];
$description=$row_tracker['description'];
?>

<div class="row g-2 mt-1" id="p_scents">
<div class="col-md-3 col-ms-35">
<input type="text" class="mft-13 form-control" id="name" value="<?=$name; ?>" name="name[]" placeholder="Title" required>
</div>
<div class="col-md-3 col-ms-35">
<input type="number" class="mft-13 form-control"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" id="amount" name="amount[]" value="<?=$amount; ?>"  placeholder="Rs." required>
</div>


<div class="col-md-4 col-ms-35">
<input type="text" class="mft-13 form-control" id="description" value="<?=$description; ?>" name="description[]" placeholder="Description" >
</div>

<div class="col-md-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" width="35px;"> </a>
</div>

<div class="col-md-1 col-ms-10 " id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/img/minus.png" width="35px;"></a></div>
</div>
<? } } ?>
</div>
</div>
<!-- export-shiping.php -->
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($Countexpenses >> 0) {   echo  "Update"; } else echo "Save";?>" >
</div> 
</div>
</div></div></div></div></div>
</form>


</main>

<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>
<script>
var scntDiv = $("#frm_scents");
var i = $("[id=p_scents]").length + 1;
if(i==2){
		$('.spc_remove').hide();
	}
function addBtn() {
if(i==2){
		$('.spc_remove').show();
	}
$(
'<div class="row g-3 mt-1" id="p_scents"><div class="col-md-3 col-ms-35"><input type="text" class="mft-13 form-control"  id="name(' +
i +
')"name="name[]" placeholder="Title" required></div><div class="col-md-3 col-ms-35"><input type="number" class="mft-13 form-control"  id="amount(' +
i +
')"name="amount[]" placeholder="Rs." required></div><div class="col-md-4 col-ms-35"><input type="text" class="mft-13 form-control"  id="description(' +
i +
')"name="description[]" placeholder="Description" ></div><div class="col-md-1 col-ms-10 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" width="35px;"> </a></div><div class="col-md-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button" style="width: 100%"><img src="assets/img/minus.png" width="35px;"></a></div></div>'
).appendTo(scntDiv).find('input:first').focus();
i++;
return false;
}

function removeCont(_this) {
if(i==3){
$('.spc_remove').hide();
}
if (i > 1) {
$(_this).parent().remove();
i--;
}
}

</script>  

</body>
</html>