<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if(isset($_POST['Sign-In']))
{

  

  $sel_user_res=mysqli_query($conn,"select id, email, mobile, password,name, is_active from registration where email = '".$lusername."' "); 
   if(mysqli_num_rows($sel_user_res) > 0)
    {

        $user_res_details=mysqli_fetch_array($sel_user_res);
        
        $login_msg_error1 = '';

       
  if($user_res_details['is_active']==0) $login_msg_error1 = "Account activation pending";

        if($login_msg_error1=='')
        {
        	$Names=$user_res_details['name'];
        	$lpassword=$user_res_details['password'];
$Password_decode = encrypt_decrypt('decrypt', $lpassword); 

 $to = $lusername;


    $subject = "Business Championz Community - Forgot Password ";
    $messages='<html><body><table width="30%" bgcolor="#FFFFFF" style="border:1px solid #BCC2CF;">
    <tr>
    <td width="100%" align="center"><table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
        <td align="left" height="30" style="color:#000;">Hi '.$Names.'</td>
        </tr>
        <tr>
          <td height="30" style="color: #000;">Your Password is: <strong>'.$Password_decode.'</strong></td>
        </tr>
  
        <tr>
        <td align="left" height="40" style="color: #000;">Thanks and regards<br></td>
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
   
if($res){

		$signup_msg='Password has been sent to your Email';
		header('Location:user-login.php?signup_msg='.$signup_msg);

}

      }else{
      	
        header('Location:forgot-password.php?login_msg_error1='.$login_msg_error1);
      }
  }
  else
    {
        $login_msg_error1 = "Invalid Email id";
      header('Location:forgot-password.php?login_msg_error1='.$login_msg_error1);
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
</head>

<body class="bg-login" >
<!--wrapper-->
<div class="wrapper mt-5">
<div class="section-authentication-signin col mx-auto d-flex align-items-center justify-content-center  mb-lg-5 mb-4">
<div class="container-fluid">
<div class="row row-cols-1 row-cols-lg-3 row-cols-xxl-4">
<div class="col mx-auto">
<div class="mb-4 text-center mb-10 mt-20 ">
 <div class="text-center">
    <img src="assets/img/logo.png" class="login-logo mb-3 ">
  </div>
</div>
<div class="card signup-screen-wrap">
<div class="card-body pad-0">
<div class="border p-4 rounded" style="padding-bottom: 0 !important;">
<div class="mb-10">
  <div class="row">
  <div class="col-12">
<h3 class="m-0 ft-medium mb-3">Forgot Password</h3>
</div>
<div class="col-6">
<!-- <h3 class="txt-right ft-20 "><a href="otp-login.php" class="color-000">OTP Login</a></h3> --></div></div></div>
<div class="form-body">

<form action="#" class="row g-3" method="post">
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
<input type="email" name="lusername" class="form-control" id="lusername" placeholder="Email"  required="">
</div>

<div class="col-12">
<div class="d-grid">

<button type="submit" class="btn btn-primary pad-3 rounded-3" name="Sign-In"><i class="bx bxs-lock-open"></i>Send Mail</button>
</div>
</div>
<div class="col-12 mt-2" >
<a href="user-login.php" class="ft-13" style="float: right;">Sign in?</a>
</div>
</form>
</div>
</div>
<div class="a-divider a-divider-break mt-2"><h5 class="amazon-title text-dark">New to Business Championz Community?</h5></div>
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
<footer class="white-footer skin-light-footer style-2 text-light footer-fixed" >
<div class="footer-bottom">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-6 text-left">
<p class="mb-0 text-dark txtcentmbl">© 2024 Alrights reserved By <a href="#" class="text-dark">Business Championz Community</a>.</p>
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

<!--app JS-->
<script src="assets/js/app.js"></script>
</body>

</html>