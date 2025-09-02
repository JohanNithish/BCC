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
$sel_likes=mysqli_query($conn,"select * from likes where post_id = '$post_id' order by id asc");
$sel_tot_likes=mysqli_query($conn,"select sum(case when reaction = 'like' then 1 else 0 end) as total_likes, sum(case when reaction = '❤️' then 1 else 0 end) as total_hearts from likes where post_id = '$post_id'");
$row_tot_likes = mysqli_fetch_array($sel_tot_likes);
?>
<div class="comment-header py-2">
<div class="d-flex flex-wrap gap-4">
<?if($row_tot_likes['total_likes']>>0){?><h6 class="mb-0 like-clr"><img src="assets/img/like.svg" width="20px">  <?=$row_tot_likes['total_likes'];?></h6>
<?}if($row_tot_likes['total_hearts']>>0){?><h6 class="mb-0 text-danger">❤️  <?=$row_tot_likes['total_hearts'];?></h6><?}?>
<h6 class="mb-0"><b><?=mysqli_num_rows($sel_likes);?></b> Reactions</h6>
</div>
                <button class="comments-close close-btn" onclick="closepopup(this);">&times;</button>
            </div>
<div class="p-3 comment-area">


<div id="setfocus">
<? 
if(mysqli_num_rows($sel_likes)>>0){ 
$thum_num=6;
while($row_likes = mysqli_fetch_array($sel_likes)){  
$likes_id=$row_likes['id'];
$reaction=$row_likes['reaction'];
$title=$row_likes['title'];
$Mobile=$row_likes['mobile'];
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
