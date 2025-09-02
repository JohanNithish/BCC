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
$Edit=$_GET['edit'];
$Type=$_GET['topic'];
$View=$_GET['view'];
if($Type ==''){
header("Location:home.php");
}
if($Submit=='Save')
{
$countwhat = count($idea);

for($i=0; $i<$countwhat; $i++)
{
$Idea=addslashes($idea[$i]);
$insert_idea=mysqli_query($conn,"INSERT INTO bulb_on_ideas set mobile='$user_mobile', topic='$Type', idea='$Idea', created_datetime='$currentTime'");
}
if($insert_idea)
{
$msg = 'Ideas Added Successfully';

header('Location:bulb-on.php?msg='.$msg);

}
else
{
$alert_msg = 'Could not able to add try once again!!!';   
}
}

if($Submit=='Update')
{
$del_education = mysqli_query($conn,"delete from bulb_on_ideas where topic = '$Type' and  mobile = '$user_mobile'");

$countwhat = count($idea);

for($i=0; $i<$countwhat; $i++)
{
$Idea=addslashes($idea[$i]);
$update_idea=mysqli_query($conn,"INSERT INTO bulb_on_ideas set mobile='$user_mobile', topic='$Type', idea='$Idea', created_datetime='$currentTime'");
}
if($update_idea)
{
$msg = 'Ideas Updated Successfully';
header('Location:bulb-on.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}
$sel_idea=mysqli_query($conn,"select * from bulb_on_ideas where 1=1 and  topic = '$Type' and mobile='$user_mobile' order by id asc"); 
$Countidea = mysqli_num_rows($sel_idea); 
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
<body onload="getPost();">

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
<div class="row justify-content-center">
<div class="col-xl-8  wow fadeInUp">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-3">
<div class="card-title d-flex align-items-center justify-space-between">
<h5 class="mb-0 text-uppercase"><?=$Type; ?></h5>
<div>
<a href="bulb-on.php" class="btn btn-danger">Back</a>

</div>
</div>
<hr />
<div class="row g-3">
<div class="row" id="Regular" >
<div id="frm_scents">
<? if($Countidea =='0') { ?>
<div class="row g-2 mt-1">

<div class="col-10 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Idea's</label>

</div>

<div class="col-2 col-lg-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
</div>

<div class="row g-2 mt-1" id="p_scents">


<div class="col-10 col-ms-22">
<input type="text" class="form-control"   id="idea1" name="idea[]" placeholder="Idea" required>
</div>

<div class="col-2 col-lg-1 col-ms-10 d-flex gap-2">
<div class="col-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" class="plus-btn"> </a>
</div>
<div class="col-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/img/minus.png" class="plus-btn"></a></div>
</div>

</div>
<? } else { ?>

<div class="row g-2 mt-1">

<div class="col-10 col-ms-22">
<label for="inputLastName" class="form-label mt-20 mb-0">Idea's</label>

</div>
<? if($View =='' ) {  ?>
<div class="col-2 col-lg-1 col-ms-10">
<label for="inputtext" class="form-label mt-20 mb-0">Action</label>
</div>
<? } ?>
</div>
<? 
$SNo = 0;
while($row_idea=mysqli_fetch_array($sel_idea))
{ 
$SNo = $SNo + 1; 
$idea=$row_idea['idea'];

?>
<div class="row g-2 mt-1" id="p_scents">
<div class="col-<? if($View =='' ) {  ?>10<? } else { ?>12<? } ?> col-ms-22">
<input type="text" class="form-control" id="idea<?=$SNo?>" name="idea[]" value="<?=$idea; ?>"    placeholder="Idea" required>
</div>
<div class="col-2 col-lg-1 col-ms-10 d-flex gap-2">
<div class="col-6 col-ms-10 text-center">
<a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" class="plus-btn"> </a>
</div>
<div class="col-6 col-ms-10 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/img/minus.png" class="plus-btn"></a></div>
</div>

</div>
<? } } ?>
</div>
</div>
<!-- export-shiping.php -->
<? if($View =='' ) {  ?>
<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($Countidea >> 0 ) {   echo  "Update"; } else echo "Save";?>" >
</div> 
<? } ?>
</div>
</div></div></div></div>
</form>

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
<script src="adminln/assets/js/jquery-3.6.0.min.js"></script>
<script src="adminln/assets/js/jquery-ui.min.js"></script>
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
'<div class="row g-3 mt-1" id="p_scents"><div class="col-10 col-ms-22"><input type="text" class="form-control"  id="idea(' +
i +
')"name="idea[]" placeholder="Idea" required></div><div class="col-2 col-lg-1 d-flex gap-2 px-1"><div class="col-6 text-center"><a type="button" onclick="addBtn();"  ><img src="assets/img/plus2.png" class="plus-btn"> </a></div><div class="col-6 px-0 spc_remove" id="remScnt" onclick="removeCont(this);"><a type="button"  style="width: 100%"><img src="assets/img/minus.png" class="plus-btn"></a></div></div>'
).appendTo(scntDiv).find('input:first').focus();
i++;
return false;
}

function removeCont(_this) {
if(i==3){
  $('.spc_remove').hide();
}
if (i > 1) {
$(_this).parent().parent().remove();
i--;
}
}
</script>

</body>
</html>