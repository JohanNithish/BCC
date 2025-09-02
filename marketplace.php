<?php
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$user_mobile=$_SESSION['mobile'];
$user_id=$_SESSION['id'];
if($user_mobile==''){header("Location:user-login.php");}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');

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
<body onload="getPost();">

<? include "header-post.php"; ?>
 

<main class="container ms-sidebar">

    <? include "side-bar.php"; ?>

<div class="row">

  <!-- row -->

<div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-lg-3 mb-1">
<h2 class="ft-bold">Business Championz Community</h2>
</div>
</div>
<div class="row mob-rev">
  <div class="col-lg-9">
    <div class="row" id="output">

</div>
  </div>
  <div class="col-lg-3">
    <div class="bg-white rounded mb-4">                         
<div class="p-3">
  <div class="d-flex justify-content-between">
  <h4 class="ft-bold fs-lg ">Search</h4><div class="ssh-header">
<a href="marketplace.php" class="clear_all ft-medium text-muted">Clear All</a>
</div>
</div>
<div class="spectacledcoder-search-bar " id="searchbar">
        
        <input id="searchbarinput" class="spectacledcoder-search-bar-input w-100" onkeyup="getPost();" type="text" name="search" placeholder="Name, Company, etc..." />
        <!-- Search.. (Name, Company, Business...) -->
        <i class="fas fa-search" id="searchicon"></i>
    </div></div>
<div class="sidebar_header d-flex align-items-center justify-content-between px-4 py-2 br-bottom br-top">
<h6 class="ft-bold fs-lg mb-0">Category</h6>

</div>

<!-- Find New Property -->
<div class="sidebar-widgets  miz_show" id="search_open" data-bs-parent="#search_open">
<div class="search-inner">

<div class="side-filter-box">
<div class="side-filter-box-body">

<!-- Suggested -->
<div class="inner_widget_link pt-0">

<ul class="no-ul-list filter-list">
<input type="hidden" id="CategoryFilter" name="CategoryFilter">

<?  $select_menu=mysqli_query($conn,"select * from  category order by id asc "); 

if(mysqli_num_rows($select_menu)>>0){ 

$SNo = 0;
while($row_menu=mysqli_fetch_array($select_menu))
{ 
$SNo = $SNo + 1; 
$menu_id=$row_menu['id'];
$menu_name=$row_menu['category_name'];

?>

<li>
<input  class="checkbox-custom" name="open" value="<?=$menu_name; ?>" id="Category<?=$SNo; ?>" onclick="getfilter(this.value, 'Category<?=$SNo?>')" type="checkbox">
<label for="Category<?=$SNo; ?>" class="checkbox-custom-label"><?=$menu_name; ?></label>
</li>
<? } } ?>

</ul>
</div>


</div>
</div>

</div>                          
</div>
</div>
  </div>
</div>

</div>



</main>

<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/SmoothScroll.js"></script>
<script>
function getfilter(values, cate_filter){

var CategoryFilter = $('#CategoryFilter').val();

if($('#'+cate_filter+'').is(":checked")){

$("#CategoryFilter").val(CategoryFilter + '"' + values+'"'+',');
getPost();     
}
else{ 

var res = CategoryFilter.replace('"' +values+'"'+',', "");
$("#CategoryFilter").val(res);  
getPost();  
} 
}

function getPost(){
var CategoryFilter = $('#CategoryFilter').val();
var NameMobile = $('#searchbarinput').val();

$.ajax({
url: "business-filter.php", 
type: "POST",
data: "subqry=<?=$Subqury2; ?>&CategoryFilter="+CategoryFilter+"&NameMobile="+NameMobile+"&act=cart_index",
success: function(result){
$("#output").html(result);
}}); 
}

</script>

</body>
</html>