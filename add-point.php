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
$yesterday = date('Y-m-d', strtotime('-1 day'));
$sel_date = mysqli_query($conn,"select points from daily_point where mobile='$user_mobile' and type='User' and date ='$currentdate' ");
$today_count=mysqli_num_rows($sel_date);
$row_select = mysqli_fetch_all($sel_date);

$sel_tot_points = mysqli_query($conn,"select  COALESCE(SUM(points),0) AS total_points from daily_point where mobile='$user_mobile' and type='User' and date ='$currentdate' ");
$fetch_points = mysqli_fetch_array($sel_tot_points);
$today_points = $fetch_points['total_points'];

if($today_points!=''){
 $Today_points =$today_points;
}else{
 $Today_points =0; 
}


if(isset($_POST['Submit']))
{
if($today_count==0){
  $totalpoints = 0;
for($i=0; $i<count($task_name); $i++){
$totalpoints = $totalpoints + 1;
$TaskName = $task_name[$i];
$Points =  $_POST['point'.$totalpoints];
$insert_point=mysqli_query($conn,"insert daily_point set  task_name = '$task_name[$i]', date='$currentdate' , mobile='$user_mobile', points='$Points', type='User',  created_datetime='$currentTime' ");
}
if($insert_point){
  $msg = 'Daily Points Added Successfully';
  header('Location:list-point.php?msg='.$msg);
}
else{
  $alert_msg = 'Could not able to add try once again!!!';
}


}else{
  $alert_msg = 'You have already added points today!';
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
<body class="">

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
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
<div class="row">

<div class="col-lg-12 mt-3">
  <label for="date" class="form-label mb-0">Date: <span class="fw-bold"><?=date('d-m-Y', strtotime($currentdate))?> </span></label> 
</div>
<div class="col-lg-12 mt-2" id=totpoints>
  <label for="date" class="form-label mb-0" >Your Total Points</label>
<label id="total" class="mar-l-10 fw-bold"><?=$Today_points;?></label>
</div>
<div class="col-xl-12 mt-4" id="showpoint">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-4 ">
<div class="row g-3">
<h5 class="heading-5 fw-bold">Add Points</h5>
<div id="message" class="d-none mt-0"><label class="text-danger">Please select an option for all questions before submitting.</label></div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p2"><b>1) </b> Review and Plan for the Next Day done before Bed, the previous Day (200pts)</label>
<input type="hidden" name="task_name[]" value="Review and Plan for the Next Day done before Bed, the previous Day" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point1" id="p2y" <? if($row_select[0][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()" >
                  <label class="form-check-label" for="p2y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point1" id="p2n" value="0" onchange="getpoint()" <? if($row_select[0][0]=='0'){echo "checked";} ?>>
                  <label class="form-check-label" for="p2n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p3"><b>2) </b> Engage in Networking (Online or Offline) - 10 Min (200pts)</label>
<input type="hidden" name="task_name[]" value="Engage in Networking (Online or Offline) - 10 Min" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point2" id="p3y" <? if($row_select[1][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()" >
                  <label class="form-check-label" for="p3y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point2" id="p3n" value="0" onchange="getpoint()" <? if($row_select[1][0]=='0'){echo "checked";} ?>>
                  <label class="form-check-label" for="p3n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p4"><b>3) </b> Complete a High-Priority Task Before Noon (200pts)</label>
<input type="hidden" name="task_name[]" value="Complete a High-Priority Task Before Noon" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point3" id="p4y" <? if($row_select[2][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()" >
                  <label class="form-check-label" for="p4y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point3" id="p4n" value="0" onchange="getpoint()" <? if($row_select[2][0]=='0'){echo "checked";} ?>>
                  <label class="form-check-label" for="p4n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p5"><b>4) </b> Monitor Key Business Metrics (200pts)</label>
<input type="hidden" name="task_name[]" value="Monitor Key Business Metrics" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point4" id="p5y" <? if($row_select[3][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()" >
                  <label class="form-check-label" for="p5y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point4" id="p5n" value="0" onchange="getpoint()" <? if($row_select[3][0]=='0'){echo "checked";} ?>>
                  <label class="form-check-label" for="p5n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p6"><b>5) </b>Physical Activity for 60 minutes (Walking, Jogging, Yoga, Gym etc..) (200pts)</label>
<input type="hidden" name="task_name[]" value="Physical Activity for 60 minutes (Walking, Jogging, Yoga, Gym etc..)" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point5" id="p6y" <? if($row_select[4][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()" >
                  <label class="form-check-label" for="p6y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point5" id="p6n" value="0" onchange="getpoint()" <? if($row_select[4][0]=='0'){echo "checked";} ?>>
                  <label class="form-check-label" for="p6n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p7"><b>6) </b> Read a Business Article or Listen to a Podcast (200pts)</label>
<input type="hidden" name="task_name[]" value="Read a Business Article or Listen to a Podcast" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point6" id="p7y" <? if($row_select[5][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()" >
                  <label class="form-check-label" for="p7y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point6" id="p7n" value="0" onchange="getpoint()" <? if($row_select[5][0]=='0'){echo "checked";} ?>>
                  <label class="form-check-label" for="p7n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p8"><b>7) </b> Spend 10 Minutes on Skill Development (200pts)</label>
<input type="hidden" name="task_name[]" value="Spend 10 Minutes on Skill Development" >

</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point7" id="p8y" <? if($row_select[6][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()" >
                  <label class="form-check-label" for="p8y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point7" id="p8n" value="0"  onchange="getpoint()"<? if($row_select[6][0]=='0'){echo "checked";} ?>>
                  <label class="form-check-label" for="p8n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p9"><b>8) </b> Evaluate and Optimize a Business Process (200pts)</label>
<input type="hidden" name="task_name[]" value="Evaluate and Optimize a Business Process" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point8" id="p9y" <? if($row_select[7][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()" >
                  <label class="form-check-label" for="p9y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point8" id="p9n" value="0" onchange="getpoint()" <? if($row_select[7][0]=='0'){echo "checked";} ?>>
                  <label class="form-check-label" for="p9n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p10"><b>9)</b> Express Gratitude to a Team Member or Client (200pts)</label>
<input type="hidden" name="task_name[]" value="Express Gratitude to a Team Member or Client" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point9" id="p10y"<? if($row_select[8][0]=='200'){echo "checked";} ?> value="200" onchange="getpoint()">
                  <label class="form-check-label" for="p10y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point9" id="p10n" value="0" <? if($row_select[8][0]=='0'){echo "checked";} ?> onchange="getpoint()">
                  <label class="form-check-label" for="p10n">No</label>

                </div>

</div>
<div class="col-lg-8 col-xl-8 act-label">
  <label for="p11"><b>10)</b> Journal Key Business Learnings of the Day (200pts)</label>
<input type="hidden" name="task_name[]" value="Journal Key Business Learnings of the Day" >
</div>
<div class="col-md-3">
                    <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" onchange="getpoint()" name="point10" id="p11y"<? if($row_select[9][0]=='200'){echo "checked";} ?> value="200" >
                  <label class="form-check-label" for="p11y">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input pointscal" type="radio" name="point10" id="p11n" value="0" <? if($row_select[9][0]=='0'){echo "checked";} ?> onchange="getpoint()">
                  <label class="form-check-label" for="p11n">No</label>

                </div>

</div>



</div>




<div class="col-md-6 mt-3">

<input type="submit" name="Submit" class="btn btn-primary px-4 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add Points";?>" <?if($today_count!=0){echo "disabled";}?> >

</div>
</div>

</div>
</div>
</div>

</form>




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

function getpoint(){
var selected = document.getElementsByClassName("pointscal");
var totals = 0;
for (var i = 0; i < selected.length; ++i) { 
if(selected[i].checked == true){
totals = parseFloat(totals) + parseFloat(selected[i].value);
}
}
$("#total").html(totals);

};

function validateForm(form) {
let allChecked = $('input[type="radio"]:checked').length === $('input[type="radio"]').length / 2;
if (allChecked=='') {
$('#message').removeClass('d-none');
document.getElementById("message").scrollIntoView({ behavior: 'smooth', block: 'center' });

return false;
}

return confirm("Are you sure? Data cannot be modified.");
}



// function validateForm(form)
// {

// if(confirm("Are you sure, Data Cannot be Modify")) { 
// return true;
// }else{
// return false;	
// }

// }
</script>
</body>
</html>