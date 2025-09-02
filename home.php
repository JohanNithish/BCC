<?php
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);
$user_mobile=$_SESSION['mobile'];
$user_id=$_SESSION['id'];
$act = $_GET['act'];
if($act=='points'){
$_SESSION['points']=1;
header("Location:home.php");
}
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
</head>
<body onload="getPost(0);">

   <? include "header-post.php";

$profile_percentage=$row_user_name['profile_percentage'];
if($profile_percentage<=69){
$progress_clr="progress-red";
}elseif($profile_percentage<=89){
$progress_clr="progress-yellow";
}else{
$progress_clr="progress-green";
}


    ?>

    <main class="container">
    <? include "side-bar.php"; ?>


        <section class="main-feed">


            <div class="create-post">
                <div class="post-input justify-content-between border-bottom-0">
                   <div class="spectacledcoder-search-bar w-50 text-center  <?=$class_var;?>" id="searchbar" >
        
        <input id="searchbarinput" class="spectacledcoder-search-bar-input" onkeyup="getPost(0);" type="text" name="search" placeholder="Search..">
        <i class="fas fa-search" id="searchicon"></i>
    </div>              <a class="post-action color-000 mob-fs-12" href="edit-profile.php">
                        <div class="<?=$progress_clr; ?> progress-dot pulse-effect"></div>
Profile Strength <?=$profile_percentage; ?>%
                    </a>  </div>
                
            </div>



            <!-- <div class="create-post">
                <div class="post-input">
                   <div class="spectacledcoder-search-bar w-100 text-center <?=$class_var;?>" id="searchbar">
        
        <input id="searchbarinput" class="spectacledcoder-search-bar-input" onkeyup="getPost(0);" type="text" name="search" placeholder="Search.." />
        <i class="fas fa-search" id="searchicon"></i>
    </div>                </div>
                <div class="post-actions">
                    <a class="post-action color-000" href="edit-profile.php">
                        <div class="<?=$progress_clr; ?> progress-dot pulse-effect"></div>
Profile Strength <?=$profile_percentage; ?>%
                    </a>
                    <div class="post-action">
                        
                    </div>
                </div>
            </div> -->

            <div  id="post-content"></div>

        </section>

       
    </main>
    

<!-- popup area starts-->
<div class="comment-popup">
<div class="comment-container ">
<div id="comment-output">
</div>
</div>
</div>
<!-- popup area ends -->
<? include "bottom-include.php"; ?>
<script src="assets/js/jquery.min.js"></script>
<script src="adminln/assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/SmoothScroll.js"></script>
<script src="assets/js/swiper-bundle.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/script.js"></script>

<script>

function getTotallikes(id,user){
$('body').addClass('no-scroll');
$('.comment-popup').fadeIn(200);
$('.comment-container').addClass('slide-up like-up');
$.ajax({
url: "ajax-total-like.php", 
type: "POST",
data: "id="+id+"&user="+user,
success: function(result){
$("#comment-output").html(result);
}});
}

function getTotalviews(id,user){
$('body').addClass('no-scroll');
$('.comment-popup').fadeIn(200);
$('.comment-container').addClass('slide-up like-up');
$.ajax({
url: "ajax-total-views.php", 
type: "POST",
data: "id="+id+"&user="+user,
success: function(result){
$("#comment-output").html(result);
}});
}

function getdeleted(id,self) {
if(confirm('Are you sure want to delete this?')) {
remove_area= $(self).closest('.comment-delete');
$.ajax({
url: "ajax-delete.php", 
type: "POST",
data: "id="+id,
success: function(result){
remove_area.remove();
}});
}
} 

function getPost(limit) {
search=$('#searchbarinput').val();
$.ajax({
url: "ajax-post.php", 
type: "POST",
data: "limit="+limit+"&search="+search,
success: function(result){

$("#load_more").remove();
if(limit=="0"){
$("#post-content").html(result);
}else{
$("#post-content").append(result);   
}

fnthover();
}});

} 


$(document).on("click", ".toggle-btn", function () {
const postContent = $(this).closest(".post-content");
const truncated = postContent.find(".content-post.truncated");
const full = postContent.find(".content-post.full");
if (truncated.is(":visible")) {
truncated.hide();
full.show();
$(this).text("See less");
} else {
full.hide();
truncated.show();
$(this).text("See more");
}
});


function getlike(val,id,user) {
$.ajax({
url: "ajax-like.php", 
type: "POST",
data: "id="+id+"&user="+user+"&like="+val,
success: function(result){
$("#like-none-"+id).html(result);
}});
}

function getcomments(id,user_num) {
$('body').addClass('no-scroll');
$('.comment-popup').fadeIn(200);
$('.comment-container').addClass('slide-up');
$('.comment-input').first().focus();
$.ajax({
url: "ajax-comments.php", 
type: "POST",
data: "id="+id+"&user_num="+user_num,
success: function(result){
$("#comment-output").html(result);
$('#setfocus').attr('tabindex', '1').focus();
}});

}
function getinsert(id,user) {
comments = $('#comment-text').val();
if(comments != ''){
$.ajax({
url: "ajax-insert.php", 
type: "POST",
data: "id="+id+"&user="+user+"&comment="+comments,
success: function(result){
$("#new-comment").append(result);
$('#comment-text').val("");
$('#new-comment').attr('tabindex', '1').focus();
}});
}
}  
function closepopup(e) {
if (e.target === e.currentTarget) { 
$('body').removeClass('no-scroll');
$(".comment-container").addClass("slide-down");
$('.comment-popup').fadeOut(200);
setTimeout(function () {$('.comment-container').removeClass('slide-up slide-down like-up');}, 200);
}
}
$('.comment-popup').click(function(e) {
if (e.target === this) {
$('body').removeClass('no-scroll');
$(".comment-container").addClass("slide-down");
$('.comment-popup').fadeOut(200);
setTimeout(function () {$('.comment-container').removeClass('slide-up slide-down like-up');}, 200);
}
});

function deletepopup(self) {
const dropdown = $(self).siblings('.delete-list');
$('.delete-list').not(dropdown).hide();
dropdown.toggle();
}


function togglePopup() {
            const popup = document.getElementById('commentPopup');
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
        }


    </script>

  
<script>


function fnthover(){
const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

if (!isMobile) {
$(".post-action").hover(
function () {
$(this).find(".reactions-box").stop(true, true).fadeIn();
},
function () {
$(this).find(".reactions-box").stop(true, true).fadeOut();
}
);
$(".reaction-wrapper").on("click", ".reaction-icon", function () {
$(this).closest(".reactions-box").hide();
});
} else {
$(".reaction-wrapper svg").on("click", function () {
$(this).closest(".post-action").find(".reactions-box").stop(true, true).fadeToggle();
});
$(".reaction-icon").on("click", function () {
$(this).closest(".reactions-box").hide();
});

}
}

</script>
</body>
</html>