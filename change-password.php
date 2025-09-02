<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($_SESSION['mobile'] ==''){
header("Location:home.php");
}
$UID=$_SESSION['id'];
$Password_encode = encrypt_decrypt('encrypt', $Password);

if(isset($_POST['Submit']))
{
$current_password=$_POST['current_password'];
$new_password=$_POST['new_password'];
$confirm_password=$_POST['confirm_password'];
$Password_encode = encrypt_decrypt('encrypt', $current_password );

if($current_password !='')
{
$Password_decode = encrypt_decrypt('encrypt', $new_password );


$password=mysqli_real_escape_string($conn,$new_password); 


$sel_userpwd=mysqli_query($conn,"select * from registration where password='$Password_encode' and id='$UID'"); 

if(mysqli_num_rows($sel_userpwd)>>0)
{
if ( strlen($new_password) < 6 or strlen($new_password) > 20 )
      {
        $error_msg="Password must be more than 6 char length and maximum 20 char length";
      }
 else {
            //for checking both password matches or not
      if ( $new_password <> $confirm_password )
      {
        $error_msg="Both passwords are not matching<BR>";
      } 
       else
      {
        $update_pass=mysqli_query($conn,"update registration set password='$Password_decode', modify_datetime = NOW() where id='$UID'");
        if($update_pass)
      {
        $success_msg="Thanks Your password changed successfully.Please keep changing your password for better security";
      }
      }
    }

}
else
    {
        $error_msg="Please Enter Valid Current Password";
    }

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
    <h3 class="m-0 ft-medium mb-3">Change Password</h3></div>
<div class="col-6">
<!-- <h3 class="txt-right ft-20 "><a href="otp-login.php" class="color-000">OTP Login</a></h3> --></div></div></div>
<div class="form-body">

<form action="change-password.php" class="row g-3" method="post">
<? if($success_msg !=''){ ?> <div class="alert alert-success border-0 bg-success alert-dismissible pe-4 w-100 fade show py-2">
  <div class=" d-flex justify-content-around ">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">

<div class="text-white" style="font-size: 12px;"><?=$success_msg; ?></div>
</div>
</div>

<button type="button" class="btn-close position-relative" data-bs-dismiss="alert" aria-label="Close" style="padding: 10px;"></button>
</div>
</div> <? } ?>
<? if($error_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible pe-4 w-100 fade show py-2">
  <div class=" d-flex justify-content-around ">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">

<div class="text-white" style="font-size: 12px;"><?=$error_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close  position-relative" data-bs-dismiss="alert" aria-label="Close" style="padding: 10px;"></button>
</div> </div><? } ?>
<div class="col-12">
<input type="text" class="form-control" id="current_password" name="current_password" placeholder="Current password"   required="">
</div>
<div class="col-12">
<input type="text" class="form-control" id="new_password" name="new_password" placeholder="New password" required>
</div>
<div class="col-12">
<input type="text" id="confirm_password" name="confirm_password" class="form-control" placeholder="Retype New password" required>
</div>
<div class="col-12">
<div class="d-grid">

<button type="submit" class="btn btn-primary pad-3 rounded-3" name="Submit"><i class="bx bxs-lock-open"></i>Change Password</button>
</div>
</div>
</form>
</div>
</div>

<div class="text-center create-div">
<a href="home.php" class="btn register-btn pad-5">Home</a>

</div>

</div>
</div>
</div>
</div>
<!--end row-->
</div>
</div>
</div>
<!-- <footer class="" style="margin-top: 20px !important;">
  

  <div class="footer-bottom footer-bottom--bg  register-footer" style="    margin-top: 120px;">
    <div class="container">
      <div class="footer-copyright text-center">
        <a href="index.php">IMPA COIMBATORE</a> ©2023 copyright
      </div>
    </div>
  </div>
</footer> -->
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


<script src="assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<!--Password show & hide js -->
<script>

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
<script src="assets/js/app.js"></script>
</body>

</html>