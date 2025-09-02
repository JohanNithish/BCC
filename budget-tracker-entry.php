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
$Type = $_GET['type'];

if($Type == ''){
$Type = 'Income';
}else{
$Type = $Type;
}
$currentTime = date('Y-m-d H:i:s');
$currentMonth = date('F');
$currentYear = date('Y');

if($Filter=='Submit')
{
$currentYear = $getyear;
$currentMonth = $getmonth;
}

$timestamp = strtotime("$currentMonth");
$previousMonth = date('F', strtotime('-1 month', $timestamp));

if($Type == 'Income' || $Type == 'Expense' || $Type == 'Others'){

$sel_income=mysqli_query($conn,"select * from budget_wallet where 1=1 and type='$Type' and mobile='$user_mobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' order by id asc"); 

if(mysqli_num_rows($sel_income)>>0){ 
$output='';
$total_amount=0;
$SNo=0;
while($rows_income=mysqli_fetch_array($sel_income))
{ 
$SNo=$SNo+1;
$user_id=$rows_income['id'];
$category=$rows_income['category'];
$amount=$rows_income['amount'];
$budget_date=$rows_income['budget_date'];
$details=$rows_income['details'];
$BudgetDate=date('d-m-y',strtotime($budget_date));
$expense_category=$rows_income['expense_category'];
if($Type == 'Expense'){
$LastTD = '<td>'.$expense_category.'</td>';
}else{
$LastTD='';
}
$output .= '<tr><td>'.$BudgetDate.'</td><td>'.$category.'</td><td>₹ '.$amount.'</td><td>'.wordwrap($details, 20, "<br />\n").'</td>'.$LastTD.'</tr>';
$total_amount = $total_amount + $amount;
}
}
$URL="manage-budget-tracker.php";
}else{

$sel_income=mysqli_query($conn,"select * from budget_outstanding where 1=1 and type='$Type'  and mobile='$user_mobile' order by id asc"); 

if(mysqli_num_rows($sel_income)>>0){ 
$output='';
$total_amount=0;
$SNo=0;
while($rows_outstanding=mysqli_fetch_array($sel_income))
{ 
$SNo=$SNo+1;
$user_id=$rows_outstanding['id'];
$Title=$rows_outstanding['name'];
$amount=$rows_outstanding['amount'];
$description=$rows_outstanding['description'];
$Out_Type=$rows_outstanding['type'];
$output .= '<tr><td>'.$Title.'</td><td>₹ '.$amount.'</td><td>'.$description.'</td></tr>';
$total_amount = $total_amount + $amount;
}
}
$URL="manage-budget-outstanding.php";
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
<div class="row justify-content-center">
<div class="col-md-8">
<div class="page-breadcrumb gap-2 ps-0 d-flex flex-wrap flex-wrap align-items-center title-wob">
<a href="budget-tracker-entry.php?type=Income" class="btn btn<? if($Type!='Income'){?>-outline<?}?>-secondary padx-5 radius-10" >Income</a>
<a href="budget-tracker-entry.php?type=Expense" class="btn btn<? if($Type!='Expense'){?>-outline<?}?>-secondary padx-5 radius-10" >Expense </a>
<a href="budget-tracker-entry.php?type=Others" class="btn btn<? if($Type!='Others'){?>-outline<?}?>-secondary padx-5 radius-10" >Others</a>
<a href="budget-tracker-entry.php?type=Outstanding" class="btn btn<? if($Type!='Outstanding'){?>-outline<?}?>-secondary padx-5 radius-10" >Outstanding</a>
<a href="budget-tracker-entry.php?type=My Pending" class="btn btn<? if($Type!='My Pending'){?>-outline<?}?>-secondary padx-5 radius-10" >My Pending </a>

</div>
</div>
</div>
<? if($Type!='Outstanding' && $Type!='My Pending'){ ?>
<form action="#" class="mt-3 row justify-content-center" method="post" style="visibility: visible;">
	<div class="col-md-8 ">
<div class="row g-3">

<div class="col-md-3 mb-20">
<label class="form-label">Select Month</label>
<select class="form-select" name="getmonth" required="">
<option value="January" <? if($currentMonth == 'January'){ echo "selected"; }?>>January</option>
<option value="February" <? if($currentMonth == 'February'){ echo "selected";  }?>>February</option>
<option value="March" <? if($currentMonth == 'March'){ echo "selected";  }?>>March</option>
<option value="April" <? if($currentMonth == 'April'){ echo "selected";  }?>>April</option>
<option value="May" <? if($currentMonth == 'May'){ echo "selected";  }?>>May</option>
<option value="June" <? if($currentMonth == 'June'){ echo "selected";  }?>>June</option>
<option value="July" <? if($currentMonth == 'July'){ echo "selected";  }?>>July</option>
<option value="August" <? if($currentMonth == 'August'){ echo "selected";  }?>>August</option>
<option value="September" <? if($currentMonth == 'September'){ echo "selected";  }?>>September</option>
<option value="October" <? if($currentMonth == 'October'){ echo "selected";  }?>>October</option>
<option value="November" <? if($currentMonth == 'November'){ echo "selected";  }?>>November</option>
<option value="December" <? if($currentMonth == 'December'){ echo "selected";  }?>>December</option>	
</select>
</div>

<div class="col-md-3 mb-20">
<label class="form-label">Select Year</label>
<select class="form-select" name="getyear" required="">
<? $Years1 = date('Y');
$yearsToShow = 5;
for ($i = 0; $i < $yearsToShow; $i++) {
 $Years = ($Years1 - $i);
?>
<option value="<?=$Years; ?>" <? if($currentYear == $Years){ echo "selected"; }?>><?=$Years; ?></option>
<? } ?>
</select>
</div>


<div class="col-md-3 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-5" name="Filter" value="Submit">

</div>
</div> </div>
</form>
<? } ?>
<div class="row justify-content-center">
<div class="col-md-8 mt-4 mob-spc ">
<div class="card">


<div class="col-md-12 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme "><!-- bg-card-<?=$Type;?> -->
<div class="page-breadcrumb  d-flex align-items-center justify-content-between title-wob">
<div class="text-uppercase khm-head "><?=$Type; ?> - ₹ <?if($total_amount!=""){echo $total_amount;}else{echo "0";} ?></div> 
<a href="<?=$URL; ?>?type=<?=$Type; ?>&month=<?=$currentMonth; ?>&year=<?=$currentYear; ?>" class="wob-editbtn btn btn-primary"> <? if(mysqli_num_rows($sel_income)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>

</div>

<div class="card-body pb-1 pt-1">
<div class="table-responsive">
<table id="" class="table  table-bordered" style="width:100%">
<thead class="tbl-dark">
<? if($Type == 'Income' || $Type == 'Expense' || $Type == 'Others'){ ?>
<tr>
<th class="text-center">Date</th>
<th class="text-center"><? if($Type != 'Expense'){ echo "Category"; } else { echo "Expense"; } ?></th>
<th class="text-center">Amount</th>
<th class="text-center">Details</th>
<? if($Type == 'Expense'){ ?>
<th class="text-center">Category</th>
<? } ?>
</tr><? }else{ ?>
<th class="text-center">Category</th>
<th class="text-center">Amount</th>
<th class="text-center">Description</th>
<? } ?>
</thead>
<tbody>
<?=$output; ?>
</tbody>
</table>
</div>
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
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>


</body>
</html>