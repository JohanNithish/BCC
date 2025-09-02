<? $Pagename=basename($_SERVER['PHP_SELF']); 
$mobile=$_SESSION['mobile'];
if($mobile !=''){
$sel_name=mysqli_query($conn,"select * from registration where mobile = '$mobile'"); 

$rowname=mysqli_fetch_array($sel_name);
}

?>
<div class="header header-light dark-text">
<div class="container">
<nav id="navigation" class="navigation navigation-landscape">
<div class="">
<img src="assets/img/ibclogo.png" class="logo-max-width110 desktoop-none <? if($Pagename =='user-registration.php' || $Pagename =='user-login.php'){?>user-lginnone<? } ?>">

</div>
 <? if($Pagename !='user-registration.php' && $Pagename !='user-login.php'){?>
  <img src="assets/img/dubailogo.jpg" class="desktoop-none logo-max-width110">
  <? } ?>
<div class="nav-header">
<a class="nav-brand" href="user-login.php">
<!-- <img src="assets/img/logo-impa.jpg" class="logo" alt="" width="80px" /> -->
</a>

<? if($Pagename =='home.php'){ ?>



<div class=" full-pc-none" style=" 
    font-weight: 600;
    color: #000;">
   <!--  Hi <?=$rowname['name']; ?>, -->
    </div><? } ?>

<div class="mobile_nav">

<ul>

  
 <? if($_SESSION['mobile'] !=''){ ?>
  
<li>
<? if($Pagename =='home.php'){?>
<a href="edit-profile.php?mobile=<?=$_SESSION['mobile']; ?>" class="crs_yuo12 w-auto text-white theme-bg">
Edit Profile
</a>
<? }else{ ?>
<a href="home.php" class="crs_yuo12 w-auto text-white theme-bg">
Dashboard
</a> <? }?>
</li>
<? }  ?>




<? if($_SESSION['mobile'] !=''){ ?>
<li>
<a href="logout.php" class="color-red ft-bold">
Logout
</a></li><? } else { ?>

  <li>
    <? if($Pagename == 'user-registration.php'){?>
<a href="user-login.php" class="crs_yuo12 w-auto text-white theme-bg">
User Login
</a><? }else{ ?>
  <a href="user-registration.php" class="crs_yuo12 w-auto text-white theme-bg">
User Registration
</a><? } ?>
</li><? } ?>

</ul>
</div>
</div>

<div class="nav-menus-wrapper" style="transition-property: none;">


  <img src="assets/img/logo.png" class="logo-max-width110">
  <!-- <span class="header-fnt dis-t-v-n">Business Championz Community - 2025</span>
 -->


<ul class="nav-menu nav-menu-social align-to-right">

<!-- <a href="#" data-bs-toggle="modal" data-bs-target="#login" class="ft-bold"> -->
<? if($_SESSION['mobile'] !=''){ ?>
  
<li class="add-listing">
<? if($Pagename =='home.php'){?>
<a href="edit-profile.php?mobile=<?=$_SESSION['mobile']; ?>" >
Edit Profile
</a><? } else {?>
<a href="home.php?mobile=<?=$_SESSION['mobile']; ?>" >
Dashboard
</a> <? } ?>
</li>
<? } ?><?/*else { ?>
  <li>  
  <a href="user-login.php" class="ft-bold">
<i class="fas fa-sign-in-alt me-1 theme-cl"></i>Sign In
</a>
</li>
<? } ?> */?>



<? if($_SESSION['mobile'] !=''){ ?>
<li>
<a href="logout.php" class="color-red ft-bold">
<i class="color-red2 fas fa-sign-in-alt me-1 theme-cl"></i>Logout
</a>
</li>
<li class="brd-l">
<a href="#" class="ft-bold">
Hi <?=$rowname['name']; ?>,
</a>
</li>
<? }  

 else { ?>
  <li class="add-listing dis-f-v-n">
    <? if($Pagename == 'user-registration.php'){?>
<a href="user-login.php" >
<i class="fas fa-plus me-2"></i>User Login
</a>
<? }else { ?> 
<a href="user-registration.php" >
<i class="fas fa-plus me-2"></i>User Registration
</a><? } ?>
</li><? } ?> </ul>
</div>
</nav>
</div>
</div>

  
    <style type="text/css">
@media (max-width: 991px){
.dis-f-v-n{
      display: none !important;
    }
    .dis-f-v-b{
      display: block !important;
    }}
  @media (max-width: 767px){
    .dis-t-v-n{
      display: none !important;
    }
    .dis-t-v-b{
      display: block !important;
    }
    .nav-header {
    display: flex;
    align-items: center !important;
    position: absolute !important;
    float: right !important;
    right: 0 !important;
    top: 18px !important;
    width: unset !important;
  }
  .navigation-portrait .nav-header{
    right: 0 !important;
    top: 0 !important;
    position: unset !important;
  }
  .navigation-portrait {
    justify-content: center;
  }
}
@media only screen and (min-width: 767px) and (max-width: 991px){
  .nav-header {
    display: flex;
    align-items: center !important;
    position: absolute !important;
    float: right !important;
    right:-26 !important;
    top: 18px !important;
    width: unset !important;
  }
  .header-fnt {
    font-size: 19px !important;
   
}
}
@media only screen and (min-width: 992px) and (max-width: 1920px){
  .full-pc-none{
    display: none !important;
  }
}

  </style>
