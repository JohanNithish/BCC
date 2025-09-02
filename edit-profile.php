<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Mobile =$_SESSION['mobile'];
if($Mobile==''){header("Location:user-login.php");}
if(isset($_POST['Create']))
{

$name = addslashes($name);
$lname = addslashes($lname);
$company_name = addslashes($company_name);
$category_name = addslashes($category_name);
$speciality = addslashes($speciality);
$about_business = addslashes($about_business);
$business_keywords = addslashes($business_keywords);
$street1 = addslashes($street1);
$street2 = addslashes($street2);
$city = addslashes($city);
$state = addslashes($state);
$google_location = addslashes($google_location);
$website = addslashes($website);
$fb = addslashes($fb);
$insta = addslashes($insta);
$youtube = addslashes($youtube);
$linkedin = addslashes($linkedin);
$twitter = addslashes($twitter);
$dob = addslashes($dob);
$residential_address = addslashes($residential_address);
$spouse = addslashes($spouse);
$childern1 = addslashes($childern1);
$childern2 = addslashes($childern2);
$childern3 = addslashes($childern3);
$father_name = addslashes($father_name);
$gender = addslashes($gender);
$blood_group = addslashes($blood_group);
$community = addslashes($community);
$education_qualification = addslashes($education_qualification);

$Password_encode = encrypt_decrypt('encrypt', $lpassword);
$select_register=mysqli_query($conn,"select * from  registration where mobile='$mobile' "); 
if($profile_images !=''){
$subQry .= ", profile_picture = '".$profile_images."'";
}


$filename2 = $_FILES['company_logo']['name'];
$filesize2 = $_FILES['company_logo']['size'];
$ext2 = strtolower(substr(strrchr($filename2, "."), 1));
$image_size2 = ($filesize2 / 1024);
if($filename2 != '')
{
if($ext2 == 'jpg' or $ext2 == 'jpeg' or $ext2 == 'gif' or $ext2 == 'png')
{
$path2 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename2);
$image_path2 = "adminln/uploads/company-images/".$path2;
copy($_FILES['company_logo']['tmp_name'],$image_path2);
chmod($image_path2,0777);
$subQry .= ", company_logo = '".$path2."'";
}
}
$filename3 = $_FILES['image1']['name'];
$filesize3 = $_FILES['image1']['size'];
$ext3 = strtolower(substr(strrchr($filename3, "."), 1));
$image_size3 = ($filesize3 / 1024);
if($filename3 != '')
{
if($ext3 == 'jpg' or $ext3 == 'jpeg' or $ext3 == 'gif' or $ext3 == 'png')
{
$path3 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename3);
$image_path3 = "adminln/uploads/business-images/".$path3;
copy($_FILES['image1']['tmp_name'],$image_path3);
chmod($image_path3,0777);
$subQry .= ", image1 = '".$path3."'";
}
}
$filename4 = $_FILES['image2']['name'];
$filesize4 = $_FILES['image2']['size'];
$ext4 = strtolower(substr(strrchr($filename4, "."), 1));
$image_size4 = ($filesize4 / 1024);
if($filename4 != '')
{
if($ext4 == 'jpg' or $ext4 == 'jpeg' or $ext4 == 'gif' or $ext4 == 'png')
{
$path4 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename4);
$image_path4 = "adminln/uploads/business-images/".$path4;
copy($_FILES['image2']['tmp_name'],$image_path4);
chmod($image_path4,0777);
$subQry .= ", image2 = '".$path4."'";
}
}
$filename5 = $_FILES['image3']['name'];
$filesize5 = $_FILES['image3']['size'];
$ext5 = strtolower(substr(strrchr($filename5, "."), 1));
$image_size5 = ($filesize5 / 1024);
if($filename5 != '')
{
if($ext5 == 'jpg' or $ext5 == 'jpeg' or $ext5 == 'gif' or $ext5 == 'png')
{
$path5 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename5);
$image_path5 = "adminln/uploads/business-images/".$path5;
copy($_FILES['image3']['tmp_name'],$image_path5);
chmod($image_path5,0777);
$subQry .= ", image3 = '".$path5."'";
}
}
$filename6 = $_FILES['image4']['name'];
$filesize6 = $_FILES['image4']['size'];
$ext6 = strtolower(substr(strrchr($filename6, "."), 1));
$image_size6 = ($filesize6 / 1024);
if($filename6 != '')
{
if($ext6 == 'jpg' or $ext6 == 'jpeg' or $ext6 == 'gif' or $ext6 == 'png')
{
$path6 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename6);
$image_path6 = "adminln/uploads/business-images/".$path6;
copy($_FILES['image4']['tmp_name'],$image_path6);
chmod($image_path6,0777);
$subQry .= ", image4 = '".$path6."'";
}
}

$filename7 = $_FILES['image5']['name'];
$filesize7 = $_FILES['image5']['size'];
$ext7 = strtolower(substr(strrchr($filename7, "."), 1));
$image_size7 = ($filesize7 / 1024);
if($filename7 != '')
{
if($ext7 == 'jpg' or $ext7 == 'jpeg' or $ext7 == 'gif' or $ext7 == 'png')
{
$path7 = date('YmdHis').rand(1,99999).'_'.str_replace(" ","_",$filename7);
$image_path7 = "adminln/uploads/business-images/".$path7;
copy($_FILES['image5']['tmp_name'],$image_path7);
chmod($image_path7,0777);
$subQry .= ", image5 = '".$path7."'";
}
}


$select_listing_image=mysqli_query($conn,"select * from  registration where mobile='$Mobile' "); 

$img_rows_listing=mysqli_fetch_array($select_listing_image);

if($upload_image && $img_rows_listing['profile_picture']!=''){
unlink('adminln/uploads/profile-images/'.$img_rows_listing['profile_picture']);
}

if($path2 !='')
   { 
      if($img_rows_listing['company_logo'] !='')
      {
         unlink('adminln/uploads/company-images/'.$img_rows_listing['company_logo']);
       
      }
    }elseif($img_rows_listing['company_logo']!=''){
$path2="Has Value";
    }


if($path3 !='')
   { 
      if($img_rows_listing['image1'] !='')
      {
         unlink('adminln/uploads/business-images/'.$img_rows_listing['image1']);
       
      }
    }elseif($img_rows_listing['image1']!=''){
$path3="Has Value";
    }

 if($path4 !='')
   { 
      if($img_rows_listing['image2'] !='')
      {
         unlink('adminln/uploads/business-images/'.$img_rows_listing['image2']);
       
      }
    }elseif($img_rows_listing['image2']!=''){
$path4="Has Value";
    }

    if($path5 !='')
   { 
      if($img_rows_listing['image3'] !='')
      {
         unlink('adminln/uploads/business-images/'.$img_rows_listing['image3']);
       
      }
    }elseif($img_rows_listing['image3']!=''){
$path5="Has Value";
    }

    if($path6 !='')
   { 
      if($img_rows_listing['image4'] !='')
      {
         unlink('adminln/uploads/business-images/'.$img_rows_listing['image4']);
       
      }
    }elseif($img_rows_listing['image4']!=''){
$path6="Has Value";
    }

    if($path7 !='')
   { 
      if($img_rows_listing['image5'] !='')
      {
         unlink('adminln/uploads/business-images/'.$img_rows_listing['image5']);
       
      }
    }elseif($img_rows_listing['image5']!=''){
$path7="Has Value";
    }

if ($path3!='' || $path4!='' || $path5!='' || $path6!='' || $path7!='') {
    $Image_Path="Has Value";
}else{
  $Image_Path="";
}
$values = [$fb, $insta, $youtube, $linkedin, $twitter];
$filled_count = count(array_filter($values)); 
if($filled_count >= 2){
$social_media="Has Value";
}else{
$social_media="";
}
$fields = [$mobile, $email, $name, $lname, $company_name, $designation, $category_name, $speciality, $about_business, $business_keywords, $street1, $street2, $city, $state, $pincode, $gst, $google_location, $website, $social_media, $dob, $residential_address, $father_name, $gender, $blood_group, $education_qualification, $profile_images, $path2, $Image_Path];
$totalFields = count($fields);
$filledFields = count(array_filter($fields));
$completionPercentage = ($filledFields / $totalFields) * 100;
$profile_percentage=round($completionPercentage, 0);


$signup_values=mysqli_query($conn,"update registration set mobile='$mobile', email='$email', name='$name', lname='$lname', company_name='$company_name', designation='$designation', category_name='$category_name', speciality='$speciality',about_business='$about_business', business_keywords ='$business_keywords', street1='$street1', street2='$street2', city='$city', state='$state', pincode='$pincode', gst='$gst', google_location='$google_location', website='$website', fb='$fb', insta='$insta', youtube='$youtube', linkedin='$linkedin',twitter='$twitter',dob='$dob',residential_address='$residential_address',father_name='$father_name',gender='$gender',blood_group='$blood_group', education_qualification='$education_qualification', spouse='$spouse', wedding_date='$wedding_date', childern1='$childern1',childern2='$childern2',childern3='$childern3',profile_percentage='$profile_percentage', modify_datetime = '$currentTime' $subQry where mobile='$Mobile'" );


if($signup_values)
{
$signup_msg = 'Profile Updated successfully.';
header('Location:edit-profile.php?signup_msg='.$signup_msg.'&mobile='.$Mobile);
}
else
{
$msg = 'Could not able to register your details, try once again!!!';
}

}

if($Mobile !='0') {
$select_user=mysqli_query($conn,"select * from  registration where mobile='$Mobile' "); 
$rows_R=mysqli_fetch_array($select_user);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$MemberId=$rows_R['id'];
if($profile_percentage<=69){
$progress_clr="progress-red";
}elseif($profile_percentage<=89){
$progress_clr="progress-yellow";
}else{
$progress_clr="progress-green";
}
}

?>

<html lang="en">

<head>

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="">
<meta name="keywords" content="">
<link rel="shortcut icon" type="image/x-icon" href="assets/img/fav-icon.png">
<link href="assets/css/styles.css" rel="stylesheet">
<link href="assets/css/plugins/font-awesome.css" rel="stylesheet">
<link href="assets/css/register.css" rel="stylesheet">
<title>Edit Profile</title>
<script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>
<link rel="stylesheet" href="crop/croppie.css"/>
</head>  

 
<body class="bg-login" style="    background: #eee;">
<div class="preloader d-none" id="preloader"></div>
<!--wrapper-->
<div class="wrapper mb-5 pb-lg-3 pb-5">
<div class="section-authentication-signin d-flex align-items-center justify-content-center  my-lg-0">
<div class="container-fluid">
<div class="row row-cols-1 row-cols-lg-2 row-cols-xl-2">
<div class="col mx-auto">
<div class="mb-4 text-center index-card mb-10 mt-20 " style="background: unset;">
<a href="home.php"><h1 class="ft-25 ft600"><a href="home.php" class="color-00 regiter-title"><img src="assets/img/logo.png"  class="login-logo "></a></h1></a>
</div>
<div class="card" style="box-shadow:unset;">
<div class="card-body pad-0">
<div class="border p-lg-4 p-2 rounded">
<div class="mb-10">

  

  <div class="row">
      <div class="col-12 text-end">
<a href="home.php" class="btn btn-danger px-3 py-1 rounded-1">Back</a></div>

  <div class="col-12">
<h3 class="ft-20 ft600 text-center mb-3">Main Profile</h3></div>
</div>

<div class="form-body">

<form action="#" class="row g-3" method="post" onsubmit="return validateForm(this)" enctype="multipart/form-data">
  <? if($signup_msg !=''){ ?> <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<div class="text-white" style="font-size: 12px;"><?=$signup_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 10px;"></button>
</div> <? } ?>
<? if($msg !=''){ ?>  <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($login_msg_error1 !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<div class="text-white" style="font-size: 12px;"><?=$login_msg_error1; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 10px;"></button>
</div> <? } ?>
<div class="col-12">
<label class="color-000">Profile Updated</label>
<div class="wid-100 mb-2 pad-clarity" id="progress">
<div class="progress">

<div class="progress-done <?=$progress_clr; ?>" id="bar" data-done="<?=$profile_percentage; ?>" ><?=$profile_percentage; ?>%</div>
</div></div>
</div>
<div class="col-lg-6">
<input type="text" name="mobile" class="form-control" id="mobile" placeholder="Mobile Number * " value="<?=$mobile; ?>" minlength="10" maxlength="10" required="" readonly>
</div>
<div class="col-lg-6">
<input type="email" name="email" value="<?=$email; ?>" class="form-control" id="email" placeholder="E-mail * " readonly required>
</div>
<div class="col-lg-6">
<input type="text" name="name" value="<?=$name; ?>" class="form-control" id="name" placeholder="First name *" required>
</div>
<div class="col-lg-6">
<input type="text" name="lname" value="<?=$lname; ?>" class="form-control" id="lname" placeholder="Last name">
</div>
<div class="col-lg-6">
<input type="text" name="company_name" value="<?=$company_name; ?>" class="form-control" id="company_name" placeholder="Company name *" required>
</div>
<div class="col-lg-6">
<input type="text" name="designation" value="<?=$designation; ?>" class="form-control" id="designation" placeholder="Designation *" required>
</div>

<div class="col-6">
<select class="form-control form-control--sm form-input-amaz cursor-point brdsel" name="category_name"  value="<?=$category_name; ?>" id="category_name" required="" >
<option value="">Select Category *</option>
<? 
$sql=mysqli_query($conn,"select * from category where status='1' ORDER BY category_name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $category_name) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>
</select>
</div>
<div class="col-6">
<input type="text" name="speciality" value="<?=$speciality; ?>" class="form-control" id="speciality" placeholder="Speciality" >
</div>

<div class="col-lg-6">
  <label class="color-000" style="margin-bottom: 5px;">Profile Picture *</label>
<input type="file" class="form-control" name="upload_image" id="upload_image" <? if($profile_picture ==''){ ?>required="" <? } ?>  />
<input type="hidden" name="profile_images" value="<?=$profile_picture; ?>" class="form-control" id="profile_images" placeholder="profile_images" >
</div>
<div class="col-lg-6"><div id="uploaded_image"><? if($profile_picture !=''){ echo '<img src="adminln/uploads/profile-images/'.$profile_picture.'" style="width:75px;margin-top:10px;">'; }; ?></div></div>
  
 <div class="col-12">
<h3 class="ft-20 text-center ft600">Business Info</h3></div>
<div class="col-12">
<textarea class="form-control form-input-amaz" name="about_business" placeholder="About Business *" rows="2" ><?=$about_business; ?></textarea>
</div>
<div class="col-12">
<textarea class="form-control form-input-amaz" name="business_keywords" placeholder="Business Keywords" rows="2"><?=$business_keywords; ?></textarea>
</div>
<div class="col-6">
  <label class="color-000" style="margin-bottom: 5px;">Company Logo</label>
<input type="file" name="company_logo" class="form-control" id="company_logo" placeholder="Company Logo" >
<? if($company_logo !=''){ echo '<img src="adminln/uploads/company-images/'.$company_logo.'" style="width:75px;margin-top:10px;">'; }; ?>
</div>
<div class="col-12">
  <label class="color-000" style="margin-bottom: 5px;">Business Address</label>
<input type="text" name="street1" value="<?=$street1; ?>" class="form-control" id="street1" placeholder="Street 1">
</div>
<div class="col-12">
<input type="text" name="street2" value="<?=$street2; ?>" class="form-control" id="street2" placeholder="Street 2">
</div>
<div class="col-6">
<select class="form-control form-control--sm form-input-amaz cursor-point brdsel" onchange="getCity(this.value);" name="state"  id="SelExample" >
<option value="">Select State</option>
<? 
$sql=mysqli_query($conn,"select * from state ORDER BY state asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['state']?>" <? if($row['state'] == $state) { ?>selected<? } ?> ><? echo stripslashes($row['state']);?></option>
<?
}
?>
</select>
</div>
<div class="col-6" id="show_city">
<? if($state=='Tamil Nadu'){?>
  <select class="form-control form-control--sm form-input-amaz cursor-point brdsel" name="city"  id="city_select" >
    <option value="" <? if($city == '') { ?>selected<? } ?>>Select City</option>
    <? $sql=mysqli_query($conn,"select * from city ORDER BY city asc"); while($row=mysqli_fetch_array($sql)){?>
      <option value="<?=$row['city']?>" <? if($row['city'] == $city) { ?>selected<? } ?> ><? echo stripslashes($row['city']);?></option>
      <?}?></select>
  <?}else{?>
<input type="text" name="city" value="<?=$city; ?>" class="form-control" id="city_txt" placeholder="City"><?}?>
</div>


<div class="col-6">
<input type="text" name="pincode" value="<?=$pincode; ?>" class="form-control" id="pincode" placeholder="Pincode">
</div>

<div class="col-6">
<input type="text" name="gst" value="<?=$gst; ?>" class="form-control" id="gst" placeholder="GST No">
</div>

<div class="col-6">
  <label class="color-000" style="margin-bottom: 5px;">Business Images</label>
<input type="file" name="image1" class="form-control" id="image1" placeholder="Image 1" >
<div id="output1">
<? if($image1 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$MemberId; ?>,1)"> <i class="fadeIn animated fa fa-trash-alt imagetrash"></i></a><br>
<img src="adminln/uploads/business-images/<?=$image1; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-6">
  <label class="color-000" style="margin-bottom: 5px;"><br></label>
<input type="file" name="image2" class="form-control" id="image2" placeholder="Image 2" >

<div id="output2">
<? if($image2 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$MemberId; ?>,2)"> <i class="fadeIn animated fa fa-trash-alt imagetrash"></i></a><br>
<img src="adminln/uploads/business-images/<?=$image2; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-6">
  
<input type="file" name="image3" class="form-control" id="image3" placeholder="Image 3" >
<div id="output3">
<? if($image3 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$MemberId; ?>,3)"> <i class="fadeIn animated fa fa-trash-alt imagetrash"></i></a><br>
<img src="adminln/uploads/business-images/<?=$image3; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-6">
  
<input type="file" name="image4" class="form-control" id="image4" placeholder="Image 4" >
<div id="output4">
<? if($image4 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$MemberId; ?>,4)"> <i class="fadeIn animated fa fa-trash-alt imagetrash"></i></a><br>
<img src="adminln/uploads/business-images/<?=$image4; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-6">
  
<input type="file" name="image5" class="form-control" id="image5" placeholder="Image 5" >
<div id="output5">
<? if($image5 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$MemberId; ?>,5)"> <i class="fadeIn animated fa fa-trash-alt imagetrash"></i></a><br>
<img src="adminln/uploads/business-images/<?=$image5; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-12">
<input type="text" name="google_location" value="<?=$google_location; ?>" class="form-control" id="google_location" placeholder="Google Location">
</div>
<div class="col-12">
<input type="text" name="website" value="<?=$website; ?>" class="form-control" id="website" placeholder="Website">
</div>
<div class="col-6">
  <label class="color-000" style="margin-bottom: 5px;">Social Links</label>
<input type="text" name="fb" value="<?=$fb; ?>" class="form-control" id="fb" placeholder="Facebook">
</div>
<div class="col-6">
  <label class="color-000" style="margin-bottom: 5px;"><br></label>
<input type="text" name="insta" value="<?=$insta; ?>" class="form-control" id="insta" placeholder="Instagram">
</div>
<div class="col-6">
  
<input type="text" name="youtube" value="<?=$youtube; ?>" class="form-control" id="youtube" placeholder="You tube">
</div>
<div class="col-6">
  
<input type="text" name="linkedin" value="<?=$linkedin; ?>" class="form-control" id="linkedin" placeholder="LinkedIn">
</div>
<div class="col-6">
  
<input type="text" name="twitter" value="<?=$twitter; ?>" class="form-control" id="twitter" placeholder="X">
</div>

<div class="col-12">
<h3 class="ft-20 text-center ft600">Personal Info</h3></div>


<div class="col-6">
  <label class="color-000" style="margin-bottom: 5px;">DOB</label>
<input type="date" name="dob" value="<?=$dob; ?>" class="form-control" id="dob" placeholder="DOB" >
</div>


<div class="col-12">
<textarea class="form-control form-input-amaz" name="residential_address" placeholder="Residential Address" rows="2"><?=$residential_address; ?></textarea>
</div>

<div class="col-12 col-sm-6">

<label for="name">Gender <span class="required"></span></label>
<div class="radio form-check form-check-inline" required>
<input id="radio-1" name="gender" value="Male" type="radio" <? if($gender == 'Male'){ echo "checked"; } ?>>
<label for="radio-1" class="radio-label clr-000">Male</label>
</div>
<div class="radio form-check form-check-inline">
<input id="radio-2" name="gender" value="Female" type="radio" <? if($gender == 'Female'){ echo "checked"; } ?>>
<label  for="radio-2" class="radio-label clr-000">Female</label>
</div>
</div>
<div class="col-6">
<input type="text" name="father_name" value="<?=$father_name; ?>" class="form-control" id="father_name" placeholder="Father Name" >
</div>
<div class="col-6">
<select class="form-control form-control--sm form-input-amaz cursor-point brdsel" name="blood_group" id="blood_group" >
<option value="">- Blood Group - </option>
<option value="A +" <? if($blood_group == 'A +'){ echo "selected"; } ?>>A +</option>
<option value="A -" <? if($blood_group == 'A -'){ echo "selected"; } ?>>A -</option>
<option value="B +" <? if($blood_group == 'B +'){ echo "selected"; } ?>>B +</option>
<option value="B -" <? if($blood_group == 'B -'){ echo "selected"; } ?>>B -</option>
<option value="AB +" <? if($blood_group == 'AB +'){ echo "selected"; } ?>>AB +</option>
<option value="AB -" <? if($blood_group == 'AB -'){ echo "selected"; } ?>>AB -</option>
<option value="O +" <? if($blood_group == 'O +'){ echo "selected"; } ?>>O +</option>
<option value="O -" <? if($blood_group == 'O -'){ echo "selected"; } ?>>O -</option>

</select>
</div>


<div class="col-6">
<select class="form-control form-control--sm form-input-amaz cursor-point brdsel" name="education_qualification" id="education_qualification" >
<option value="">Education Qualification</option>
<option value="Below 10th" <? if($education_qualification == 'Below 10th'){ echo "selected"; } ?>>Below 10th</option>
<option value="12th" <? if($education_qualification == '12th'){ echo "selected"; } ?>>12th</option>

<option value="Diploma" <? if($education_qualification == 'Diploma'){ echo "selected"; } ?>>Diploma</option>
<option value="Bachelor Degree" <? if($education_qualification == 'Bachelor Degree'){ echo "selected"; } ?>>Bachelor Degree</option>
<option value="Master Degree" <? if($education_qualification == 'Master Degree'){ echo "selected"; } ?>>Master Degree</option>
<option value="Engineering" <? if($education_qualification == 'Engineering'){ echo "selected"; } ?>>Engineering</option>
<option value="Doctorate" <? if($education_qualification == 'Doctorate'){ echo "selected"; } ?>>Doctorate</option>

</select>
</div>


<div class="col-12">
  <div class="row align-items-end">
<div class="col-6 pe-2">
<label class="color-000" style="margin-bottom: 5px;">Wedding Date</label>
<input type="date" name="wedding_date" value="<?=$wedding_date; ?>" class="form-control" id="wedding_date" >
</div>
<div class="col-6 ps-2">
<input type="text" name="spouse" value="<?=$spouse; ?>" class="form-control" id="spouse" placeholder="Spouse Name" >
</div>
</div>
</div>

<div class="col-6">
<input type="text" name="childern1" value="<?=$childern1; ?>" class="form-control" id="childern1" placeholder="children Name 1" >
</div>

<div class="col-6">
<input type="text" name="childern2" value="<?=$childern2; ?>" class="form-control" id="childern2" placeholder="children Name 2" >
</div>
<div class="col-6">
<input type="text" name="childern3" value="<?=$childern3; ?>" class="form-control" id="childern3" placeholder="children Name 3" >
</div>



</div>

<div class="clearfix mb-10 text-center">
<input type="checkbox" name="terms" class="checkboxagree" id="terms" value="1"  onclick="checkagree();" checked/>
<label for="terms" class="ft-14 userlbl">By registering your details you agree to Business Championz Community <a href="#" class="color-088fc3" data-fancybox data-src="#modalTerms">Conditions of Use and Privacy Notice.</a> </label>
<!-- I hereby requst to renew my membersip in Business Championz Community for the year 2024 & 2025 -->
</div>
<div class="col-12">
<div class="col-lg-3 col-sm-4 col-5 mx-auto d-grid">

<button type="submit" class="btn btn-primary pad-3" name="Create" id="create"><i class="bx bxs-lock-open"></i>Update Profile</button>
</div>
</div>

<div class="col-lg-12 text-center create-div">
<div class="col-3 mx-auto">
<a href="home.php" class="btn register-btn pad-5 ">Home</a>
</div>
</div>


</form>
</div>
</div>
</div>
</div>
</div>
</div>
<!--end row-->
</div>
</div>
</div>
<footer class="white-footer skin-light-footer style-2 text-light footer-fixed" >
<div class="footer-bottom">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-6 text-left">
<p class="mb-0 text-dark txtcentmbl">© 2025 Alrights reserved By <a href="#" class="text-dark">Business Championz Community</a>.</p>
</div>
<div class="col-lg-6 col-md-6 " style="text-align: right;">
<p class="mb-0 text-dark txtcentmbl">Powered by <a href="https://mistsolutions.in/" class="text-light" target="_blank"><img src="assets/img/mistlogo.png" width="150px;" title="Mist Solutions" alt="Mist Solutions"></a></p>
</div>
</div>
</div>
</div>
</footer>


<script type="text/javascript">
    function validateForm(form)
{
         $("#preloader").removeClass("d-none");

}
</script>


<div id="uploadimageModal" class="modal" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Upload Profile</h4>
          </div>
          <div class="modal-body">
            <div class="row">
            <div class="col-md-12 text-center">
              <div id="image_demo" style="width:100%; margin-top:30px"></div>
            </div>
            <div class="col-md-12 text-center">
              <button class="btn btn-success crop_image">Upload</button>
          </div>
        </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>
      </div>
    </div>
</div>


<script> 
$(document).ready(function() {
    $('.btn-close').on('click', function() {
    $(".alert").hide();
    });
}); 
$(document).ready(function(){

if ($(window).width() > 600) {
            viewportWidth = 300;
            viewportHeight = 300;
            boundaryWidth = 400;
            boundaryHeight = 400;
        } else {
            viewportWidth = 250;
            viewportHeight = 250;
            boundaryWidth = 280;
            boundaryHeight = 280;
        }

  $image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:viewportWidth,
      height:viewportHeight,
      type:'circle'
    },
    boundary:{
      width:boundaryWidth,
      height:boundaryHeight
    }
  });

  $('#upload_image').on('change', function(){
    var reader = new FileReader();
    reader.onload = function (event) {
      $image_crop.croppie('bind', {
        url: event.target.result
      }).then(function(){
        console.log('jQuery bind complete');
      });
    }
    reader.readAsDataURL(this.files[0]);
    $('#uploadimageModal').modal('show');
  });

  $('.crop_image').click(function(event){
    $image_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){
      $.ajax({
        url:"upload.php",
        type: "POST",
        data:{"image": response},
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image').html(data);
        }
      });
    })
  });

});  
</script>

<script>
    function hideshowpass(){
        inpur =$('#txtPassword');
         inpur2 =$('#txtConfirmPassword');
     if (inpur.attr("type") === "password") {
    inpur.attr("type", "text");
     inpur2.attr("type", "text");
    
  } else {
    inpur.attr("type", "password");
     inpur2.attr("type", "password");
  }   
    }

    function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "adminln/ajax-image-delete2.php", 
type: "POST",
data: "product_id="+id+"&imagetype="+value,
success: function(result){

$("#output"+value).html(result);
}}); 
}
}
function getCity(val){
if(val=='Tamil Nadu'){
  $('#show_city').html('<select class="form-control form-control--sm form-input-amaz cursor-point brdsel" name="city"  id="city_select" ><option value="" <? if($city == '') { ?>selected<? } ?>>Select City</option><? $sql=mysqli_query($conn,"select * from city ORDER BY city asc"); while($row=mysqli_fetch_array($sql)){?><option value="<?=$row['city']?>" ><? echo stripslashes($row['city']);?></option><?}?></select>');
}else{
  $('#show_city').html('<input type="text" name="city" value="" class="form-control" id="city_txt" placeholder="City">');

}

}
</script>
<script type="text/javascript">
const progress = document.querySelector('.progress-done');
progress.style.width = progress.getAttribute('data-done') + '%';
progress.style.opacity = 1;
function checkagree(){
if($("#terms").prop('checked') == true){
$('#create').prop("disabled",false);
}else{
  $('#create').prop("disabled",true);
}
}
</script>
</body>  
</html>