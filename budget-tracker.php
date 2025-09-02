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
$currentMonth = date('F');
$currentYear = date('Y');


$sel_expense = mysqli_query($conn,"select * from budget_wallet where type='Expense' and monthname(budget_date)='March'");

if($Filter=='Submit')
{
$currentYear = $getyear;
$currentMonth = $getmonth;
}

$timestamp = strtotime("$currentMonth");
$previousMonth = date('F', strtotime('-1 month', $timestamp));

$sel_sweet = mysqli_query($conn,"select * from sweet where mobile='$user_mobile'");
if(mysqli_num_rows($sel_sweet) >> 0){
$rowsweet=mysqli_fetch_array($sel_sweet);
foreach($rowsweet as $K1=>$V1) $$K1 = $V1;
}

$selOpeningBalance = mysqli_query($conn,"SELECT type,COALESCE(sum(amount),0) as TotalOpeningAmount FROM `budget_wallet` WHERE 1 and mobile='$user_mobile' and Monthname(budget_date) = '$previousMonth' and Year(budget_date)='$currentYear' group by type");
if(mysqli_num_rows($selOpeningBalance) >> 0){
while($row_openingbalance = mysqli_fetch_array($selOpeningBalance)){
if($row_openingbalance['type'] == 'Income'){
$IncomeOpening = $row_openingbalance['TotalOpeningAmount'];
}else if($row_openingbalance['type'] == 'Expense'){
$ExpensesOpening = $row_openingbalance['TotalOpeningAmount'];	
}else if($row_openingbalance['type'] == 'Others'){
$OthersOpening = $row_openingbalance['TotalOpeningAmount'];	
}
}
}
if($IncomeOpening !=''){
$IncomeOpening=$IncomeOpening;
}else{
$IncomeOpening=0;
}
if($ExpensesOpening !=''){
$ExpensesOpening=$ExpensesOpening;
}else{
$ExpensesOpening=0;
}
if($OthersOpening !=''){
$OthersOpening=$OthersOpening;
}else{
$OthersOpening=0;
}
$OpeningBalance = ($IncomeOpening+$OthersOpening)-$ExpensesOpening;

$sel_income=mysqli_query($conn,"select coalesce(sum(amount),0) as TotalAmount from budget_wallet where 1=1 and type='Income' and mobile='$user_mobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' order by id asc"); 
if(mysqli_num_rows($sel_income)>>0){ 
$rows_income=mysqli_fetch_array($sel_income);
$total_amount = $rows_income['TotalAmount'];
}

$sel_incomecat=mysqli_query($conn,"select *, sum(amount) as TotalAmount from budget_wallet where 1=1 and type='Income' and mobile='$user_mobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' group by category order by id asc"); 

if(mysqli_num_rows($sel_incomecat)>>0){ 
$outputincome='';
$total_amountcat=0;
$SNo=0;
while($rows_incomecat=mysqli_fetch_array($sel_incomecat))
{ 
$SNo=$SNo+1;
$user_id=$rows_incomecat['id'];
$category=$rows_incomecat['category'];
$amount=$rows_incomecat['TotalAmount'];
$budget_date=$rows_incomecat['budget_date'];
$details=$rows_incomecat['details'];
$BudgetDate=date('d-m-y',strtotime($budget_date));
$outputincome .= '<tr><td>'.$category.'</td><td>₹ '.$amount.'</td></tr>';
$total_amountcat = $total_amountcat + $amount;
}
}

$sel_expenses=mysqli_query($conn,"select * from budget_wallet where 1=1 and type='Expense' and mobile='$user_mobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' order by id asc"); 
if(mysqli_num_rows($sel_expenses)>>0){ 
$output1='';
$total_amount1=0;
$SNo=0;
$FixedAmount = 0;
$VariableAmount = 0;
while($rows_expense=mysqli_fetch_array($sel_expenses))
{ 
$SNo=$SNo+1;
$user_id=$rows_expense['id'];
$category=$rows_expense['category'];
$expense_category=$rows_expense['expense_category'];
$amount=$rows_expense['amount'];
$budget_date=$rows_expense['budget_date'];
$details=$rows_expense['details'];
$BudgetDate=date('d-m-y',strtotime($budget_date));
$output1 .= '<tr><td>'.$BudgetDate.'</td><td>'.$category.'</td><td>₹ '.$amount.'</td><td>'.wordwrap($details, 20, "<br />\n").'</td><td>'.$expense_category.'</td></tr>';
$total_amount1 = $total_amount1 + $amount;

}
}

$sel_expensescat=mysqli_query($conn,"select *, sum(amount) as totalExpenseAmount from budget_wallet where 1=1 and type='Expense' and mobile='$user_mobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' group by category order by id asc"); 
if(mysqli_num_rows($sel_expensescat)>>0){ 
$outputexpense='';
$total_amount1cat=0;
$SNo=0;
while($rows_expensecat=mysqli_fetch_array($sel_expensescat))
{ 
$SNo=$SNo+1;
$user_id=$rows_expensecat['id'];
$category=$rows_expensecat['category'];
$expense_category=$rows_expensecat['expense_category'];
$amount=$rows_expensecat['totalExpenseAmount'];
$budget_date=$rows_expensecat['budget_date'];
$details=$rows_expensecat['details'];
$BudgetDate=date('d-m-y',strtotime($budget_date));
$outputexpense .= '<tr><td>'.$category.'</td><td>₹ '.$amount.'</td></tr>';
$total_amount1cat = $total_amount1cat + $amount;

}
}

$sel_others=mysqli_query($conn,"select coalesce(sum(amount),0) as TotalAmount from budget_wallet where 1=1 and type='Others' and mobile='$user_mobile' and MONTHNAME(budget_date) = '$currentMonth' and Year(budget_date)='$currentYear' order by id asc"); 
if(mysqli_num_rows($sel_others)>>0){ 
$rows_others=mysqli_fetch_array($sel_others);
$total_amount3 = $rows_others['TotalAmount'];
}

$sel_oustanding=mysqli_query($conn,"select * from budget_outstanding where 1=1 and mobile='$user_mobile' order by id asc"); 
if(mysqli_num_rows($sel_oustanding)>>0){ 
$output4='';
$output5='';
$total_amount4=0;
$total_amount5=0;
$total_amount6=0;
$SNo=0;
while($rows_outstanding=mysqli_fetch_array($sel_oustanding))
{ 
$SNo=$SNo+1;
$user_id=$rows_outstanding['id'];
$Title=$rows_outstanding['name'];
$amount=$rows_outstanding['amount'];
$Out_Type=$rows_outstanding['type'];
if($Out_Type == 'Outstanding'){
$output4 .= '<tr><td>'.$Title.'</td><td>₹ '.$amount.'</td></tr>';
$total_amount4 = $total_amount4 + $amount;
}
else if($Out_Type == 'My Pending'){
$output5 .= '<tr><td>'.$Title.'</td><td>₹ '.$amount.'</td></tr>';
$total_amount5 = $total_amount5 + $amount;
}
}
}

// AND b.budget_date = '2025-02-20'
$sel_expense_category=mysqli_query($conn,"SELECT c.category AS expense_category, IFNULL(SUM(b.amount), 0) AS amount, CASE WHEN c.category = 'Necessity' THEN (s.necessity) WHEN c.category = 'Savings' THEN (s.savings) WHEN c.category = 'Investment' THEN (s.investment) WHEN c.category = 'Fun and Recreation' THEN (s.fun_recreation) WHEN c.category = 'Contribution' THEN (s.contribution) ELSE 0 END AS percentage_value FROM ( SELECT 'Necessity' AS category UNION ALL SELECT 'Savings' UNION ALL SELECT 'Investment' UNION ALL SELECT 'Fun and Recreation' UNION ALL SELECT 'Contribution' ) c LEFT JOIN `budget_wallet` b ON ( (c.category = 'Expenses' AND b.expense_category IN ('Var. Expense', 'Fix. Expense')) OR (c.category = b.expense_category AND c.category NOT IN ('Expenses')) ) AND b.type = 'Expense' AND b.mobile='$user_mobile' and MONTHNAME(b.budget_date) = '$currentMonth'  and Year(b.budget_date)='$currentYear' CROSS JOIN `sweet` s WHERE s.mobile='$user_mobile' GROUP BY c.category ORDER BY FIELD(c.category, 'Necessity', 'Savings', 'Investment', 'Fun and Recreation', 'Contribution')");

if(mysqli_num_rows($sel_expense_category)>>0){ 
$output2='';
$total_amount2=0;
$SNo=0;
while($rows_expense_category=mysqli_fetch_array($sel_expense_category))
{ 
$SNo=$SNo+1;
$user_id=$rows_expense_category['id'];
$expense_category=$rows_expense_category['expense_category'];
$SupportAmount=$rows_expense_category['amount'];
$percentage_value =$rows_expense_category['percentage_value'];
if($total_amount > 0){

$GoalPercentage = ($total_amount/100) *  $percentage_value;
$ActualPercentage = round(($SupportAmount/$total_amount) *  100);

// if(($expense_category =='Necessity' || $expense_category =='Fun and Recreation' || $expense_category =='Contribution') && ($SupportAmount <= $GoalPercentage)){
// $arrows='<i class="fas fa-arrow-down clr-arrow ms-2"></i>';
// }else  if(($expense_category =='Necessity' || $expense_category =='Fun and Recreation' || $expense_category =='Contribution') && ($SupportAmount > $GoalPercentage)){
// $arrows='<i class="fas fa-arrow-up clr-arrow ms-2"></i>';
// }else if(($expense_category =='Savings' || $expense_category =='Investment') && ($SupportAmount < $GoalPercentage)){
// $arrows='<i class="fas fa-arrow-down text-danger ms-2"></i>';

// }else{
// $arrows='';
// }

if($SupportAmount <= $GoalPercentage){
$arrows='<i class="fas fa-arrow-down clr-arrow ms-2"></i>';}else{
	$arrows='<i class="fas fa-arrow-up clr-arrow ms-2"></i>';
}
$output2 .= '<tr><td>'.$expense_category.'</td><td>'.$percentage_value.'%</td><td>₹ '.$GoalPercentage.'</td><td >₹ '.$SupportAmount.$arrows.' </td><td>'.$ActualPercentage.'%</td></tr>';
}
}
}

if($Submit=='Save')
{
$insert_sweet=mysqli_query($conn,"INSERT INTO sweet set mobile = '$user_mobile', necessity = '$Necessity', savings = '$Savings', investment = '$Investment', fun_recreation = '$Fun_recreation', contribution = '$Contribution', created_datetime = '$currentTime'");

if($insert_sweet)
{
$msg = 'Finance Added Successfully';
header('Location:budget-tracker.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}
}

if($Submit=='Update')
{
$update_sweet=mysqli_query($conn,"update sweet set necessity = '$Necessity', savings = '$Savings', investment = '$Investment', fun_recreation = '$Fun_recreation', contribution = '$Contribution' where mobile = '$user_mobile'");
if($update_sweet)
{
$msg = 'Sweet Updated Successfully';
header('Location:budget-tracker.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}
}

$profit = $total_amount-$total_amount1;
$ClosingAmount = $profit+$total_amount3+$OpeningBalance;
$TotalTurnover = $total_amount+$total_amount4;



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


<form action="#" class="wow fadeInLeft animated" method="post" style="visibility: visible;">
<div class="row g-3">

<div class="col-md-2 mb-20">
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

<div class="col-md-2 mb-20">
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
</div> 
</form>


<?  $sel_popup=mysqli_query($conn,"select * from sweet where 1=1 and mobile='$user_mobile' order by id asc");
$num_ins=mysqli_num_rows($sel_popup); ?>

<form action="#" method="post" class="row g-3 ms-2" id="sweet-form" enctype="multipart/form-data" <? if(mysqli_num_rows($sel_sweet) >> 0) { ?> style="display: none;" <? } ?> >
			<div class="col-12"><h5 class="mt-3">Finance - <span class="mb-0 text-primary txt-org" id="rem_perc"><?if($num_ins==0){echo"0";}else{echo "100";}?></span><small class="txt-org">%</small></h5></div>
<div class="row bg-lit ">
<div class="mb-3 ps-3"><label class="form-label">Necessity <small class="text-capitalize text-danger"><br>(Suggested - 65%)</small></label>
  <div class="d-flex gap-2 justify-content-lg-start justify-content-center"><input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" name="Necessity"  placeholder="Value..." value="<?=$necessity; ?>"  class="add_perc tofeed-text form-control text-center" onchange="addPerc(this.value,'65','Necessity');" required><span class="tofeed-percentage"> % </span>
</div></div>


<div class="mb-3"><label class="form-label">Savings <small class="text-capitalize text-danger"><br>(Suggested - 10%)</small></label>
  <div class="d-flex gap-2 justify-content-lg-start justify-content-center"><input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" name="Savings"  value="<?=$savings; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onchange="addPerc(this.value,'10','Savings');" required>
<span class="tofeed-percentage"> % </span>
</div>  </div>


<div class="mb-3"><label class="form-label">Investment <small class="text-capitalize text-danger"><br>(Suggested - 10%)</small></label>
  <div class="d-flex gap-2 justify-content-lg-start justify-content-center"><input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" name="Investment"  value="<?=$investment; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onchange="addPerc(this.value,'10','Investment');" required><span class="tofeed-percentage"> % </span>
</div></div>


<div class="mb-3"><label class="form-label">Fun & Recreation <small class="text-capitalize text-danger"><br>(Suggested - 10%)</small></label>
  <div class="d-flex gap-2 justify-content-lg-start justify-content-center"><input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" name="Fun_recreation"  value="<?=$fun_recreation; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center"onchange="addPerc(this.value,'10','Fun and Recreation');" required><span class="tofeed-percentage"> % </span>
</div></div>

<div class="mb-3"><label class="form-label">Contribution <small class="text-capitalize text-danger"><br>(Suggested - 5%)</small></label>
<div class="d-flex gap-2 justify-content-lg-start justify-content-center"><input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');" name="Contribution" value="<?=$contribution; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onchange="addPerc(this.value,'5','Contribution');" required><span class="tofeed-percentage "> % </span>
</div></div>

<div class="col-lg-1 align-self-end col-12 text-lg-start text-center pb-3" >
<input type="submit" name="Submit" id="perc_submit" class="btn btn-primary px-3" value="<? if(mysqli_num_rows($sel_sweet) >> 0){   echo  "Update"; } else echo "Save";?>" disabled></div>
</div>


	<!-- <div class="d-flex mb-3 mt-2 bg-lit">
<div class="mb-3 ps-3"><label class="form-label">Support</label>
<div class="d-flex"><input type="text" name="Support"  placeholder="Value..." value="<?=$support; ?>"  class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  required><span class="tofeed-percentage"> % </span>
</div></div>

<div class="mb-3"><label class="form-label">Wealth</label>
<div class="d-flex"><input type="text" name="Wealth"  value="<?=$wealth; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
<span class="tofeed-percentage"> % </span>
</div>	</div>


<div class="mb-3"><label class="form-label">Expense</label>
	<div class="d-flex"><input type="text" name="Expense"  value="<?=$expense; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  required><span class="tofeed-percentage"> % </span>
</div></div>


<div class="mb-3"><label class="form-label">Earning</label>
	<div class="d-flex"><input type="text" name="Earning"  value="<?=$earning; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center"onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required><span class="tofeed-percentage"> % </span>
</div></div>

<div class="mb-3"><label class="form-label">Tax</label>
	<div class="d-flex"><input type="text" name="Tax" value="<?=$tax; ?>"  placeholder="Value..." class="add_perc tofeed-text form-control text-center" onkeyup="addPerc();" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required><span class="tofeed-percentage "> % </span>
</div></div>

<div class="mb-3" style="align-self: end;">
<input type="submit" name="Submit" id="perc_submit" class="btn btn-primary px-3" value="<? if(mysqli_num_rows($sel_sweet) >> 0){   echo  "Update"; } else echo "Save";?>" <?if($num_ins==0){ ?> disabled<? } ?>></div>
</div> -->
</form>

<? if(mysqli_num_rows($sel_sweet) >> 0){ ?>
<div class="row g-3" >
<h3 class="text-center pt-4"><?=$currentMonth; ?> - <?=$currentYear; ?> Financial Overview</h3>

<div class="col-md-6 mob-spc align-self-center wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme ">


<div class="card-body pb-1 pt-1 bg-card">
<div class="table-responsive my-2">
	<div class="text-end mb-2">
	<a href="#" class="wob-editbtn btn btn-primary" onclick="showsweet()" >  Edit</a>
	</div>
<table id="" class="table table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center d-flex justify-content-between align-items-center">Finance </th>
<th class="text-center" colspan="2">GOAL</th>
<th class="text-center" colspan="2">Actual</th>

</tr>
</thead>
<tbody>
<?=$output2; ?>
</tbody>
</table>

<!-- 
<table id="" class="table table-bordered" style="width:100%">
<thead class="tbl-dark budget-balance">
<tr>
<th class="text-center"  colspan="2"> Bank Balance <a href="#" class="wob-editbtn btn btn-primary"  data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="getedit(0)" style="float: right;"> <? if(mysqli_num_rows($sel_bank_balance) >> 0){ ?> Edit<? }else{ echo "Add"; } ?></a></th>
</tr>

<tr>
<td class="text-center">Bank 1 Balance </td>
<td class="text-center" colspan="2">₹ <?=$bank_balance1; ?></td>
</tr>
<tr>
<td class="text-center">Bank 2 Balance </td>
<td class="text-center" colspan="2">₹ <?=$bank_balance2; ?></td>
</tr>

</thead>
</table> -->

</div>
</div>
</div>
</div>

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme">
<div class="card-body pb-1 pt-1">
<div class="table-responsive mt-2">
<table id="" class="table table-bordered" style="width:100%">
<thead class="tbl-dark budget-balance">
<tr class="opening-bg">
<td class="text-center text-white">Opening Balance </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?if($OpeningBalance!=''){echo $OpeningBalance;}else{echo "0";} ?></td>
</tr>
<tr class="income-bg">
<td class="text-center text-white">Total Income </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?if($total_amount!=''){echo $total_amount;}else{echo "0";} ?></td>
</tr>
<tr class="expense-bg">
<td class="text-center text-white">Total Expenses </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?if($total_amount1!=''){echo $total_amount1;}else{echo "0";} ?></td>
</tr>
<tr class="profit-bg">
<td class="text-center text-white">Profit </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?if($profit!=''){echo $profit;}else{echo "0";} ?></td>
</tr>
<tr class="other-bg">
<td class="text-center text-white">Others </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?if($total_amount3!=''){echo $total_amount3;}else{echo "0";} ?></td>
</tr>
<tr class="closing-bg">
<td class="text-center text-white">Closing Balance </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?if($ClosingAmount!=''){echo $ClosingAmount;}else{echo "0";} ?></td>
</tr>
</thead>
</table>
<table id="" class="table table-bordered" style="width:100%">
<thead class="tbl-dark budget-balance">
<tr class="outstanding-bg">
<td class="text-center text-white">Outstanding </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?if($total_amount4!=''){echo $total_amount4;}else{echo "0";} ?></td>
</tr>
<!-- <tr class="turnover-bg">
<td class="text-center text-white">Turn Over </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?=$TotalTurnover; ?></td>
</tr> -->
<tr class="pending-bg">
<td class="text-center text-white">My Pending </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?if($total_amount5!=''){echo $total_amount5;}else{echo "0";} ?></td>
</tr>
<!-- <tr class="fixed-bg">
<td class="text-center text-white">Fixed Expense </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?=$FixedAmount; ?></td>
</tr>
<tr class="variable-bg">
<td class="text-center text-white">Variable Expense </td>
<td class="text-center text-white" colspan="2" width="35%">₹ <?=$VariableAmount; ?></td>
</tr> -->
</thead>
</table>
</div>
</div>
</div>
</div>



<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb bg-card-Income d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head">Income - ₹ <?=$total_amountcat; ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
</ol>
</nav>
</div>
</div>

<div class="card-body pb-1 pt-1 bg-card-Income">
<div class="table-responsive">
<table id="" class="table table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>
<th class="text-center">Category</th>
<th class="text-center">Amount</th>
</tr>
</thead>
<tbody>
<?=$outputincome; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

<div class="col-md-6 mob-spc wow fadeInUp" data-wow-delay=".2s">
<div class="card  bg-theme bdr-theme">
<div class="page-breadcrumb bg-card-Expense d-sm-flex align-items-center title-wob">
<div class="text-uppercase khm-head">Expenses - ₹ <?=$total_amount1cat; ?></div> 
<div class="">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<!-- <li class="breadcrumb-item" aria-current="page">Home</li> -->
<!-- <li class="breadcrumb-item active" aria-current="page"> KHM</li> -->
</ol>
</nav>
</div>
<!-- <div class="ms-auto">
<div class="col">
<a href="manage-budget-tracker.php?type=Expense&month=<?=$currentMonth; ?>&year=<?=$currentYear; ?>" class="wob-editbtn btn btn-primary"> <? if(mysqli_num_rows($sel_expenses)>>0){  ?> Edit<? }else{ echo "Add"; } ?></a>
</div>
</div> -->
</div>

<div class="card-body pb-1 pt-1 bg-card-Expense">
<div class="table-responsive">
<table id="" class="table table-bordered" style="width:100%">
<thead class="tbl-dark">
<tr>

<th class="text-center">Category</th>
<th class="text-center">Amount</th>

</tr>
</thead>
<tbody>
<?=$outputexpense; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

</div>
<?}?>
</main>

<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-modal="true" role="dialog" >
  <div class="modal-dialog h-center my-0">
    <div class="modal-content">
      <div class="modal-header justify-content-center flex-wrap bg-danger">
        <div class="w-100 text-center text-white"><i class="fa fa-exclamation-triangle h1"></i></div>
        <h5 class="modal-title text-white" id="exampleModalLabel">Warning!</h5>
       
      </div>
      <div class="modal-body text-center">
       <div id="alert_popup"></div>
       <div> <button type="button" class="btn btn-danger mt-3" data-bs-dismiss="modal" aria-label="Close">Close</button></div>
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
<script type="text/javascript">
function addPerc(val,sugg,type){
  if(parseFloat(sugg)!=parseFloat(val)){
$('#alert_popup').html("The entered percentage for <b>"+type+"</b> differs from the suggested value of "+sugg+"%. Adjusting it can help ensure better progress.");
$('#myModal').modal('show');
}
var total = 0;
$('.add_perc').each(function(){
let value = parseFloat($(this).val()) || 0;
    total += parseFloat(value.toFixed(2));
});
total=parseFloat(total.toFixed(2));
$('#rem_perc').html(total);
if(total==100 ){
$('#perc_submit').attr("disabled", false);
}else{
$('#perc_submit').attr("disabled", true);
}
}
function showsweet(){
$("#sweet-form").slideDown();
}



</script>
</body>
</html>