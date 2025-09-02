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
$comment = $_POST['comment'];
$insert_comment=mysqli_query($conn,"insert into comment set post_id='$post_id', mobile='$user', comment='$comment', status='1',  created_datetime = '$currentTime' ");
$comment_id = $conn->insert_id;
$select_user_name=mysqli_query($conn,"select * from registration where mobile='$mobile' ");
$row_user_name=mysqli_fetch_array($select_user_name);
$UserName=$row_user_name['name'];

$total_comment=mysqli_query($conn,"select * from comment where post_id='$post_id' ");
?>
<div class="d-flex flex-wrap align-items-center gap-2 comment-delete">
<div class="comment-contact d-flex gap-3">
<div>
<div class="thum-icon theme-bg"><? if($UserName!=''){ echo substr($UserName, 0, 1); } ?></div>
</div>
<div>
<h6 class="fw-bold"><?=$UserName;?></h6>
<p class="mb-0"><?=$comment;?></p>
</div>
</div>
<div class="mb-1 position-relative">
    <button type="button" class="btn-none delete-cmd" onclick="deletepopup(this);">
        <i class="fas fa-ellipsis-h"></i>
    </button>
    <div class="delete-list text-center" style="display: none;">
       
        <button type="button" onclick="getdeleted(<?=$comment_id;?>,this);" class="btn-danger confirmDelete btn-none">
            <i class="fas fa-trash"></i>
        </button>
    </div>
</div>
</div>
<script >
	
$('#total-comment<?=$post_id;?>').html("<?=mysqli_num_rows($total_comment);?> comments");  
</script>