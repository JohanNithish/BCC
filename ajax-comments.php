<?
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$post_id = $_POST['id'];
$mobile = $_POST['user_num'];
$sel_post=mysqli_query($conn,"select * from post where id = '$post_id' order by id asc"); 
$row_post = mysqli_fetch_array($sel_post); 
foreach($row_post as $K1=>$V1) $$K1 = $V1;

if($published_by == ''){
$Sel_published = mysqli_query($conn,"select * from registration where id='$created_by'");
$row_published=mysqli_fetch_array($Sel_published);
$PublishedUser = $row_published['name'];
$ProfilePic = $row_published['profile_picture'];
}else{
$PublishedUser = $published_by;
}
$datetime1 = new DateTime($created_datetime);
$datetime2 = new DateTime(); 
$interval = $datetime1->diff($datetime2);
if ($interval->y > 0) {
    $post_time= $interval->y . ' year' . ($interval->y > 1 ? 's' : '') . ' ago';
} elseif ($interval->m > 0) {
    $post_time= $interval->m . ' month' . ($interval->m > 1 ? 's' : '') . ' ago';
} elseif ($interval->d > 0) {
    $post_time= $interval->d . ' day' . ($interval->d > 1 ? 's' : '') . ' ago';
} elseif ($interval->h > 0) {
    $post_time= $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
} elseif ($interval->i > 0) {
    $post_time= $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
} else {
    $post_time= 'Just now';
}
?>
<div class="comment-header">
                <h5 class="mb-0">Comments</h5>
                <button class="comments-close close-btn" onclick="closepopup(this);">&times;</button>
            </div>
 <div class="comment-area">
<div class="post">
<div class="post-header">
                    <div class=""><? if($published_by=='Team BCC' || $published_by=='Admin'){ echo "<img src=\"assets/img/logo.png\" width=\"36px\">"; }else{ 
if($ProfilePic !=''){
echo "<a href=\"view-listing.php?id=$created_by\"  target=\"_blank\"><img src=\"adminln/uploads/profile-images/".$ProfilePic."\" width=\"36px\"></a>";
}else{
?>
<div class="thum-icon thum-bg-1"><? if($PublishedUser!=''){ echo substr($PublishedUser, 0, 1); } ?></div>
<?
} }?></div>
                    <div class="lh-14 w-100">
                        <div class="fw-bold" ><? if($created_by!='0'){ ?>
<a href="view-listing.php?id=<?=$created_by;?>" target="_blank" class="text-dark">
<div class="fw-bold" ><?=$PublishedUser;?></div></a>
<?}else{?>
<div class="fw-bold" ><?=$PublishedUser;?></div>
<?}?></div>
                        <div class="post-time"><?=$post_time;?></div>
                    </div>
                </div>
                <h6 class="fw-bold" ><?=$title;?></h6>
<div class="post-content">
<? $totalLength = strlen($content);
if ($totalLength > 100) {
    $truncatedText = substr($content, 0, 100);
    $lastSpace = strrpos($truncatedText, ' ');
    if ($lastSpace !== false) {
        $truncatedText = substr($truncatedText, 0, $lastSpace) . '...';
    } else {
        $truncatedText .= '...';
    }
$dom = new DOMDocument();
$dom->loadHTML($truncatedText, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    echo '<div class="content-post truncated">'. $dom->saveHTML() .'</div>
        <div class="content-post full" style="display: none;">' . $content . '</div>
        <button class="toggle-btn">See more</button>';
} else {
    echo '<div class="content-post full">' . $content . '</div>';
}?>
<? if ($type=="Image"){?>
<div class="popup-slider">
<div class="swiper ">
<div class="swiper-wrapper ">
<?if($image1!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image1; ?>" alt="Post image"></div>
</div>
<? } if($image2!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image2; ?>" alt="Post image"></div>
</div>
<? } if($image3!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image3; ?>" alt="Post image"></div>
</div>
<? } if($image4!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image4; ?>" alt="Post image"></div>
</div>
<? } if($image5!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image5; ?>" alt="Post image"></div>
</div>
<? } if($image6!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image6; ?>" alt="Post image"></div>
</div>
<? } if($image7!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image7; ?>" alt="Post image"></div>
</div>
<? } if($image8!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image8; ?>" alt="Post image"></div>
</div>
<? } if($image9!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image9; ?>" alt="Post image"></div>
</div>
<? } if($image10!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<img src="adminln/uploads/<?=$image10; ?>" alt="Post image"></div>
</div>
<? } ?>
</div>
<div class="post-btn">
<div class="post-button-prev"></div>
<div class="post-button-next"></div>
</div>
<div class="swiper-pagination"></div>
</div>
</div>
<?} if ($type=="URL"){?>
<div class="mb-3">
<iframe width="100%" class="i-frame-h" src="https://www.youtube.com/embed/<?=$url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=0&fs=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
</div>
<? } if ($type=="PDF"){?> 
<!-- <div class="mb-3 show-content-mt">
<a class="message sent" href="adminln/uploads/<?=$pdf; ?>" target="_blank">
<iframe src="adminln/uploads/<?=$pdf; ?>" class="pdf-irame" scrolling="no"></iframe>
<div class="pdf-preview">
<div class="pdf-content">
<i class="fas fa-file-pdf pdf-icon"></i>
<div class="pdf-info">
<div class="pdf-name"><?=$pdf_name; ?>.pdf</div>
<div class="pdf-details"><?=$pdf_size; ?> • PDF</div>
</div>
</div>
</div>
</a>
</div> -->
<div class="mb-3">
<a href="adminln/uploads/<?=$pdf; ?>" target="_blank"><img src="adminln/assets/images/Our/pdf.png" class="pdf-img" width="50px"></a>
</div> 
<? } ?>        
</div>
<div id="setfocus">
<? $sel_comment=mysqli_query($conn,"select * from comment where (post_id = '$post_id' and status='1') or (post_id = '$post_id' and status='0' and mobile='$mobile') order by id asc");
if(mysqli_num_rows($sel_comment)>>0){ 
$thum_num=5;
while($row_comment = mysqli_fetch_array($sel_comment)){  
    $comment_id=$row_comment['id'];
$comment=$row_comment['comment'];
$status=$row_comment['status'];
$Mobile=$row_comment['mobile'];

// if($status==0){
// $alert_txt=" <small class=\"fs-12 fw-normal text-danger\">  (Waiting for admin approval)</small>";
// }else{
// $alert_txt="";
// }
$select_user_name=mysqli_query($conn,"select * from registration where mobile='$Mobile' ");
$row_user_name=mysqli_fetch_array($select_user_name);
$UserName=$row_user_name['name'];
$Created_by=$row_user_name['id'];
$thum_num++;
if($thum_num==8){
$thum_num=1;
}
?>
<div class="d-flex flex-wrap align-items-center gap-2 comment-delete">
<div class="comment-contact d-flex gap-3">
<div>
    <a href="view-listing.php?id=<?=$Created_by;?>" target="_blank" class="text-dark">
<div class="thum-icon thum-bg-<?=$thum_num;?>"><? if($UserName!=''){ echo substr($UserName, 0, 1); } ?></div></a>
</div>
<div>

<a href="view-listing.php?id=<?=$Created_by;?>" target="_blank" class="text-dark">
<h6 class="fw-bold mb-1"><?=$UserName; ?></h6></a>

<p class="mb-0"><?=$comment; ?></p>
</div>

</div>
<div class="mb-1 position-relative">
     <?if($Mobile==$mobile){?>
    <button type="button" class="btn-none delete-cmd" onclick="deletepopup(this);">
        <i class="fas fa-ellipsis-h"></i>
    </button>
    <div class="delete-list text-center" style="display: none;">
       
        <button type="button" onclick="getdeleted(<?=$comment_id;?>,this);" class="btn-danger confirmDelete btn-none">
            <i class="fas fa-trash"></i>
        </button>
    </div>
    <? }?>
</div>
</div>
<? }} ?>
</div>
<div id="new-comment">
</div>
</div>
</div>

<div class="position-relative" id="comment-textarea">
            <div class="comment-body">
                <div class="comment-input-wrapper">
                    <textarea class="comment-input" id="comment-text" placeholder="Write a comment..."></textarea>
                    <button class="emoji-picker-btn" id="comment-submit" onclick="getinsert(<?=$post_id ;?>, <?=$mobile;?>)">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </div>
            </div>
</div>
<script type="text/javascript">
	if ($('.popup-slider').length) {
        const post_slider = new Swiper('.popup-slider .swiper', {
            slidesPerView: 1,
        speed: 1000,
        spaceBetween: 30,
        loop: true,
        autoplay: false,
        navigation: {
            nextEl: '.post-button-next',
            prevEl: '.post-button-prev',
        },
        pagination: {
            el: '.swiper-pagination', 
            clickable: true,          
            type: 'bullets',          
        },
        breakpoints: {
            768: {
                slidesPerView: 1,
            },
            991: {
                slidesPerView: 1,
            }
        }
    });
}

</script>