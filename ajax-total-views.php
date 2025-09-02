<?
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$post_id = $_POST['id'];
$mobile = $_POST['user'];
$sel_views=mysqli_query($conn,"select * from post_view where post_id = '$post_id' order by id asc");

?>
<div class="comment-header py-2">
<div class="d-flex flex-wrap gap-4">

<h6 class="mb-0"><i class="far fa-eye post-view"></i>  <?=mysqli_num_rows($sel_views);?></h6>
</div>
                <button class="comments-close close-btn" onclick="closepopup(this);">&times;</button>
            </div>
<div class="p-3 comment-area">


<div id="setfocus">
<? 
if(mysqli_num_rows($sel_views)>>0){ 
$thum_num=6;
while($row_views = mysqli_fetch_array($sel_views)){  
$view_id=$row_views['id'];

$Mobile=$row_views['mobile'];
$select_user_name=mysqli_query($conn,"select * from registration where mobile='$Mobile' ");
$row_user_name=mysqli_fetch_array($select_user_name);
$UserName=$row_user_name['name'];
$Created_by=$row_user_name['id'];
$thum_num++;
if($thum_num==8){
$thum_num=1;
}
?>
<div class="align-items-center d-flex gap-3 mb-3 pb-1">
<div class="position-relative">
<a href="view-listing.php?id=<?=$Created_by;?>" target="_blank" class="text-dark">
<div class="thum-icon thum-bg-<?=$thum_num;?>"><? if($UserName!=''){ echo substr($UserName, 0, 1); } ?></div></a>
<? if($title=="like"){ ?>
<img src="assets/img/like.svg" width="20px" class="like-icon z-10">
<?}else{?>
    <div class="love-icon"><?=$reaction; ?></div>
    <?}?>
</div>
<div>
<a href="view-listing.php?id=<?=$Created_by;?>" target="_blank" class="text-dark">
<h6 class="fw-bold mb-1"><?=$UserName; ?></h6></a>
</div>
</div>

<? }} ?>
</div>
</div>
</div>
