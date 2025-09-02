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
if($is_active !='')
{
if($is_active == 1){
$expiry_dateqry = "and (date(expire_date) NOT BETWEEN '$currentdate' and '$Expire_date_before')";
}else{
$expiry_dateqry = "and expire_date is null";	
}
$subqry = " and is_active = '".$is_active."'";
}


if($Submit=='Approved')
{


$currentYear = date('Y', strtotime($register_date));
$thresholdDate = strtotime($currentYear.'-03-31');

if (strtotime($register_date) <= $thresholdDate) {
    $expiryYear = $currentYear;
} else {
    $expiryYear = $currentYear + 1;
}

$ExpireDate = $expiryYear.'-03-31';

$update_menu=mysqli_query($conn,"update registration set register_date = '$register_date',  expire_date = '$ExpireDate', is_active='1' where id='$MenuId' ");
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
$subject = "Business Championz Community Membership Approval Confirmed ";
$messages='<html><body><table width="80%" bgcolor="#FFFFFF" style="border:1px solid #BCC2CF;">
<tr>
<td width="100%" align="center"><table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
<tr>
<td align="left" height="30" style="color:#000;">Dear '.$Names.',</td>
</tr>
<tr>
<td height="30" style="color: #000;">Your application has been approved by Business Championz Community Management team.<strong></strong></td>
</tr>
<tr>
<td height="30" style="color: #000;">Portal Links: <a href="https://bcc365.in/">https://bcc365.in/</a></td>
</tr>
<tr>
<td height="30" style="color: #000;">Use your registered Mobile Number and password to login.</td>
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
<td align="left"><a><strong>Business Championz Community</strong></a></td>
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
$headers .= 'Sender: <approval@bcc365.in>' . "\r\n";
$headers .= 'From: Business Championz Community <approval@bcc365.in>' . "\r\n";
$headers .= 'Reply-To: Business Championz Community <support@bcc365.in>' . "\r\n";
$res=mail($to, $subject, $messages, $headers, '-fapproval@bcc365.in');
}}

$msg = 'Member Approved Successfully';
header('Location:list-users.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

if($act=='delete' && $id>0) 
{

$select_user_image=mysqli_query($conn,"select * from  registration where id='$ID' "); 
$img_rows=mysqli_fetch_array($select_user_image);
if($img_rows['profile_picture'] !='')
{
unlink('uploads/profile-images/'.$img_rows['profile_picture']);
}
if($img_rows['company_logo'] !='')
{
unlink('uploads/company-images/'.$img_rows['company_logo']);
}
if($img_rows['image1'] !='')
{
unlink('uploads/business-images/'.$img_rows['image1']);
}
if($img_rows['image2'] !='')
{
unlink('uploads/business-images/'.$img_rows['image2']);
}
if($img_rows['image3'] !='')
{
unlink('uploads/business-images/'.$img_rows['image3']);
}
if($img_rows['image4'] !='')
{
unlink('uploads/business-images/'.$img_rows['image4']);
}
if($img_rows['image5'] !='')
{
unlink('uploads/business-images/'.$img_rows['image5']);
}

$users_DeleteValues = mysqli_query($conn,"delete from registration where id = '$ID' ");
if($users_DeleteValues)
{
$alert_msg = 'Users Details Deleted Successfully';
header('Location:list-users.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:list-users.php?alert_msg='.$alert_msg);
}
}


if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update registration set is_active = '$status' where id = '$id' ");

}

?>
<?
$rs_SelReg = mysqli_query($conn,"select * from registration where id = '$id'");
if(mysqli_num_rows($rs_SelReg)>0)
{
$rows_Reg = mysqli_fetch_array($rs_SelReg);
if($rows_Reg['is_active'] == 1){
$Names=$rows_Reg['name'];
$Emails=$rows_Reg['email'];
$Mobiles=$rows_Reg['mobile'];
$Password=$rows_Reg['password'];

$to = $Emails;
$subject = "Business Championz Community Approval Confirmed ";
$messages='<html><body><table width="80%" bgcolor="#FFFFFF" style="border:1px solid #BCC2CF;">
<tr>
<td width="100%" align="center"><table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
<tr>
<td align="left" height="30" style="color:#000;">Dear '.$Names.',</td>
</tr>
<tr>
<td height="30" style="color: #000;">Your application has been approved by Business Championz Community Management team.<strong><span style="font-size:16px;color:green"> Approved.</span></strong></td>
</tr>
<tr>
<td height="30" style="color: #000;">Portal Links: <a href="https://bcc365.in/"></a></td>
</tr>
<tr>
<td height="30" style="color: #000;">Use your registered username and password to login.</td>
</tr>
<tr>
<td height="30" style="color: #000;">Username : '.$Mobiles.'</td>
</tr>
<tr>
<td height="30" style="color: #000;">Password : '.$Password.'</td>
</tr>
<tr>
<td align="left" height="40" style="color: #000;">Thanks and regards,<br></td>
</tr>
<tr>
<td align="left"><a><strong>Business Championz Community</strong></a></td>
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
$headers .= 'Sender: <noreply@bcc365.in>' . "\r\n";
$headers .= 'From: Business Championz Community <noreply@bcc365.in>' . "\r\n";
$headers .= 'Reply-To: Business Championz Community <support@bcc365.in>' . "\r\n";
$res=mail($to, $subject, $messages, $headers, '-fnoreply@bcc365.in');


}}

?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['is_active']?>')</script>
<?
exit();
}

//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){

if(confirm('Are you sure want to disapprove this?')) {
$.ajax({
url:'list-users.php',
data:'act=ust&id='+id+"&status="+st,      
type:'POST',
success:function(data){
//alert(data)  

drwStatus(id, st);

}        
});
}
}//alert(act);


</script>
<script>
function drwStatus(id, St){

if(St=='1'){

document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Approved</span>';

}  
else{
document.getElementById("spSt"+id).innerHTML = '<a href="#" class="" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit('+id+');getrenewaltype()"><span class="btn btn-danger padx-5 radius-30">Pending</span></a>';

}
}



</script>
<!--breadcrumb-->

<body onload="getrenewaltype();">

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Users</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Users</li>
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
<h6 class="mb-0 text-uppercase">List Users</h6>
<hr/>
<?  $sel_values=mysqli_query($conn,"select * from registration where 1=1 $subqry  order by id desc"); 

if(mysqli_num_rows($sel_values)>>0){ 

?>


<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="ds-none">SNO</th>
<th>User Details</th>
<th>Company Details</th>
<th>Expiry Date</th>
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
$expire_date=$rows_values['expire_date'];
$community=$rows_values['community'];
$caste=$rows_values['caste'];
$password=$rows_values['password'];

$speciality=$rows_values['speciality'];
$title=$rows_values['title'];
$email=$rows_values['email'];
$mobile=$rows_values['mobile'];
$member_type=$rows_values['member_type'];

$membership_type=$rows_values['membership_type'];
$street2=$rows_values['street2'];
$designation=$rows_values['designation'];
$state=$rows_values['state'];
$landmark=$rows_values['landmark'];
$pincode=$rows_values['pincode'];
$is_active=$rows_values['is_active'];
$created_datetime=$rows_values['created_datetime'];
$expire_date=$rows_values['expire_date'];
$encrypted_password = encrypt_decrypt('decrypt', $password );
$register_date=$rows_values['register_date'];

if($is_active == 1){
$Status='<span class="btn btn-success padx-5 radius-30">Approved</span>';
}else{
$Status='<span class="btn btn-danger padx-5 radius-30">Pending</span>'; 
}

if($membership_type == 'General Business Championz Community Member Rs: 250'){
$Type='';
}else if($membership_type == 'Business Entrepreneurs Rs: 5000'){
$Type='';
}else{
$Type='';
}
if($expire_date !=''){
$Expire=date('d-m-Y', strtotime($expire_date));
}else{
$Expire='-';	
}


$formattedNameS = ucwords(strtolower($name.' '.$lname));
$formattedcompany_name = ucwords(strtolower($company_name));
?>
<tr>
<td class="ds-none"><?=$SNo; ?></td>
	<td><?=$formattedNameS; ?><br><?=$mobile; ?><br><?=$email; ?></td>
	<td><?=$company_name; ?><br><?=$designation; ?></td>
<!-- <td><?=date('d-m-Y', strtotime($created_datetime))?></td>  --> 
<td><?=$Expire; ?></td>
<td><div id="spSt<?=$user_id?>"></div>
<script>drwStatus('<?=$user_id?>', '<?=$is_active?>')</script>
<a href="Javascript: Void(0)"></a></td>


<td><div class="d-flex order-actions gap-2">
	
<a href="view-users.php?id=<?=$user_id;?>" class="mr-2"> <i class="lni lni-eye"></i></a>


<a href="#" class="mr-2" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$user_id; ?>);getrenewaltype()"> <i class="bx bxs-pencil"></i></a>  <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-users.php?act=delete&id=<?=$user_id ?> ' }"> <i class="bx bxs-trash"></i></a>


</div>


</td>

<!-- <td><div class="d-flex order-actions">
<a href="edit-user.php?id=<?=$user_id ?>"   class="btn btn-add btn-sm" ><i class="lni lni-pencil"></i></a>
 <a href="view-users.php?id=<?=$user_id ?>"   class="btn btn-add btn-sm" ><i class="lni lni-eye"></i></a>
 <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-users.php?act=delete&id=<?=$user_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div></td>  -->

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

// function getrenewaltype(type){

// var bb = $('#register_date').val();
// var date = new Date(bb);
// var y = getFullYear()+ 1;
// var expiryDate =  '31-03'+'-'+ y;
// alert(expiryDate);
// $('#end_date').html('<b>'+expiryDate+'</b>');

// }

function getrenewaltype(type) {
    var bb = $('#register_date').val(); 
    var date = new Date(bb); 
    var currentYear = date.getFullYear(); 
    var thresholdDate = new Date(currentYear + "-03-31"); 
    var expiryYear; 
    if (date <= thresholdDate) {
        expiryYear = currentYear;
    } else {
        expiryYear = currentYear + 1;
    }
    var expiryDate = "31-03-" + expiryYear;
    $('#end_date').html('<b>' + expiryDate + '</b>');
}

</script>


<?php

}

include 'template.php';

?>