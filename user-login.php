<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


if(isset($_SESSION['mobile']) || isset($_COOKIE['mobile'])){
  $_SESSION['mobile'] = $_COOKIE['mobile'];
  $_SESSION['id'] = $_COOKIE['id'];
  header('location:home.php');
  die();
}

if(isset($_POST['Sign-In']))
{

  $Password_encode = encrypt_decrypt('encrypt', $lpassword);

  $sel_user_res=mysqli_query($conn,"select id, email, mobile, password, is_active from registration where mobile = '".$lusername."' or email='".$lusername."' "); 
   if(mysqli_num_rows($sel_user_res) > 0)
    {

        $user_res_details=mysqli_fetch_array($sel_user_res);
        
        $login_msg_error1 = '';

        if($user_res_details['password']!=$Password_encode) $login_msg_error1 = "Invalid Password";

  if($user_res_details['is_active']==0) $login_msg_error1 = "Account activation pending";

        if($login_msg_error1=='')
        {
            //$_SESSION['ses_registration_id'] = $user_res_details->id;
          
            $_SESSION['mobile'] = $user_res_details['mobile'];
            $_SESSION['id'] = $user_res_details['id'];
            setcookie('mobile',$user_res_details['mobile'],time()+60*60*24*30);
            setcookie('id',$user_res_details['id'],time()+60*60*24*30);
            header('location:home.php');
      }else{
        header('Location:user-login.php?login_msg_error1='.$login_msg_error1);
      }
  }
  else
    {
        $login_msg_error1 = "Invalid Username and Password";
      header('Location:user-login.php?login_msg_error1='.$login_msg_error1);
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
  <link rel="apple-touch-icon" href="icon.png">
  <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="PWA App">
    <link rel="apple-touch-icon" href="icon.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="Your App Name">
<link rel="apple-touch-icon" href="icon.png">
    <!-- Regular PWA manifest -->
    <link rel="manifest" href="manifest.json">
<title>Business Championz Community</title>
<style>
.footer-fixed{
position: fixed;
bottom: 0px;
left: 0px;
right: 0px;
margin-bottom: 0px;
}
</style>
</head>

<body>
<!--wrapper-->
<div class="wrapper  mt-5">
<div class="section-authentication-signin col mx-auto d-flex align-items-center justify-content-center mb-lg-5 mb-4">
<div class="container-fluid">
<div class="row row-cols-1 row-cols-lg-3 row-cols-xxl-4 mb-lg-5">
<div class="col mx-auto">
<div class="mb-4 text-center mb-10 mt-20 ">
 <div class="text-center">
    <img src="assets/img/logo.png" class="login-logo mb-3 ">
  </div>
</div>
<div class="card signup-screen-wrap" >
<div class="card-body pad-0">
<div class="border p-4 rounded" style="padding-bottom: 0 !important;">
<div class="mb-10">
  <div class="row">
  <div class="col-12">
    <h3 class="m-0 ft-medium mb-3">User Login</h3></div>
<div class="col-6">
<!-- <h3 class="txt-right ft-20 "><a href="otp-login.php" class="color-000">OTP Login</a></h3> --></div></div></div>
<div class="form-body">

<form action="#" class="row g-3" method="post">
<? if($signup_msg !=''){ ?> <div class="alert alert-success border-0 bg-success alert-dismissible pe-4 w-100 fade show py-2">
  <div class=" d-flex justify-content-around ">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">

<div class="text-white" style="font-size: 12px;"><?=$signup_msg; ?></div>
</div>
</div>

<button type="button" class="btn-close position-relative" data-bs-dismiss="alert" aria-label="Close" style="padding: 10px;"></button>
</div>
</div> <? } ?>
<? if($login_msg_error1 !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible pe-4 w-100 fade show py-2">
  <div class=" d-flex justify-content-around ">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">

<div class="text-white" style="font-size: 12px;"><?=$login_msg_error1; ?></div>
</div>
</div>
<button type="button" class="btn-close  position-relative" data-bs-dismiss="alert" aria-label="Close" style="padding: 10px;"></button>
</div> </div><? } ?>
<div class="col-12">
<input type="text" name="lusername" class="form-control" id="lusername" placeholder="Mobile Number or Email Id"   required="">
</div>
<div class="col-10">
<input type="password" name="lpassword" class="form-control" id="txtPassword" placeholder="Password">
</div>
<div class="col-2">
    <a href="javascript:;" class="input-group-text bg-transparent hig-eye" onclick="hideshowpass();" style="padding:6px;"><i class="fa fa-low-vision me-1 theme-cl"></i></a>
</div>
<div class="col-12">
<div class="d-grid">

<button type="submit" class="btn btn-primary pad-3 rounded-3" name="Sign-In"><i class="bx bxs-lock-open"></i>Sign-In</button>
</div>
</div>
<div class="col-12 mt-2" >
<a href="forgot-password.php" class="ft-13" style="float: right;">Forgot Password?</a>
</div>
</form>
</div>
<div class="row mt-2 mb-3">
    <div class="col-6 text-center">
    <button id="install-button" class="install-btn p-0"><img src="assets/img/playstore.png" width="130px"></button></div>
  <div class="col-6 text-center"><button id="getiosbutton" class="install-btn Click-here"><img src="assets/img/appstore.png" width="130px"></button></div>  
    <div id="ios-prompt" style="display: none;">
       
    </div> 
    
</div>
</div>

   

<div class="a-divider a-divider-break "><h5 class="amazon-title mt-2 text-dark">New to Business Championz Community?</h5></div>
<div class="text-center create-div">
<a href="user-registration.php" class="btn register-btn pad-5">Create New BCC Account</a>

</div>
</div>
</div>
</div>
</div>
<!--end row-->
</div>
</div>
</div>
<div class="custom-model-main">
    <div class="custom-model-inner">        
    <div class="close-btn">×</div>
        <div class="custom-model-wrap">
            <div>
        <h1 class="text-white text-center mb-3">To Install</h1>

        <div class="instructions">
            <ol>
                <li class="text-white fs-5 mb-2">Press the <svg width="20px" height="20px" viewBox="0 0 48 48" version="1.1">
                    <g id="🔍-Product-Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <g id="ic_fluent_share_ios_48_filled" fill="#fff" fill-rule="nonzero">
                            <path d="M37.75,20.25 C38.6681734,20.25 39.4211923,20.9571103 39.4941988,21.8564728 L39.5,22 L39.5,36.25 C39.5,39.3517853 37.0439828,41.879937 33.9705557,41.9958479 L33.75,42 L14.25,42 C11.1482147,42 8.62006299,39.5439828 8.50415208,36.4705557 L8.5,36.25 L8.5,22 C8.5,21.0335017 9.28350169,20.25 10.25,20.25 C11.1681734,20.25 11.9211923,20.9571103 11.9941988,21.8564728 L12,22 L12,36.25 C12,37.440864 12.9251616,38.4156449 14.0959512,38.4948092 L14.25,38.5 L33.75,38.5 C34.940864,38.5 35.9156449,37.5748384 35.9948092,36.4040488 L36,36.25 L36,22 C36,21.0335017 36.7835017,20.25 37.75,20.25 Z M23.4989075,6.26787884 L23.6477793,6.25297693 L23.6477793,6.25297693 L23.8225053,6.25140103 L23.8225053,6.25140103 L23.9770074,6.26441014 L23.9770074,6.26441014 L24.1549097,6.29667263 L24.1549097,6.29667263 L24.223898,6.31492315 L24.223898,6.31492315 C24.4192207,6.36884271 24.6069182,6.4577966 24.7773762,6.58126437 L24.8968901,6.67628678 L24.8968901,6.67628678 L24.989825,6.76256313 L32.7679996,14.5407377 C33.4514171,15.2241552 33.4514171,16.3321939 32.7679996,17.0156115 C32.1247831,17.6588279 31.1054316,17.6966642 30.4179639,17.1291203 L30.2931259,17.0156115 L25.5,12.222 L25.5,31.5 C25.5,32.4181734 24.7928897,33.1711923 23.8935272,33.2441988 L23.75,33.25 C22.8318266,33.25 22.0788077,32.5428897 22.0058012,31.6435272 L22,31.5 L22,12.226 L17.2116504,17.0156115 C16.5684339,17.6588279 15.5490824,17.6966642 14.8616148,17.1291203 L14.7367767,17.0156115 C14.0935602,16.372395 14.055724,15.3530435 14.6232679,14.6655758 L14.7367767,14.5407377 L22.488804,6.78678454 C22.5446792,6.72871358 22.6045271,6.67449255 22.6679103,6.62455868 L22.7812362,6.54379243 L22.7812362,6.54379243 C22.8189499,6.51724 22.858413,6.49312256 22.8988638,6.47056335 L22.9176605,6.46138558 C23.0947495,6.36422067 23.2909216,6.29776289 23.4989075,6.26787884 Z" id="🎨-Color">
                            </path>
                        </g>
                    </g>
                </svg> button.</li>
                <li class="text-white fs-5 mb-2">Select "Add to Home Screen" from the popup.</li>
                <li class="text-white fs-5 mb-2">In the top-right corner, tap the "Add" button to complete the installation.</li>
            </ol>
        </div>

        
    </div>
        </div>  
    </div>  
    <div class="bg-overlay"></div>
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

 
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<!--Password show & hide js -->
<script>
$(".Click-here").on('click', function() {
  $(".custom-model-main").addClass('model-open');
}); 
$(".close-btn, .bg-overlay").click(function(){
  $(".custom-model-main").removeClass('model-open');
});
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

if($("#terms").is(':checked')){
document.getElementById('agree_chk_error').style.display='none';
        return true;
}
else
{
document.getElementById('agree_chk_error').style.display='block';
        return false;
}
}
</script>
<script>
  function getwhatapp(){

var mobile =   document.getElementById("mobile").value;
if($("#whatsapp_check").is(':checked')){
document.getElementById("alternate_num").value = mobile;
}
else{
document.getElementById("alternate_num").value = '';
}
}
</script>

<script>
    function hideshowpass(){
        inpur =$('#txtPassword');
     if (inpur.attr("type") === "password") {
    inpur.attr("type", "text");
  } else {
    inpur.attr("type", "password");
  }   
    }
 
  
</script>
<!--app JS-->
    <script src="app.js"></script>
<script src="assets/js/app.js"></script>
</body>

</html>