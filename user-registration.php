<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$register_date =date('Y-m-d');
$Type = $_GET['type'];
if($_SESSION['mobile'] !=''){
header('Location:index.php');
}
$MobilesS =$mobile;
$name = addslashes($name);
$lname = addslashes($lname);
$OTP_Number='';

if(isset($_POST['Verify']))
{
$company_name = addslashes($company_name);
$designation = addslashes($designation);
$OTP_Number = $VerifyOtp;
if($VerifyOtp == $otp){
$Password_encode = encrypt_decrypt('encrypt', $lpassword);
$select_register=mysqli_query($conn,"select * from  registration where mobile='$mobile' "); 
if(mysqli_num_rows($select_register)==0){ 
if($profile_images !=''){
$subQry .= ", profile_picture = '".$profile_images."'";
}

$fields = [$mobile, $email, $name, $lname, $company_name, $designation, $category_name, $speciality, $about_business, $business_keywords, $street1, $street2, $city, $state, $pincode, $gst, $google_location, $website, $social_media, $dob, $residential_address, $father_name, $gender, $blood_group, $education_qualification, $profile_images, $path2, $Image_Path];
$totalFields = count($fields);
$filledFields = count(array_filter($fields));
$completionPercentage = ($filledFields / $totalFields) * 100;
$profile_percentage=round($completionPercentage, 0);


$signup_values=mysqli_query($conn,"INSERT INTO registration set mobile='$mobile', email='$email',  name='$name', register_date='$register_date',  lname='$lname', company_name='$company_name', category_name='$category_name', designation='$designation', password='$Password_encode', profile_percentage='$profile_percentage', is_active='0', created_datetime = '$currentTime' $subQry" );

$order_id   =   $conn->insert_id;

if($signup_values)
{
$signup_msg = 'Registered successfully.';
header('Location:user-login.php?signup_msg='.$signup_msg);
}
else
{
$msg = 'Could not able to register your details, try once again!!!';
}
}
else{
       $login_msg_error1 = 'Mobile Number Registered Already';
    }
}else{
  $login_msg_error1 = 'Invalid OTP No!!!'; 
}
}
if(isset($_POST['Create']))
{
$Password_encode = encrypt_decrypt('encrypt', $lpassword);
$select_register=mysqli_query($conn,"select * from  registration where mobile='$mobile' or email='$email'"); 
if(mysqli_num_rows($select_register)==0){ 
if($mentor_type == 'Mentee'){
$IsActive = 0;
}else{
  $IsActive = 0;
}
$OTP_Number = rand(100000,999999);

if($OTP_Number !=''){
$to = $email;
    $subject = "Business Championz Community - OTP";
    $messages='<html><body><table width="80%" bgcolor="#FFFFFF" style="border:1px solid #BCC2CF;">
    <tr>
    <td width="100%" align="center"><table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
        <td align="left" height="30" style="color:#000;">Hi '.$name.',</td>
        </tr>
        <tr>
          <td height="30" style="color: #000;"><strong>'.$OTP_Number.' is your Business Championz Community verification code</strong></td>
        </tr>
           
       
        <tr>
        <td align="left" height="40" style="color: #000;">Thanks Regards<br></td>
        </tr>
        <tr>
        <td align="left"><a href="https://bcc365.in/"><strong>Business Championz Community</strong></a></td>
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
}
}
else{
       $login_msg_error1 = 'Mobile Number or Email Registered Already';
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

 <link href="assets/css/styles.css" rel="stylesheet">
 <link href="assets/css/plugins/font-awesome.css" rel="stylesheet">

<link href="assets/css/intlTelInput.css" rel="stylesheet">


</head>

<body>



<div id="main-wrapper" class="screen-center">

<div>
<!-- End Navigation -->
<section class="login-bg col mx-auto mb-5 pt-4">
<div class="container">
  <div class="text-center">
    <img src="assets/img/logo.png" class="login-logo mb-3 ">
  </div>
<div class="row align-items-start justify-content-center">

<div class="<? if($OTP_Number !=''){ echo "col-xl-12 col-lg-12  col-md-6"; } else { echo "col-xl-6 col-lg-6  col-md-12"; } ?>">
<div class="signup-screen-wrap mb-lg-0 mb-5">
<div class="signup-screen-single">
<div class="text-center ">
<h3 class="m-0 ft-medium mb-3 mob-font"><? if($OTP_Number !=''){ echo "Enter OTP (OTP sent to mail)"; } else { echo "Create Your Account"; } ?> </h3>
</div>

<!-- <form class="submit-form">  -->
<form action="#"  method="post" onsubmit="return validateForm(this)" enctype="multipart/form-data" autocomplete="on">
<? if($msg !=''){ ?><div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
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


<div class="row g-3" id="getforms" <? if($OTP_Number !=''){ ?> style="display: none;" <? } else { ?> style="display: flex;" <? } ?>>

<!-- <div class="col-12 col-sm-6">
<label class="form-registerlabel">Profile Picture </label>
<input type="file" class="form-control" name="upload_image" id="upload_image"  />
<input type="hidden" name="profile_images" value="<?=$profile_images; ?>" class="form-control" id="profile_images" placeholder="profile_images" required>
<? if($profile_picture !=''){ echo '<img src="adminln/uploads/profile-images/'.$profile_picture.'" style="width:75px;margin-top:10px;">'; }; ?>

<div id="uploaded_image"></div>
</div> -->

<div class="col-12">
<select class="form-control form-control--sm form-input-amaz cursor-point brdsel" name="category_name"  value="<?=$category_name; ?>" id="category_name" required >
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


<div class="col-lg-6 col-12">
<input type="text" name="company_name" class="form-control" id="company_name" placeholder="Company Name * " value="<?=$company_name; ?>" required>
<small class="emailerror error">Company Name</small>
</div>
<div class="col-lg-6 col-12">
<input type="text" name="designation" class="form-control" id="designation" placeholder="Designation * " value="<?=$designation; ?>" required>
<small class="emailerror error">Designation</small>
</div>
<div class="col-lg-6 col-12">
<input type="text" name="name" value="<?=$name; ?>" class="form-control" id="name" placeholder="First name *" required>
<small class="nameerror error">Enter Name</small>
</div>
<div class="col-lg-6 col-12">
<input type="text" name="lname" value="<?=$lname; ?>" class="form-control" id="lname" placeholder="Last name *" required="">
<small class="lnameerror error">Enter Last Name</small>
</div>
<div class="col-lg-6 col-12 text-100">
<!-- <input type="text" name="mobile" class="form-control" id="mobile" placeholder="Mobile Number * " minlength="10" maxlength="15" required=""> -->
 <input type="text" class="form-control form-input-amaz validate[required,minSize[10],maxSize[14]]" name="mobile" placeholder="Mobile Number" value="<?=$MobilesS; ?>" required="" aria-required="true" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" min="10"   id="mobile_code">
 <small class="mobileerror error">Enter Mobile No</small>
</div>
<div class="col-lg-6 col-12">
<input type="email" name="email" class="form-control" id="email" placeholder="E-mail * " value="<?=$email; ?>" required>
<small class="emailerror error">Enter Email id</small>
</div>


<div class="col-lg-5 col-12">
<input type="password" name="lpassword" class="form-control" id="txtPassword" value="<?=$lpassword; ?>" placeholder="Password" required>
<small class="txtPassworderror error">Enter Password</small>
</div>
<div class="col-lg-2 col-2 desknone">
    <a href="javascript:;" class="input-group-text bg-transparent" onclick="hideshowpass();" style="padding:6px;display: block;"><i class="fa fa-low-vision me-1 theme-cl"></i></a>
</div>
<div class="col-lg-5 col-10 ">
<input type="password" name="confirm_password" class="form-control" id="txtConfirmPassword" value="<?=$confirm_password; ?>" placeholder="Confirm Password" required>
<small class="txtConfirmPassworderror error">Enter Confirm Password</small>
</div>

<div class="col-lg-2 col-2 mblnone">
    <a href="javascript:;" class="input-group-text bg-transparent" onclick="hideshowpass();" style="padding:6px;display: block;"><i class="fa fa-low-vision me-1 theme-cl"></i></a>
</div>

<div class="clearfix mb-10">
  <div class="d-flex gap-2">
<input type="checkbox" name="terms" class="checkboxagree" id="terms" value="1" onclick="checkagree();" <? if($OTP_Number !=''){ echo "checked";} ?>/>
<label for="terms" class="ft-14 userlbl">By registering your details you agree to Business Championz Community <a href="#" target="_blank" class="color-088fc3" data-fancybox data-src="#modalTerms">Privacy Notice.</a> </label>

</div>
</div>
<div class="col-12">
<div class="d-grid">

<!-- <button type="button" class="btn btn-md full-width theme-bg text-light rounded ft-medium" id="create" disabled="" onclick="sendotp();"><i class="bx bxs-lock-open"></i>Create Account</button> -->
<button type="submit" class="btn btn-md full-width theme-bg text-light rounded ft-medium" id="create" name="Create" disabled=""><i class="bx bxs-lock-open"></i>Create Account</button>
<a href="user-login.php" class="mt-3 text-center theme-clr">Already have an account?</a>
</div>
</div>
</div>
  <div class="row g-3" id="getforms" <? if($OTP_Number ==''){ ?> style="display: none;" <? } else { ?> style="display: flex;" <? } ?>>

<div class="col-12">
<input type="text" name="otp" maxlength="6" minlength="6" class="form-control" id="otp" placeholder="OTP *">
<input type="hidden" name="VerifyOtp" class="form-control" id="VerifyOtp" placeholder="OTP *" value="<?=$OTP_Number;?>">
<small class="lnameerror error">Enter OTP</small>
</div>
<div class="col-12">
<div class="d-grid">


<button type="submit" class="btn btn-md full-width theme-bg text-light rounded ft-medium" id="verify" name="Verify" ><i class="bx bxs-lock-open"></i>Verify</button>

</div>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</section>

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


<!-- End Modal -->

<a id="tops-button" class="top-scroll" title="Back to top" href="#"><i class="ti-arrow-up"></i></a>


</div>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/js/intlTelInput-jquery.min.js"></script>



<script type="text/javascript">
  $(document).ready(function() {
    $('.btn-close').on('click', function() {
    $(".alert").hide();
    });
});
    function validateForm(form)
{

   var password = document.getElementById("txtPassword").value;
        var confirmPassword = document.getElementById("txtConfirmPassword").value;
    console.log("checkbox checked is ", form.terms.checked);
    
    


     if (password != confirmPassword) {
            alert("Passwords do not match.");
            return false;
        }
    if(!form.terms.checked)
    {
      alert('Kindly agree our Conditions!!!');
        document.getElementById('agree_chk_error').style.visibility='visible';
        return false;
    }

    else
    {
      
        document.getElementById('agree_chk_error').style.visibility='hidden';
        return true;
    }
}

function checkagree(){
if($("#terms").prop('checked') == true){
$('#create').prop("disabled",false);
}else{
  $('#create').prop("disabled",true);
}
}


// function sendotp(){

// mentor_type=$('#mentor_type').val();
// name=$('#name').val();
// lname=$('#lname').val();
// email=$('#email').val();
// mobile=$('#mobile_code').val();
// txtPassword=$('#txtPassword').val();
// txtConfirmPassword=$('#txtConfirmPassword').val();
// chk_email = '/^([A-Za-z0-9])+\@([A-Za-z0-9])+\.([A-Za-z]{2,4})$/';
// var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
// if(email !=''){
//     if( !emailReg.test( email ) ) {
//         $('#email').addClass('brterror');
//         $('.emailerror').show();
//          error='Error';
//     } else {
//      $('#email').removeClass('brterror');
//       $('.emailerror').hide();
//        error='';
//     }
// }else{
//   $('#email').addClass('brterror');
//    $('.emailerror').show();
//     error='Error';
// }

// if(mentor_type !=''){
//      $('#mentor_type').removeClass('brterror');
//       $('.mentor_typeerror').hide();
//        error='';
// }else{
//   $('#mentor_type').addClass('brterror');
//    $('.mentor_typeerror').show();
//     error='Error';
    
// }

// alert(error);

// }

$("#mobile_code").intlTelInput({
  initialCountry: "in",
  separateDialCode: true,
  // utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.4/js/utils.js"
});

// // -----Country Code Selection
// $("#mobile_code").intlTelInput({
//   initialCountry: "in",      // Set India as the default country
//   separateDialCode: true,    // Display the dial code separately
//   onlyCountries: ['in'],     // Restrict to only India
//   autoHideDialCode: false,   // Always show the dial code
//   nationalMode: false,       // Always use the international format
// });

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
 
</script>
</body>  
</html>