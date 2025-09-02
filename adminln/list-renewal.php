<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$is_active=$_GET['is_active'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
$Expire_date_before = date('Y-m-d',strtotime('+30 days',strtotime($currentdate)));

if($type == 'MEM'){
$Memqry = " and membership_type='General IMPA Member Rs: 250'";
}else if($type == 'BEM'){
$Memqry = " and membership_type='Business Entrepreneurs Rs: 5000'";
}else if($type == 'B2B'){
$Memqry = " and membership_type='B2B Rs: 9000'";
}

if($Submit=='Approved')
{

if($premium_type == 0){
$Days='360';
}else{
$Days='180';	
}
$ExpireDate = date('Y-m-d', strtotime($register_date. ' + '.$Days.' days'));

$update_menu=mysqli_query($conn,"update registration set register_date = '$register_date', expire_date = '$ExpireDate', is_active='1', premium_type='$premium_type' where id='$MenuId' ");

if($update_menu)
{

$rs_SelReg = mysqli_query($conn,"select * from registration where id = '$MenuId'");
if(mysqli_num_rows($rs_SelReg)>0)
{
$rows_Reg = mysqli_fetch_array($rs_SelReg);
if($rows_Reg['is_active'] == 1){
$Names=$rows_Reg['name'];
$Emails=$rows_Reg['email'];
$Mobiles=$rows_Reg['mobile'];
$Password=$rows_Reg['password'];
$Password_Decode = encrypt_decrypt('decrypt', $Password);


$to = $Emails;
$subject = "IMPA Coimbatore Approval Confirmed ";
$messages='<html><body><table width="80%" bgcolor="#FFFFFF" style="border:1px solid #BCC2CF;">
<tr>
<td width="100%" align="center"><table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
<tr>
<td align="left" height="30" style="color:#000;">Dear '.$Names.',</td>
</tr>
<tr>
<td height="30" style="color: #000;">Your application has been approved by IMPA Management team.<strong></strong></td>
</tr>
<tr>
<td height="30" style="color: #000;">Portal Links: <a href="https://impacbe.com/directory/user-login.php">https://impacbe.com/directory/user-login.php</a></td>
</tr>
<tr>
<td height="30" style="color: #000;">Use your registered username and password to login.</td>
</tr>
<tr>
<td height="30" style="color: #000;">Username : '.$Mobiles.'</td>
</tr>
<tr>
<td height="30" style="color: #000;">Password : '.$Password_Decode.'</td>
</tr>
<tr>
<td align="left" height="40" style="color: #000;">Thanks and regards,<br></td>
</tr>
<tr>
<td align="left"><a><strong>IMPA Coimbatore</strong></a></td>
</tr>
<tr>
<tr>
<td align="left"><a><strong>Management Team.</strong></a></td>
</tr>
<tr>
<td height="30">&nbsp;</td>
</tr>
</table></td>
</tr>
</table></body></html>';

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'Sender: <approval@impacbe.com>' . "\r\n";
$headers .= 'From: IMPA <approval@impacbe.com>' . "\r\n";
$headers .= 'Reply-To: IMPA <support@impacbe.com>' . "\r\n";
$res=mail($to, $subject, $messages, $headers, '-fapproval@impacbe.com');

}}

$msg = 'Member Approved Successfully';
//header('Location:list-users.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

?>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Renewal</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Renewal</li>
</ol>
</nav>
</div>
</div>
<h6 class="mb-0 text-uppercase">List Renewal</h6>
<hr/>
<?  $sel_values=mysqli_query($conn,"select * from registration where 1=1 $Memqry and ((date(expire_date) BETWEEN '$currentdate' and '$Expire_date_before') or date(expire_date) <= '$currentdate')");



if(mysqli_num_rows($sel_values)>>0){ 

?>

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
<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="ds-none">SNO</th>
<th>Expiry Date</th> 

<th>Name</th>
<th>Type</th>
<th>Mobile</th>



<!-- <th>Business Category<br>& Speciality</th> -->
<th>Status</th>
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
$user_id=$rows_values['id'];
$company_name=$rows_values['company_name'];
$name=$rows_values['name'];
$lname=$rows_values['lname'];
$category_name=$rows_values['category_name'];
$community=$rows_values['community'];
$caste=$rows_values['caste'];


$speciality=$rows_values['speciality'];
$title=$rows_values['title'];
$email=$rows_values['email'];
$mobile=$rows_values['mobile'];
$membership_type=$rows_values['membership_type'];
$street2=$rows_values['street2'];
$city=$rows_values['city'];
$state=$rows_values['state'];
$landmark=$rows_values['landmark'];
$pincode=$rows_values['pincode'];
$is_active=$rows_values['is_active'];
$created_datetime=$rows_values['created_datetime'];
$expire_date=$rows_values['expire_date'];
if($is_active == 1){
$Status='<a href="#" class="" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit('.$user_id.');getrenewaltype()"><span class="btn btn-success padx-5 radius-30">Approved</span></a>';
}else{
$Status='<a href="#" class="" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit('.$user_id.');getrenewaltype()"><span class="btn btn-danger padx-5 radius-30">Pending</span></a>'; 
}

if($membership_type == 'General IMPA Member Rs: 250'){
$Type='MEM';
}else if($membership_type == 'Business Entrepreneurs Rs: 5000'){
$Type='BEM';
}else{
$Type='B2B';
}
?>
<tr>
<td class="ds-none"><?=$SNo; ?></td>
<td><?=date('d-m-Y', strtotime($expire_date))?></td>  
<td><?=$title.' '.$name; ?></td>
<td><b><?=$Type; ?></b></td>
<td><?=$mobile; ?></td>



<!-- <td><b>Category : </b><?=$category_name; ?><? if($speciality !=''){ ?><br><b>Speciality : </b><?=$speciality; } ?></td> -->



<td><?=$Status;?></td>

<td><div class="d-flex order-actions">
<a href="view-users.php?id=<?=$user_id ?>"   class="btn btn-add btn-sm" ><i class="lni lni-eye"></i></a>
<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-users.php?act=delete&id=<?=$user_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div></td> 

</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>
<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-xl">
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