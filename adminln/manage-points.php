<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');

$Sel_points = mysqli_query($conn,"select * from daily_point where mobile='$client_name' and type='Admin' and date='$date' ");
$count_pointsdate = mysqli_num_rows($Sel_points);

if(isset($_POST['add']))
{
if($count_pointsdate==0){
$totalpoints = 0;
for($i=0; $i<count($task_name); $i++){
$totalpoints = $totalpoints + 1;
$TaskName = $task_name[$i];
$Points =  $_POST['point'.$totalpoints];
$insert_point=mysqli_query($conn,"insert daily_point set  task_name = '$task_name[$i]', date='$date' , mobile='$client_name', points='$Points', type='Admin', created_datetime='$currentTime' ");
// echo "insert daily_point set  task_name = '$task_name[$i]', date='$date' , mobile='$client_name', points='$Points', type='Admin', created_datetime='$currentTime'<br>";
}
if($insert_point){
  $msg = 'User Points Added Successfully';
  header('Location:manage-points.php?msg='.$msg);
}
else{
  $alert_msg = 'Could not able to add try once again!!!';
}
}else{
  $alert_msg = 'You have already added points today!';
}
}


$MobileNo = $_SESSION['PHNUMBER'];
if(isset($_POST['Submit']))
{
$subqry ="and mobile='$client_name' and  date='$date'";
$Sel_overallpoint = mysqli_query($conn,"select COALESCE(sum(points),0) as TotalPoints from daily_point where mobile='$client_name'");
$row_overallpoints = mysqli_fetch_array($Sel_overallpoint);
$OverallPoints = $row_overallpoints['TotalPoints'];

$Sel_adminpoint = mysqli_query($conn,"select COALESCE(sum(points),0) as AdminPoints from daily_point where mobile='$client_name' and type='Admin' and date='$date' ");
$row_adminpoints = mysqli_fetch_array($Sel_adminpoint);
$AdminPoints = $row_adminpoints['AdminPoints'];


}



?>
<body>

<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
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
<div class="col-xl-12 ">
<div class="card ">
<div class="card-body p-5">
<div class="row g-3">

  
<div class="col-md-4 mar-t-5 self-center">
  <label for="inputFirstName" >Select User</label>
<select class="form-select mar-t-5" name="client_name" id="client_name" required>
<option value="" selected="">Select User</option>
<? 
$sql=mysqli_query($conn,"select * from registration where is_active=1 ORDER BY name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['mobile']?>" <? if($row['mobile'] == $client_name) { ?>selected<? } ?> ><? echo stripslashes($row['name']); echo ' - '; echo $row['mobile'];?></option>

<?
}
?>  </select>
</div>

<div class="col-md-2 mar-t-5 self-center">
  <label for="inputFirstName" >Select Date</label><br>
<input type="date" name="date" value="<?=$date?>" class="form-control mar-t-5" max="<?=$currentDate;?>" required>
</div>

<div class="col-md-2 d-flex align-self-end gap-3">
  <input type="Submit" name="Submit" class="btn btn-primary f-l " onClick="getid(0)"  value="Submit"  >
  <a href="manage-points.php" ><input type="button" name="button" class="btn btn-danger f-l aling-cent mar-l-10" value="Clear" ></a>
  </div>
  <div class="col-md-1 mar-t-5 self-end">
  
  </div>
</div>
</div>

</div>
  </div>
  </div>
</form>

      
<? 
if($date!='' && $client_name!=''){
?> 
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return confirm('Are you sure? Data cannot be modified.');" name="form2">
  <input type="hidden" name="date" value="<?=$date?>" class="form-control mar-t-5">
  <input type="hidden" name="client_name" value="<?=$client_name?>" class="form-control mar-t-5">
<div class="card border-top border-0 border-4 border-primary text-dark">

<? if($count_pointsdate == 0){ ?>
<div class="col-md-9  p-5 ">
<div class="row" >

<div class="col-md-6 mb-3">
<label for="inputMenu" class="form-label" style="font-weight: 700;font-size: 16px; ">Admin Points <span id="total">0</span></label>


</div>
<div class="col-md-3 mb-3">
<label for="inputMenu" class="form-label" style="font-weight: 700;font-size: 16px; ">Overall Points <span id="overall_val"><?=$OverallPoints; ?></span></label>
</div>
<div class="col-lg-6  act-label">
<label for="p1"><b>1) </b> Chat/Whatsapp Group - Acknowledge All Messages / Appreciate Relevant Message   (300pts)</label>
<input type="hidden" name="task_name[]" value="Chat/Whatsapp Group - Acknowledge All Messages / Appreciate Relevant Message" >
</div>
<div class="col-md-3 ">
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point1" id="p1y"  value="300" onchange="getpoint(1)" >
<label class="form-check-label" for="p1y">Yes</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point1" id="p1n" value="0" onchange="getpoint(1)" checked="">
<label class="form-check-label" for="p1n">No</label>

</div>

</div>
<!-- <div class="col-lg-6 mt-3 act-label">
<label for="p2"><b>2) </b> Complete and post the task before the start of next week - weekly basis (100 points)</label>
<input type="hidden" name="task_name[]" value="Complete and post the task before the start of next week - weekly basis" >
</div>
<div class="col-md-3 mt-3">
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point2" id="p2y"  value="100" onchange="getpoint(1)" >
<label class="form-check-label" for="p2y">Yes</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point2" id="p2n" value="0" onchange="getpoint(1)" checked="">
<label class="form-check-label" for="p2n">No</label>

</div>
</div> -->
<div class="col-lg-6  mt-3 act-label">
<label for="p3"><b>2) </b> Post the positive experience of the week - weekly basis (200pts)</label>
<input type="hidden" name="task_name[]" value="Post the positive experience of the week - weekly basis" >
</div>
<div class="col-md-3  mt-3">
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point2" id="p2y"  value="200" onchange="getpoint(1)" >
<label class="form-check-label" for="p2y">Yes</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point2" id="p2n" value="0" onchange="getpoint(1)" checked="">
<label class="form-check-label" for="p2n">No</label>

</div>

</div>
<div class="col-lg-6 mt-3 act-label">
<label for="p2"><b>3) </b> Redemption Point</label>
<input type="hidden" name="task_name[]" value="Redemption Point" >
</div>

<div class="col-md-3 mt-3">
<div class="form-group">
<input class="form-control pointscal" type="number" name="point3" id="redemption"  onchange="getpoint(2)" required="">


</div>

</div>
<div class="col-lg-6  mt-3 act-label">
<label for="p3"><b>4) </b> Attendance (500pts)</label>
<input type="hidden" name="task_name[]" value="Attendance - weekly basis" >
</div>
<div class="col-md-3  mt-3">
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point4" id="p4y"  value="500" onchange="getpoint(1)" >
<label class="form-check-label" for="p4y">Yes</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point4" id="p4n" value="0" onchange="getpoint(1)" checked="">
<label class="form-check-label" for="p4n">No</label>

</div>

</div>
<div class="col-md-6 just-center d-grid mt-4">
</div>
<div class="col-md-12 mt-4">

<input type="submit" name="add" class="btn btn-primary px-5" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >

</div>
</div>
</div><? } else { ?>
<div class="col-md-9  p-5 ">
<div class="row" >
<h6 class="alreadyadded text-danger fw-bold">Points Added Already!</h6>
<div class="col-md-6 mb-3">
<label for="inputMenu" class="form-label fw-bold" >Admin Points <span id="total"><?if($AdminPoints!=''){echo $AdminPoints;}else{
  echo "0";} ?></span></label>


</div>
<div class="col-md-3 mb-3">
<label for="inputMenu" class="form-label fw-bold" >Overall Points <span id="overall_val"><?=$OverallPoints; ?></span></label>
</div>

<?
$SNO = 0;
$TotalPoints = 0;
while($rowspoints = mysqli_fetch_array($Sel_points)){
$SNO=$SNO+1;
$Points = $rowspoints['points'];
$TotalPoints = $TotalPoints+$Points;
if($SNO == 1){
$Pointsval = '( 300 pts )';
}else if($SNO == 2){
$Pointsval = '( 200 pts )';
}else if($SNO == 3){
$Pointsval = '';
}else{
$Pointsval = '(500pts)';
}
?>
<div class="col-lg-6  mb-3 act-label">
<label for="p1"><b><?=$SNO; ?>) </b> <?=$rowspoints['task_name']; ?> <?=$Pointsval; ?> </label>
<input type="hidden" name="task_name[]" value="Chat/Whatsapp Group - Acknowledge All Messages / Appreciate Relevant Message" >
</div>
<div class="col-md-3 mb-3">

<? if($rowspoints['task_name'] !='Redemption Point'){?>
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point<?=$SNO; ?>" id="py<?=$SNO; ?>"  value="<?=$Pointsval; ?>"  <? if($Points >> 0){ echo "checked"; } ?>>
<label class="form-check-label" for="py<?=$SNO; ?>">Yes</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input pointscal" type="radio" name="point<?=$SNO; ?>" id="px<?=$SNO; ?>" value="0"  <? if($Points == 0){ echo "checked"; } ?>>
<label class="form-check-label" for="px<?=$SNO; ?>">No</label>
</div>
<? } else {?>

<div class="form-group">
<input class="form-control pointscal" type="number" name="point4" value="<?=$Points; ?>" id="redemption"  required>
</div><? } ?>

</div>
<?} ?>

<div class="col-md-12 mt-4">
<input type="submit" name="add" class="btn-disabled btn btn-primary px-3" value="<? if($ID !='') {   echo  "Update"; } else echo "Add Points";?>"  disabled="">
</div>
</div>
</div>
<? } ?>
</div>
</form>
<? } ?>





  </div>

 
</form>
<script>
function getpoint(type){
      var selected = document.getElementsByClassName("pointscal");
      var totals = 0;
     
Textotals = $("#redemption").val();
if(Textotals == ''){
Textotals = 0;
}  else{
  Textotals = Textotals;
}

          for (var i = 0; i < selected.length; ++i) { 
      if(selected[i].checked == true){
         totals = parseFloat(totals) + parseFloat(selected[i].value);
      }

      }


  totals = parseFloat(totals) + parseFloat(Textotals);  
 $("#total").html(totals);
 var user = '<?=$OverallPoints ?>';
  var overall = parseFloat(totals) + parseFloat(user);
  $("#overall_val").html(overall);
};


</script>
<?php
}
include 'template.php';
?>