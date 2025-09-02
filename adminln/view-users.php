<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$is_active=$_GET['is_active'];
$sel_orders=mysqli_query($conn,"select * from registration where id = '$ID'"); 
if(mysqli_num_rows($sel_orders)>>0){ 
$rows_R=mysqli_fetch_array($sel_orders);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$user_ID=$rows_R['id'];
}

if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update registration set is_active = '$status' where id = '$id' ");

}
if(mysqli_num_rows($sel_orders)>0)
{
if($rows_R['is_active'] == 1){
$Names=$rows_R['name'];
$Emails=$rows_R['email'];
$Mobiles=$rows_R['mobile'];
$Password=$rows_R['password'];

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
<script>drwStatus('<?=$rows_R['id']?>', '<?=$rows_R['is_active']?>')</script>
<?
exit();
}

//ajax status activation ends
?>


<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
if(st==0){
  status_txt="disapprove";
}else{
  status_txt="approve";
}
if(confirm('Are you sure want to '+status_txt+' this?')) {
$.ajax({
url:'view-users.php',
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

document.getElementById("spSt").innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Approved</span>';

}  
else{
document.getElementById("spSt").innerHTML = '<a href="#" class="" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onclick="chStatus(\''+id+'\',\'1\')"><span class="btn btn-danger padx-5 radius-30">Pending</span></a>';

}
}



</script>

				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Users</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">View Users</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="col">
									
										<a href="list-users.php" class="btn btn-primary">List Users</a>
									</div>
					</div>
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
				<h6 class="mb-0 text-uppercase">View Users</h6>
				<hr/>
         <div class="row row-cols-1 row-cols-lg-2">
            <!-- Free Tier -->
            <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 py-2">
                  <h5 class="card-title text-white text-uppercase text-center mb-0">Main Profile</h5>
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">

<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Status</label></div><div class="col-md-6"><label class="fw-bold"> <? if($is_active=="1"){echo "Active";}else{echo "Inctive";} ?></label></div></div></li>
<? if($register_date!='' && $register_date!='0000-00-00'){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Register Date </label></div><div class="col-md-6"><label> <?=date('d-m-Y', strtotime($register_date))?></label></div></div></li>
<?} if($expire_date!='' && $expire_date!='0000-00-00'){?>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Expiry Date </label></div><div class="col-md-6"><label> <?=date('d-m-Y', strtotime($expire_date))?></label></div></div></li>
<?}?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Name </label></div><div class="col-md-6"><label> <?=ucwords(strtolower($name.' '.$lname)); ?></label></div></div></li>

                    <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Mobile No</label></div><div class="col-md-6"><label> <?=$mobile; ?></label></div></div></li>
                    <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Email </label></div><div class="col-md-6"><label> <?=$email; ?></label></div></div></li>
<? if($company_name!=''){?>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Company Name </label></div><div class="col-md-6"><label>  <?=$company_name; ?></label></div></div></li>

<?} if($category_name!=''){?>
                            <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Category </label></div><div class="col-md-6"><label> <?=str_replace(",",", ",$category_name); ?></label></div></div></li>
<?} if($designation!=''){?>
                            <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Designation </label></div><div class="col-md-6"><label> <?=$designation; ?></label></div></div></li>
 <?} if($profile_percentage!=''){?>
                            <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Profile Updated </label></div><div class="col-md-6"><label> <?=$profile_percentage.'%'; ?></label></div></div></li>
 <?} if($address!=''){?>                 
                    
                         <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Address </label></div><div class="col-md-6"><label><?=$address?></label></div></div></li>
 <?} if($profile_picture!=''){?> 
                             <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Profile Picture</label></div><div class="col-md-6"><label> <img src="uploads/profile-images/<?=$profile_picture; ?>" width="100px; "></label></div></div></li>
                          
               <?}?> 
<li class="list-group-item"><div class="row g-3">
   <div class="col-md-6"><label class="list-title">Status</label></div>
                           <div class="col-md-6"><div id="spSt"></div>
<script>drwStatus('<?=$ID?>', '<?=$is_active?>');</script>
<a href="Javascript: Void(0)"></a></div></li> 
                  </ul>
                </div>
              </div>
            </div>
               
<?  if($fb!='' || $insta!='' || $youtube!='' || $linkedin!='' || $twitter!='' || $company_logo!='' || $about_business!='' || $business_keywords!='' || $website!='' ||  $gst!='' || $street1!=''){?>
               <div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 py-2">
                  <h5 class="card-title text-white text-uppercase text-center mb-0">Company Details</h5>
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">

<? if($company_logo!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Company Logo </label></div><div class="col-md-6"><img src="uploads/company-images/<?=$company_logo; ?>" width="80px"></div></div></li>
<?}  if($about_business!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">About Business </label></div><div class="col-md-6"><label> <?=$about_business; ?></label></div></div></li>
<?} if($business_keywords!=''){?>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Business Keywords</label></div><div class="col-md-6"><label> <?=$business_keywords; ?></label></div></div></li>
<?} if($website!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Website </label></div><div class="col-md-6"><a href="https://<?=$website; ?>" class="text-dark" target="_blank"> <?=$website; ?></a></div></div></li>
<?} if($gst!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">GST </label></div><div class="col-md-6"><label> <?=$gst; ?></label></div></div></li>
<?}  if($google_location!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Map </label></div><div class="col-md-6"><a href="<?=$google_location; ?>" class="text-dark text-decoration-underline"> <?=$google_location; ?></a></div></div></li>
<?} if($street1!=''){?>
                    <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Company Address</label></div><div class="col-md-6"><label> <?=$street1.', '.$street2.',<br> '.$city.', '.$state; ?> - <?=$pincode?></label></div></div></li>
<? } if($fb!='' || $insta!='' || $youtube!='' || $linkedin!='' || $twitter!=''){?>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Social Connects </label></div><div class="col-md-6"> 
                            <?if($fb!=''){?>
<span class="mr-4 text-dark mr-5 pe-0 span-typ br-0"><a href="<?=$fb; ?>" target="_blank"><i class="bx bxl-facebook social-icon bg-fb fb-pad" aria-hidden="true"></i></a> </span> 
<?} if($insta!=''){?>
<span class="mr-4 text-dark mr-5 pe-0  span-typ br-0"><a href="<?=$insta; ?>" target="_blank"><i class="bx bxl-instagram social-icon bg-insta fb-pad" aria-hidden="true"></i></a> </span>
<?} if($youtube!=''){?>
<span class="mr-4 text-dark mr-5 pe-0 span-typ br-0"><a href="<?=$youtube; ?>" target="_blank"><i class="bx bxl-youtube social-icon bg-youtube you-pad" aria-hidden="true"></i></a> </span>
<?} if($linkedin!=''){?>
<span class="mr-4 text-dark mr-5 pe-0 span-typ br-0"><a href="<?=$linkedin; ?>" target="_blank"><i class="bx bxl-linkedin social-icon bg-linkedinn fb-pad" aria-hidden="true"></i></a> </span>
<?} if($twitter!=''){?>
<span class="mr-4 text-dark mr-5 pe-0 span-typ br-0">
  <a href="<?=$twitter; ?>" target="_blank">
<svg x="0px" y="0px" width="25" height="20" viewBox="-12 0 80 50" fill="#fff" class="bg-dark">
<path d="M 5.9199219 6 L 20.582031 27.375 L 6.2304688 44 L 9.4101562 44 L 21.986328 29.421875 L 31.986328 44 L 44 44 L 28.681641 21.669922 L 42.199219 6 L 39.029297 6 L 27.275391 19.617188 L 17.933594 6 L 5.9199219 6 z M 9.7167969 8 L 16.880859 8 L 40.203125 42 L 33.039062 42 L 9.7167969 8 z"></path>
</svg>
</a>
</span><?}?>

                           </div></div></li>

<?} if($image1!='' || $image2!='' || $image3!='' || $image4!='' || $image5!=''){ ?> 

<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Business Images</label></div><div class="col-md-6">
                            <div class="d-flex flex-wrap gap-3 business-images">
                            <?if($image1!=''){?>
<a href="uploads/business-images/<?=$image1; ?>" target="_blank"><img src="uploads/business-images/<?=$image1; ?>" width="80px"></a><?}if($image2!=''){?>
<a href="uploads/business-images/<?=$image2; ?>" target="_blank"><img src="uploads/business-images/<?=$image2; ?>" width="80px"></a><?}if($image3!=''){?>
<a href="uploads/business-images/<?=$image3; ?>" target="_blank"><img src="uploads/business-images/<?=$image3; ?>" width="80px"></a><?}if($image4!=''){?>
<a href="uploads/business-images/<?=$image4; ?>" target="_blank"><img src="uploads/business-images/<?=$image4; ?>" width="80px"></a><?}if($image5!=''){?>
<a href="uploads/business-images/<?=$image5; ?>" target="_blank"><img src="uploads/business-images/<?=$image5; ?>" width="80px"></a><?}?>
</div>
                            </div></div></li><?}?>
                  </ul>
                </div>
              </div>
            </div>
<?} if($dob!='' || $residential_address!='' || $gender!='' || $father_name!='' || $blood_group!='' || $education_qualification!='' || $wedding_date!='' || $spouse!='' || $childern1!='' ||  $childern2!='' || $childern3!=''){ ?>


<div class="col mt-4">
              <div class="card mb-5 mb-lg-0">
                <div class="card-header bg-0d6f00 py-2">
                  <h5 class="card-title text-white text-uppercase text-center mb-0">Personal Details</h5>
                </div>
                <div class="card-body">
                  <ul class="list-group list-group-flush">


<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Residential Address </label></div><div class="col-md-6"><label><? if($residential_address!=''){ echo $residential_address; }else{echo "-";}?></label></div></div></li>
<? if($dob!='' && $dob!='0000-00-00'){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">DOB </label></div><div class="col-md-6">
                          <label> <?=date('d-m-Y', strtotime($dob));?></label>
                           </div></div></li>
<?}  if($gender!=''){?>
                           <li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Gender</label></div><div class="col-md-6"><label> <?=$gender; ?></label></div></div></li>
<?} if($father_name!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Father Name </label></div><div class="col-md-6"><label> <?=$father_name; ?></label></div></div></li>
<?} if($blood_group!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Blood Group </label></div><div class="col-md-6"><label> <?=$blood_group; ?></label></div></div></li>
<?} if($education_qualification!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Education Qualification </label></div><div class="col-md-6"><label> <?=$education_qualification; ?></label></div></div></li>
<?} if($wedding_date!='' && $wedding_date!='0000-00-00'){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Wedding Date </label></div><div class="col-md-6"><label> <?=date('d-m-Y', strtotime($wedding_date));?></label></div></div></li>
<?} if($spouse!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Spouse </label></div><div class="col-md-6"><label> <?=$spouse; ?></label></div></div></li>
<?}  if($childern1!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Childern 1 </label></div><div class="col-md-6"><label> <?=$childern1; ?></label></div></div></li>
<?}  if($childern2!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Childern 2 </label></div><div class="col-md-6"><label> <?=$childern2; ?></label></div></div></li>
<?}  if($childern3!=''){?>
<li class="list-group-item"><div class="row g-3">
                           <div class="col-md-6"><label class="list-title">Childern 3 </label></div><div class="col-md-6"><label> <?=$childern3; ?></label></div></div></li>
<?}?> 
                  </ul>
                </div>
              </div>
            </div>
<?} ?>
          </div>
       
</script>
<?php

}

include 'template.php';

?>