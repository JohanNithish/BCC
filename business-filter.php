<?
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include "global-functions.php";
extract($_REQUEST);
$Subqury2 = $_POST['subqry'];
$user_mobile=$_SESSION['mobile'];
$CategoryFilter = $_POST['CategoryFilter'];
$CategoryFilter_ID = chop($CategoryFilter,",");
$search = $_POST['NameMobile'];
if($CategoryFilter_ID !=''){
$SubQry_Filter .=" and category_name IN ($CategoryFilter_ID)";
}
if($search !=''){
$subqry="and (name LIKE '%$search%' or lname LIKE '%$search%' or company_name LIKE '%$search%' or city LIKE '%$search%'  or mobile LIKE '%$search%' or speciality LIKE '%$search%' or email LIKE '%$search%' or about_business LIKE '%$search%' or business_keywords LIKE '%$search%'  or state LIKE '%$search%' or website LIKE '%$search%' or category_name LIKE '%$search%')";
}
?>



<?  $sel_values=mysqli_query($conn,"select * from registration where 1=1 and is_active=1 $subqry $subqry1 $SubQry_Filter order by id desc"); 
if(mysqli_num_rows($sel_values)>>0){ 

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

$speciality=$rows_values['speciality'];
$title=$rows_values['title'];
$email=$rows_values['email'];
$mobile=$rows_values['mobile'];

$street1=$rows_values['street1'];
$street2=$rows_values['street2'];
$city=$rows_values['city'];
$state=$rows_values['state'];
$website=$rows_values['website'];
$about_business=$rows_values['about_business'];
$landmark=$rows_values['landmark'];
$pincode=$rows_values['pincode'];
$is_active=$rows_values['is_active'];
$membership_type=$rows_values['membership_type'];
$Profile_picture =$rows_values['profile_picture'];
$profile_percentage=$rows_values['profile_percentage'];
if($Profile_picture!=''){
$Profile="adminln/uploads/profile-images/".$Profile_picture;
}else{
$Profile="assets/img/user-icon.jpg";
} 
$formattedName = ucwords(strtolower($rows_values['name'].' '.$rows_values['lname']));
$formattedcompany_name = ucwords(strtolower($company_name));
if($profile_percentage>25){
$link="view-listing.php?id=".$user_id;
}else{
$link="javascript:void(0);";
}
?>
<div class="col-lg-6 mb-3">
<div class="vrt-list-wrap">
<div class="vrt-list-wrap-head p-0">
  <div class="d-flex gap-3 align-items-center w-100">
<div class="ps-3 pt-3">
<a href="<?=$link;?>" class="d14ixh">
<img src="<?=$Profile;?>" width="80px" alt="">
</a>
</div>

<div>
<? if($company_name !=''){ ?><a href="<?=$link;?>"><h4 class="mt-3 mb-1 fs-4 ft-medium fw-bold"><?=$formattedcompany_name;?></h4></a><?}?>

<h4 class="mb-0 lh-1 ft-medium">
<a href="<?=$link;?>" class="text-dark fs-5 "><?=$formattedName;?></a>
<a href="tel:<?=$mobile;?>" class="theme-cl fs-14"> - <?=$mobile;?></a>
</h4>
</div>

</div>
</div>

<div class="vrt-list-content col-md-12 flexunst wdths-100">
    <div class="box">
<? if($category_name!='' || $speciality !=''){?>
<div class="vrt-list-sts">
<p class="vrt-qgunke mar-5 ft-16">
  <span class=" text-underline ft-bold theme-cl fts-16 mr-10"><?=$category_name; ?></span>
<? if($speciality !=''){ ?><br><span class="ft-bold theme-cl fts-16  mr-5 br-0"><?=$speciality; ?> </span><? } ?>
</p>
</div><?}?>
<div class="item-card9-desc mb-2 mt-1 ft-15 "> 

<span class="mr-4 text-dark mr-2 brdunst <? if($website ==''){  echo "brd-rghtunset"; } ?> "><i class="fas fa-envelope mr-2 " aria-hidden="true"></i> <?=$email;?></span> <br>
<? if($website !=''){  ?>
<span class="mr-4 text-dark mr-10  br-0 ds-block mtm-10"><i class="fas fa-globe mr-5 " aria-hidden="true"></i><a href="https://<?=$website; ?>" target="_blank" class="text-dark"><?=$website; ?></a></span> <? } ?>
 </div>

<? if($about_business !=''){ ?>
<div class="vrt-list-desc">
<p class="vrt-qgunke text-dark "><span class="blogwordswrp"><?=$about_business; ?></span></p>
</div><? } ?>

<? if($rows_values['fb'] !='' || $rows_values['insta'] !='' || $rows_values['youtube'] !='' || $rows_values['linkedin'] !='' || $rows_values['twitter'] !=''){ ?>
<div class="item-card9-desc mb-2 mt-1 ft-10 mtb-15">
<? if($rows_values['fb'] !='') { ?>
 <span class="mr-4 text-dark mr-5 span-typ br-0"><a href="<?=$rows_values['fb']; ?>" target="_blank"><i class="fab fa-facebook-f social-icon bg-fb" aria-hidden="true"></i></a> </span> <? } if($rows_values['insta'] !='') { ?>
<span class="mr-4 text-dark mr-5 span-typ br-0"><a href="<?=$rows_values['insta']; ?>" target="_blank"><i class="fab fa-instagram social-icon bg-insta" aria-hidden="true"></i></a> </span> <? } if($rows_values['youtube'] !='') { ?>
<span class="mr-4 text-dark mr-5 span-typ br-0"><a href="<?=$rows_values['youtube']; ?>" target="_blank"><i class="fab fa-youtube social-icon bg-youtube" aria-hidden="true"></i></a> </span><? } if($rows_values['linkedin'] !='') { ?>
<span class="mr-4 text-dark mr-5 span-typ br-0"><a href="<?=$rows_values['linkedin']; ?>" target="_blank"><i class="fab fa-linkedin social-icon bg-linkedinn" aria-hidden="true"></i></a> </span>
<? } if($rows_values['twitter'] !='') { ?>
<span class="mr-4 text-dark mr-5 span-typ br-0"><a href="<?=$rows_values['twitter']; ?>" target="_blank">
<svg x="0px" y="0px" width="30" height="30" viewBox="-12 0 80 50" fill="#fff" class="bg-dark">
<path d="M 5.9199219 6 L 20.582031 27.375 L 6.2304688 44 L 9.4101562 44 L 21.986328 29.421875 L 31.986328 44 L 44 44 L 28.681641 21.669922 L 42.199219 6 L 39.029297 6 L 27.275391 19.617188 L 17.933594 6 L 5.9199219 6 z M 9.7167969 8 L 16.880859 8 L 40.203125 42 L 33.039062 42 L 9.7167969 8 z"></path>
</svg>
  </a> </span> <? } ?>
</div><? }  ?>

</div>


</div>


<div class="vrt-list-features mt-2 mb-2 viewbtn">
<ul class="bg-060b4c">
<li class="w-32 "><a href="<?=$link;?>" class="listingbtn text-light"><i class="fas fa-eye mr-5" aria-hidden="true"></i> Profile</a></li>
<li class="w-32"><a href="tel:<?=$mobile; ?>" class="listingbtn text-light"><i class="fas fa-phone-alt mr-5 " aria-hidden="true"></i> Call </a></li>
<li class="w-32"><a <? if($rows_values['google_location']!=''){ echo "href=\"".$rows_values['google_location']."\"  target=\"_blank\" ";}else{echo "href=\"javascript:void(0);\"";} ?> class="listingbtn text-light br-0"><i class="fas fa-map-marker-alt mr-5" aria-hidden="true"></i> Location</a></li>
</ul>
</div>
</div>
</div>
<? } } else{ echo "<p class='ft-medium mb-3'>No Records found!!!!</p>"; } ?>

<!-- row -->
