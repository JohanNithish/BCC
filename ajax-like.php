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
$reaction = $_POST['like'];

$select_reaction=mysqli_query($conn,"select * from likes where post_id='$post_id' and mobile='$mobile' ");
$row_reaction=mysqli_fetch_array($select_reaction);
$old_reaction=$row_reaction['reaction'];

if($reaction=="like"){
$like_icon="<i class=\"fas fa-thumbs-up scale-animate\" id=\"like-icon-".$post_id."\"></i> ".$reaction;
$like_clr="like-clr"; 
$Title='like';
}
elseif($reaction=="❤️"){
$like_icon="<div class=\"d-flex flex-wrap gap-1\"><div class=\"content-wid heart-animate\">".$reaction."</div>love</div> ";
$like_clr="text-danger"; 
$Title='love';
}
if($reaction==$old_reaction){
$like_icon="<i class=\"far fa-thumbs-up shake-animate\" id=\"like-icon-".$post_id."\"></i> Like";
$like_clr="";  
}

if (mysqli_num_rows($select_reaction)==0){
$insert_like=mysqli_query($conn,"insert into likes set post_id='$post_id', title='$Title', mobile='$mobile', reaction='$reaction', status='1',  created_datetime = '$currentTime' ");
}
if(mysqli_num_rows($select_reaction)>>0 && $old_reaction==$reaction){
$deletelikes = mysqli_query($conn,"delete from likes where post_id='$post_id' and mobile='$mobile' ");
}
elseif(mysqli_num_rows($select_reaction)>>0 && $old_reaction!=$reaction){
$update_like=mysqli_query($conn,"update likes set reaction='$reaction', title='$Title', modify_datetime = '$currentTime' where post_id='$post_id' and mobile='$mobile'");
}

$select_like=mysqli_query($conn,"SELECT count(id) as totallikes, reaction FROM likes WHERE post_id = '$post_id' group by title ORDER BY reaction = 'like' DESC, reaction ASC");
if(mysqli_num_rows($select_like)>>0){
?>
<?
$SNo =0;
$totallikes = 0;
while($row_likes=mysqli_fetch_array($select_like)){ 
$totallikes =$row_likes['totallikes']+$totallikes;
$SNo=$SNo+1;
if($row_likes['reaction'] == 'like'){
?>
<img src="assets/img/like.svg" width="24px" class="position-relative z-10 bdr-white">   
<? }else{ ?>
<div class="<? if($SNo =='1'){ echo "z-10"; }else{ echo "mleft-8 reaction-icon-".$SNo; } ?>"><?=$row_likes['reaction'];?></div>
<? } } ?>
<div class="mb-0" id="like-count<?=$post_id;?>"><?=$totallikes;?></div>
<?}?>
<script type="text/javascript">
$("#like-btn-<?=$post_id;?>").html('<?=$like_icon;?>');
$("#like-btn-<?=$post_id;?>").removeClass();
$("#like-btn-<?=$post_id;?>").addClass("text-capitalize reaction-button btn-none <?=$like_clr;?>");
</script>