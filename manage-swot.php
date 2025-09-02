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
header("Location:list-swot.php");
}
if($Submit=='Save')
{
$tot_count = 0;
$counttopic = count($topic);
for($i=0; $i<$counttopic; $i++)
{

$Topic=addslashes($topic[$i]);
if($Topic !=''){
$insert_swot=mysqli_query($conn,"INSERT INTO swot set type = '$Type', mobile = '$user_mobile', topic='$Topic', created_datetime='$currentTime'");
}
}
if($insert_swot)
{
$msg = 'Topic Added Successfully';
header('Location:list-swot.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{

$del_swot = mysqli_query($conn,"delete from swot where type = '$Type' and mobile = '$user_mobile'");

$tot_count = 0;
$counttopic = count($topic);

for($i=0; $i<$counttopic; $i++)
{
$Topic=addslashes($topic[$i]);
$Ratting=addslashes($ratting[$i]);
if($Topic !=''){
$update_swot=mysqli_query($conn,"INSERT INTO swot set  type = '$Type', mobile = '$user_mobile', topic='$Topic', created_datetime='$currentTime'");
}
}
if($update_swot)
{
$msg = 'Topic Updated Successfully';
header('Location:list-swot.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

$sel_values=mysqli_query($conn,"select * from swot where 1=1 and type = '$Type' and mobile='$user_mobile' order by sorting_order asc"); 
$Countswot = mysqli_num_rows($sel_values); 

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

<form action="#" method="post" enctype="multipart/form-data" name="form1">

<div class="row justify-content-center">
<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-3">
<div class="card-title justify-space-between d-flex align-items-center">
<h5 class="mb-0 text-uppercase"><?=$Type; ?> </h5>
<a href="list-swot.php" class="btn btn-danger px-3 py-1 rounded-1">Back</a>
</div>
<hr />
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countswot =='0') { ?>
<div class="row g-2 mt-1">
<div class="col-10 col-ms-80">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>

</div>


<div class="col-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">

<div class="col-10 col-ms-80">
<input type="text" class="form-control" id="topic1" name="topic[]" placeholder="Topic" required>
</div>

<div class="col-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" class="plus-btn"> </a>
</div>

<div class="col-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/img/minus.png" class="plus-btn"></a></div>

</div>
<? } else { ?>

<div class="row g-2 mt-1">
<div class="col-10 col-ms-80">
<label for="inputLastName" class="form-label mt-20 mb-0">Topic</label>
</div>
<div class="col-2 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>
<? 
$SNo = 0;
while($row_swot=mysqli_fetch_array($sel_values))
{ 
$SNo = $SNo + 1; 
$topic=$row_swot['topic'];

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-10 col-ms-80">
<input type="text" class="form-control" id="topic" name="topic[]" value="<?=$row_swot['topic']; ?>" placeholder="Topic" required>
</div>

<div class="col-1 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" class="plus-btn"> </a>
</div>

<div class="col-1 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/img/minus.png" class="plus-btn"></a></div>
</div>
<? } } ?>
</div>
</div>
<!-- export-shiping.php -->
<div class="col-12 mt-3">
<input type="submit" name="Submit" class="btn btn-primary px-3 py-1 rounded-1" value="<? if($Countswot >> 0) {   echo  "Update"; } else echo "Save";?>" >
</div> 

</div>

</div>
</div>
</div>
</form>
</div>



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
'<div class="row g-3 mt-1" id="p_scents"><div class="col-10 col-ms-80 mt-2"><input type="text" class="form-control" id="topic(' +
i +
')"name="topic[]" placeholder="Topic" required></div><div class="col-1 col-ms-10 mt-2 px-1 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" class="plus-btn"> </a></div><div class="col-1 ps-1 col-ms-10 mt-2 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button" style="width: 100%"><img src="assets/img/minus.png" class="plus-btn"></a></div></div>'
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