<?php
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$user_mobile=$_SESSION['mobile'];
$user_id=$_SESSION['id'];
$ID=$_GET['id'];
if($user_mobile==''){header("Location:user-login.php");}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');


$select_list=mysqli_query($conn,"select * from registration where id = '$ID'  ");
$rows_R=mysqli_fetch_array($select_list);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$formattedNameS = ucwords(strtolower($name.' '.$lname));
$formattedcompany_name = ucwords(strtolower($company_name));
$Profile_picture=$rows_R['profile_picture'];
$Regist_Mobile=$rows_R['mobile'];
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
<body >

<? include "header-post.php"; ?>
 

<main class="container ms-sidebar">
    <? include "side-bar.php"; ?>
<div class="text-end mb-3">
  <a href="marketplace.php" class="btn btn-danger text-white ft-medium rounded px-3" >Back</a>
</div>
<div class="row">

<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12">

<div class="d-block mb-2 d-flex justify-content-center">

<div class="jbd-01-thumb" style="width: 80%;">
<img src="adminln/uploads/company-images/<?=$company_logo; ?>" class="img-fluid" width="120" alt="" style="margin: 0 auto;display: block;margin-bottom:10px"/>
<h4 class="mb-1 ft-medium fs-lg text-center" style="    text-decoration: underline;"><?=$formattedcompany_name; ?></h4>
</div>

</div>

<div class="d-block mb-2">
<div class="svd-01 d-flex align-items-center">

<div class="jbd-01-caption">

<div class="jbd-list mb-2">
<span class="pad-left0 px-2 py-1 rounded theme-cl  me-2 ft-16"><?if($category_name!=''){?><span class="listing-title">Category</span> -  <?=$category_name; ?><?} if($speciality!=''){?><br> <span class="listing-title">Speciality</span> -  <?=$speciality; ?></span><?}?>

</div>
</div>
</div>
</div>
 
<div class="rounded mb-4">
<div class="jbd-01">
<?if($about_business!=''){?>
<div class="jbd-details mb-4">
<h5 class="ft-medium fs-md ft-21">About Business</h5>
<p class="text-dark ft-16"><?=$about_business; ?></p>
</div>
<?}if($business_keywords!=''){?>
<div class="jbd-details mb-4">
<h5 class="ft-medium fs-md ft-21">Business Keywords</h5>
<p class="text-dark ft-16"><?=$business_keywords; ?></p>
</div>
<?}?>
<div class="jbd-details mb-3">

<div class="jb-apply-form bg-white rounded py-4 px-4 border mb-4" style="border: 0 !important;">
  <h5 class="ft-21 ft-900">Contact us:</h5>
<div class="uli-list-info">
<ul>
<li>
<div class="list-uiyt">
<div class="list-iobk bg-unset"><i class="fas fa-globe"></i></div>
<div class="list-uiyt-capt"><h5>Website</h5><p><a href="<?=$website; ?>" target="_blank" class="text-dark"><? if($website!=''){echo $website; }else{echo "-";}?></a></p></div>
</div>
</li>
<li>
<div class="list-uiyt">
<div class="list-iobk bg-unset"><i class="fas fa-map-marker-alt"></i></div>
<div class="list-uiyt-capt"><h5>Get Directions</h5><p class="text-dark"><? $full_address = "";
if ($street1 != '') {
$full_address.= $street1;
}
if ($street2 != '') {
$full_address.= ', '.$street2;
}
if ($city != '') {
$full_address.= '<br>' . $city;
}
if ($state != '') {
$full_address.= ', ' . $state;
}
if ($pincode != '') {
$full_address.= ' - ' . $pincode;
}
if($full_address!=''){ echo $full_address; }else{echo "-";}?></p></div>
</div>
</li>
<? if($fb!='' || $insta!='' || $youtube!='' || $linkedin!='' || $twitter!=''){?>
<li>
<div class="list-uiyt">

<div class="list-uiyt-capt"><h5>Social Connects</h5>
<div class="item-card9-desc mb-2 mt-1 ft-21 mtb-15 d-flex gap-2 flex-wrap" style="    margin-top: 15px !important;"> 
<?if($fb!=''){?>
<span class="mr-4 text-dark mr-5 pe-0 span-typ br-0"><a href="<?=$fb; ?>" target="_blank"><i class="fab fa-facebook-f social-icon bg-fb fb-pad" aria-hidden="true"></i></a> </span> 
<?} if($insta!=''){?>
<span class="mr-4 text-dark mr-5 pe-0  span-typ br-0"><a href="<?=$insta; ?>" target="_blank"><i class="fab fa-instagram social-icon bg-insta fb-pad" aria-hidden="true"></i></a> </span>
<?} if($youtube!=''){?>
<span class="mr-4 text-dark mr-5 pe-0 span-typ br-0"><a href="<?=$youtube; ?>" target="_blank"><i class="fab fa-youtube social-icon bg-youtube you-pad" aria-hidden="true"></i></a> </span>
<?} if($linkedin!=''){?>
<span class="mr-4 text-dark mr-5 pe-0 span-typ br-0"><a href="<?=$linkedin; ?>" target="_blank"><i class="fab fa-linkedin social-icon bg-linkedinn fb-pad" aria-hidden="true"></i></a> </span>
<?} if($twitter!=''){?>
<span class="mr-4 text-dark mr-5 pe-0 span-typ br-0">
	<a href="<?=$twitter; ?>" target="_blank">
<svg x="0px" y="0px" width="38" height="33" viewBox="-12 0 80 50" fill="#fff" class="bg-dark">
<path d="M 5.9199219 6 L 20.582031 27.375 L 6.2304688 44 L 9.4101562 44 L 21.986328 29.421875 L 31.986328 44 L 44 44 L 28.681641 21.669922 L 42.199219 6 L 39.029297 6 L 27.275391 19.617188 L 17.933594 6 L 5.9199219 6 z M 9.7167969 8 L 16.880859 8 L 40.203125 42 L 33.039062 42 L 9.7167969 8 z"></path>
</svg>
</a>
</span><?}?>
</div></div>
</div>
</li>
<?}?>



</ul>
</div>
</div>
</div>



</div>

</div>

</div>

<!-- Sidebar -->
<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
<!-- Author Box -->
<div class="jb-apply-form bg-white rounded py-4 px-4 border mb-4">

<div class="Goodup-agent-blocks">
<div class="Goodup-agent-thumb">
	<? if($Profile_picture !=''){ ?>
	<img src="adminln/uploads/profile-images/<?=$Profile_picture; ?>" width="90" class="img-fluid circle" alt=""><? } else { ?><img src="assets/img/user-icon.jpg" width="90" class="img-fluid circle" alt=""> <? }
?>
</div>
<div class="Goodup-agent-caption">
<h4 class="ft-medium mb-0"><?=$formattedNameS; ?></h4>
<? if($city!=''){ ?>
<span class="agd-location"><i class="fas fa-map-marker-alt me-1"></i> <?=$city; ?></span><br>
<?}?>
</div>
<div class="clearfix"></div>
</div>


</div>

<!-- Business Inof -->
<div class="jb-apply-form bg-white rounded py-4 px-4 border mb-4">
<div class="uli-list-info">
<ul>
<h5 class="ft-medium fs-md ft-21">Personal Info</h5>
<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">Mobile</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><?=$Regist_Mobile; ?></p></div>
</div>
</li>
<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">Email</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><?=$email; ?></p></div>
</div>
</li>

<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">DOB</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><? if($dob !='0000-00-00'){?><?=date('d-M-Y', strtotime($dob)); ?><? } else { echo "-"; } ?></p></div>
</div>
</li>

<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">Address</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><?=$residential_address; ?></p></div>
</div>
</li>

<? if($spouse !=''){ $spouse =$spouse; } else{ $spouse ='-'; } ?>
<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">Spouse</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><?=$spouse; ?></p></div>
</div>
</li>
<? if($wedding_date !='' && $wedding_date !='0000-00-00'){ $wedding_date =date('d-M-Y', strtotime($wedding_date)); } else{ $wedding_date ='-'; } ?>
<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">Wedding Date</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><?=$wedding_date; ?></p></div>
</div>
</li>
<? if($childern1 !=''){ $childern1 =$childern1; } else{ $childern1 ='-'; } ?>
<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">Children 1</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><?=$childern1; ?></p></div>
</div>
</li>

<? if($childern2 !=''){ $childern2 =$childern2; } else{ $childern2 ='-'; } ?>
<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">Children 2</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><?=$childern2; ?></p></div>
</div>
</li>

<? if($childern3 !=''){ $childern3 =$childern3; } else{ $childern3 ='-'; } ?>
<li>
<div class="list-uiyt">
<div class="listdetail"><h5 class="ft-16 mb-0">Children 3</h5></div>
<div class="list-uiyt-capt"><p class="text-dark mb-0"><?=$childern3; ?></p></div>
</div>
</li>

</ul>
</div>
</div>

</div>

</div>


<? if($image1 !='' || $image2 !='' || $image3 !='' || $image4 !='' || $image5 !=''){?>
<section class="space min pt-0">

<div class="row justify-content-center">
<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
<div class="sec_title position-relative txt-left mb-3">
<h6 class="theme-cl mb-0"></h6>
<h5 class="ft-medium fs-md ft-21 text-dark">Business Images</h5>
</div>
</div>
</div>

<!-- row -->
<div class="row justify-content-center img-popup">

   
    
<!-- Single -->
<? if($image1 !=''){?>
<div class="col-xl-300 col-lg-4 col-md-6 col-sm-12">
<div class="Goodup-grid-wrap">
<div class="Goodup-grid-upper">

<div class="Goodup-grid-thumb">
   <a class="example-image-link" href="adminln/uploads/business-images/<?=$image1; ?>" data-lightbox="example-1"><img class="example-image" src="adminln/uploads/business-images/<?=$image1; ?>" alt="image-1" /></a>
</div>

</div>

</div>
</div><? } ?>
<? if($image2 !=''){?>
<div class="col-xl-300 col-lg-4 col-md-6 col-sm-12">
<div class="Goodup-grid-wrap">
<div class="Goodup-grid-upper">

<div class="Goodup-grid-thumb">
<a class="example-image-link" href="adminln/uploads/business-images/<?=$image2; ?>" data-lightbox="example-1"><img class="example-image" src="adminln/uploads/business-images/<?=$image2; ?>" alt="image-1" /></a>
</div>

</div>

</div>
</div>
<? } ?>
<? if($image3 !=''){?>
<div class="col-xl-300 col-lg-4 col-md-6 col-sm-12">
<div class="Goodup-grid-wrap">
<div class="Goodup-grid-upper">

<div class="Goodup-grid-thumb">
<a class="example-image-link" href="adminln/uploads/business-images/<?=$image3; ?>" data-lightbox="example-1"><img class="example-image" src="adminln/uploads/business-images/<?=$image3; ?>" alt="image-1" /></a>
</div>

</div>

</div>
</div>
<? } ?>
<? if($image4 !=''){?>
<div class="col-xl-300 col-lg-4 col-md-6 col-sm-12">
<div class="Goodup-grid-wrap">
<div class="Goodup-grid-upper">

<div class="Goodup-grid-thumb">
<a class="example-image-link" href="adminln/uploads/business-images/<?=$image4; ?>" data-lightbox="example-1"><img class="example-image" src="adminln/uploads/business-images/<?=$image4; ?>" alt="image-1" /></a>
</div>

</div>

</div>
</div>
<? } ?>
<? if($image5 !=''){?>
<div class="col-xl-300 col-lg-4 col-md-6 col-sm-12">
<div class="Goodup-grid-wrap">
<div class="Goodup-grid-upper">

<div class="Goodup-grid-thumb">
<a class="example-image-link" href="adminln/uploads/business-images/<?=$image5; ?>" data-lightbox="example-1"><img class="example-image" src="adminln/uploads/business-images/<?=$image5; ?>" alt="image-1" /></a>
</div>

</div>

</div>
</div>
<? } ?>

</div>

</section>
<?}?>

</div>



</main>

<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/SmoothScroll.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>
<script>
$('.img-popup').magnificPopup({
    delegate: 'a',
    type: 'image',
    gallery:{
        enabled:true
    }
});
</script>

</body>
</html>