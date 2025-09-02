<?
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
session_start();
$ID = $_POST['id'];
$MobileNo = $_SESSION['PHNUMBER'];
$Group_name = $_POST['group_name'];
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
if($_POST['act']=='problem') 
{ 
if($ID !='0') {
$select_prob=mysqli_query($conn,"select * from problem where id='$ID' "); 
$prob=mysqli_fetch_array($select_prob);
foreach($prob as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" onsubmit="checkForm();" id="myForm" class=" p-2 row g-3" enctype="multipart/form-data">
  <div class=" card-title d-flex align-items-center  justify-space-between">
    <div class="d-flex  align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($prob==''){ echo "Add"; } else{ echo "Update"; } ?> Challenge Name</h5>
</div>

</div>
<hr class="m-0">
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Challenge Name</label>
<input type="text" class="form-control" id="problem_name" name="problem_name" value="<?=$problem_name; ?>" placeholder="Challenge Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
<input type="hidden" class="form-control"  name="old_problem_name" value="<?=$problem_name; ?>">
</div>

<div class="col-md-12">
<label for="inputMenu" class="form-label ">Description</label>
<textarea type="text" class="form-control" id="description" name="description"  placeholder="Description" required ><?=$description; ?></textarea>
</div>

<div class="col-md-9">
  <label for="category" class="form-label  mb-0">Urgency & Importance<br> <span class="trafic-label">(1 Less - 5 High)</span></label>
  <div class="star-col" id="category">
<input class="star star-5" id="star-5" type="radio" name="num_stars" value="5" <? if($num_stars==5){echo "checked";} ?>/>
<label class="star star-5" for="star-5"></label>
<input class="star star-4" id="star-4" type="radio" name="num_stars" value="4" <? if($num_stars==4){echo "checked";} ?>/>
<label class="star star-4" for="star-4"></label>
<input class="star star-3" id="star-3" type="radio" name="num_stars" value="3" <? if($num_stars==3){echo "checked";} ?> />
<label class="star star-3" for="star-3"></label>
<input class="star star-2" id="star-2" type="radio" name="num_stars" value="2"  <? if($num_stars==2){echo "checked";} ?>/>
<label class="star star-2" for="star-2"></label>
<input class="star star-1" id="star-1" type="radio" name="num_stars" value="1"  <? if($num_stars==1){echo "checked";} ?>/>
<label class="star star-1" for="star-1"></label>
</div>
</div>


<div class="col-6 " style="align-self: end;">
<input type="submit" id="star-clr" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>

<? } 

if($_POST['act']=='bulb_on') 
{ 
if($ID !='0') {
$select_bulb=mysqli_query($conn,"select * from bulb_on where id='$ID' "); 
$bulb_on=mysqli_fetch_array($select_bulb);
foreach($bulb_on as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3 p-2" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($bulb_on==''){ echo "Add"; } else{ echo "Update"; } ?> Topics</h5>
</div>
<hr class="m-0">
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Topic Name</label>
<input type="text" class="form-control" id="topic" name="topic" value="<?=$topic; ?>" placeholder="Topic Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
</div>



<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>



<? } if($_POST['act']=='budget_master') 
{ 
if($ID !='0') {
$select_budget=mysqli_query($conn,"select * from budget_master where id='$ID' ");
$ro_budget=mysqli_fetch_array($select_budget);
foreach($ro_budget as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3 p-2" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($budget_master==''){ echo "Add"; } else{ echo "Update"; } ?> Category</h5>
</div>
<hr class="mt-2 mb-0">
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Type</label><br>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type" value="Income" <? if($type =='Income' || $type=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="type">Income</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type1" value="Expense" <? if($type =='Expense') { echo 'checked'; } ?>>
<label class="form-check-label" for="type1">Expense</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type2" value="Others" <? if($type =='Others') { echo 'checked'; } ?>>
<label class="form-check-label" for="type2">Others</label>
</div>
<!-- <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type3" value="My Asset" <? if($type =='My Asset') { echo 'checked'; } ?>>
<label class="form-check-label" for="type3">My Asset</label>
</div> -->
</div>
<div class="col-md-12">
<label for="inputMenu" class="form-label ">Category Name</label>
<input type="text" class="form-control" id="category_name" name="category_name" value="<?=$category_name; ?>" placeholder="Category Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>">
</div>


<div class="col-6 " style="align-self: end;">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Save";?>" >
</div>
</form>



<? } if($_POST['act']=='bankbalance') 
{ 
if($MobileNo !='') {
$select_balance=mysqli_query($conn,"select bank_balance1, bank_balance2 from sweet where mobile='$MobileNo' "); 
$balance=mysqli_fetch_array($select_balance);
foreach($balance as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
  <div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c"><? if($bank_balance1==''){ echo "Add"; } else{ echo "Update"; } ?> Bank Balance</h5>
</div>
<hr>
<div class="col-md-6">
<label for="inputMenu" class="form-label ">Bank 1 Balance</label>
<input type="number" class="form-control" id="type" name="BankBalance1" value="<?=$bank_balance1; ?>" placeholder="Bank 1 Balance" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Group Name" required>

</div>

<div class="col-md-6">
<label for="inputMenu" class="form-label ">Bank 2 Balance</label>
<input type="number" class="form-control" id="type" name="BankBalance2" value="<?=$bank_balance2; ?>" placeholder="Bank 2 Balance" required >

</div>


<div class="col-6 " style="align-self: end;">
<input type="submit" name="BankBalance" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Save"; } else echo "Save";?>" >
</div>
</form>

<? } ?>
