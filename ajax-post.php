<?
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$user_mobile=$_SESSION['mobile'];
$select_user_name=mysqli_query($conn,"select * from registration where mobile='$user_mobile' ");
$row_user_name=mysqli_fetch_array($select_user_name);
$Post_type=$row_user_name['category_name'];
$post_qry=str_replace(",","', '",$Post_type);
$offset = $_POST['limit'];
$search = $_POST['search'];
$Limit=10;
$post_list=explode(',',$Post_type);
$post_query="";
if($search!=''){
$subquery .= " and (title LIKE '%".$search."%' or content LIKE '%".$search."%' or published_by LIKE '%".$search."%')"    ;}
$select_post=mysqli_query($conn,"select * from post where 1=1 and status=1 $subquery order by id desc limit $offset,$Limit ");
if(mysqli_num_rows($select_post)>>0){ 
$Count=0;
$thum_num=6;
while($row_post=mysqli_fetch_array($select_post)){
$post_id=$row_post['id'];
$title=$row_post['title'];
$Count = $Count+1;
$url=$row_post['url'];
$type=$row_post['type'];
$created_by=$row_post['created_by'];
$published_by=$row_post['published_by'];
$image1=$row_post['image1'];
$image2=$row_post['image2'];
$image3=$row_post['image3'];
$image4=$row_post['image4'];
$image5=$row_post['image5'];
$image6=$row_post['image6'];
$image7=$row_post['image7'];
$image8=$row_post['image8'];
$image9=$row_post['image9'];
$image10=$row_post['image10'];
$pdf=$row_post['pdf'];
$pdf_name=$row_post['pdf_name'];
$pdf_size=$row_post['pdf_size'];
$content=$row_post['content'];
$content = preg_replace('/<p><br>&nbsp;<\/p>/i', '', $content);

if($published_by == ''){
$Sel_published = mysqli_query($conn,"select * from registration where id='$created_by'");
$row_published=mysqli_fetch_array($Sel_published);
$PublishedUser = $row_published['name'];
$ProfilePic = $row_published['profile_picture'];
$thum_num++;
if($thum_num==8){
$thum_num=1;
}

}else{
$PublishedUser = $published_by;
}

$status=$row_post['status'];
$created_datetime=$row_post['created_datetime'];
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
$count++;
$sel_view = mysqli_query($conn,"select * from post_view where mobile='$user_mobile' and post_id='$post_id'");
if(mysqli_num_rows($sel_view) == 0){
$insert_view=mysqli_query($conn,"insert into post_view set post_id='$post_id', mobile='$user_mobile', created_datetime = '$currentTime' ");
}
$sel_total_view = mysqli_query($conn,"select * from post_view where post_id='$post_id' group by mobile");
?>
            <div class="post">
                <div class="post-header">
                   
<div class="">
<? if($published_by=='Team BCC' || $published_by=='Admin'){ echo "<img src=\"assets/img/logo.png\" width=\"36px\">"; }else{ 
if($ProfilePic !=''){
echo "<a href=\"view-listing.php?id=$created_by\"  target=\"_blank\"><img src=\"adminln/uploads/profile-images/".$ProfilePic."\" width=\"36px\"></a>";
}else{
?>
<div class="thum-icon thum-bg-<?=$thum_num;?>"><? if($PublishedUser!=''){ echo substr($PublishedUser, 0, 1); } ?></div>
<?
} }?>
    

</div>



<div class="lh-14 w-100">
<? if($created_by!='0'){ ?>
<a href="view-listing.php?id=<?=$created_by;?>" target="_blank" class="text-dark">
<div class="fw-bold" ><?=$PublishedUser;?></div></a>
<?}else{?>
<div class="fw-bold" ><?=$PublishedUser;?></div>
<?}?>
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
<div class="post-slider show-content-mt">
<div class="swiper ">
<div class="swiper-wrapper img-popup">
<?if($image1!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image1; ?>"><img src="adminln/uploads/<?=$image1; ?>" alt="Post image"></a></div>
</div>
<? } if($image2!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image2; ?>"><img src="adminln/uploads/<?=$image2; ?>" alt="Post image"></a></div>
</div>
<? } if($image3!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image3; ?>"><img src="adminln/uploads/<?=$image3; ?>" alt="Post image"></a></div>
</div>
<? } if($image4!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image4; ?>"><img src="adminln/uploads/<?=$image4; ?>" alt="Post image"></a></div>
</div>
<? } if($image5!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image5; ?>"><img src="adminln/uploads/<?=$image5; ?>" alt="Post image"></a></div>
</div>
<? } if($image6!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image6; ?>"><img src="adminln/uploads/<?=$image6; ?>" alt="Post image"></a></div>
</div>
<? } if($image7!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image7; ?>"><img src="adminln/uploads/<?=$image7; ?>" alt="Post image"></a></div>
</div>
<? } if($image8!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image8; ?>"><img src="adminln/uploads/<?=$image8; ?>" alt="Post image"></a></div>
</div>
<? } if($image9!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image9; ?>"><img src="adminln/uploads/<?=$image9; ?>" alt="Post image"></a></div>
</div>
<? } if($image10!=''){?>
<div class=" swiper-slide">
<div class="text-center">
<a href="adminln/uploads/<?=$image10; ?>"><img src="adminln/uploads/<?=$image10; ?>" alt="Post image"></a></div>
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
<div class="mb-3 show-content-mt">
<iframe width="100%" class="i-frame-h"
        src="https://www.youtube.com/embed/<?=$url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=1&fs=1" 
        frameborder="0" 
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
        allowfullscreen>
</iframe>
</div>
<? } if ($type=="PDF"){?> 
<div class="mb-3 show-content-mt">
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

<!-- <a href="adminln/uploads/<?=$pdf; ?>" target="_blank"><img src="adminln/assets/images/Our/pdf.png" class="pdf-img" width="50px"></a> -->
</div> 
<? } ?>        
</div>
<?  
$select_like=mysqli_query($conn,"select * from  likes where post_id='$post_id' and mobile='$user_mobile' order by id desc ");
$row_like=mysqli_fetch_array($select_like);
$reaction=$row_like['reaction'];
$like_id=$row_like['id'];
if($reaction=="like"){
$like_icon="<i class=\"fas fa-thumbs-up\" id=\"like-icon-".$post_id."\"></i> ".$reaction;
$like_clr="like-clr";  
}elseif($reaction=="❤️"){
$like_icon=$reaction." love";
$like_clr="text-danger"; 
}
else{
$like_icon="<i class=\"far fa-thumbs-up\" id=\"like-icon-".$post_id."\"></i> Like";
$like_clr="";  
}


$select_comment=mysqli_query($conn,"select count(*) as total_comment from comment where post_id='$post_id' and status='1' order by id desc ");
$row_comment=mysqli_fetch_array($select_comment);
$total_comment=$row_comment['total_comment'];
?>

<div class="post-actions pt-0 pb-2">
<div class="d-flex">
<a href="javascript:void(0)" id="like-none-<?=$post_id;?>" class="like_icons position-relative d-flex flex-wrap gap-1 text-dark" onclick="getTotallikes(<?=$post_id;?>,<?=$user_mobile;?>)" id="comment-count<?=$post_id;?>">
<? $select_like=mysqli_query($conn,"SELECT count(id) as totallikes, reaction FROM likes WHERE post_id = '$post_id' group by title ORDER BY reaction = 'like' DESC, reaction ASC");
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
<? }  } ?>
<div class="mb-0"><?=$totallikes;?></div>
<? } ?></a>
   <a href="javascript:void(0)" class="pl-20 like_icons position-relative d-flex flex-wrap gap-1 text-dark" onclick="getTotalviews(<?=$post_id;?>,<?=$user_mobile;?>)"> <i class="far fa-eye post-view"></i> <div class="mb-0"><?=mysqli_num_rows($sel_total_view);?></div></a>
</div>

                
                
                <div class="d-flex flex-wrap gap-2 align-self-center">
                    <a href="javascript:void(0)" class="mb-0 cmd-text" onclick="getcomments(<?=$post_id;?>,<?=$user_mobile;?>)" id="total-comment<?=$post_id;?>"><? if($total_comment>>0){ echo $total_comment." comments";}?></a>
                </div>
                
                </div>
               
                <div class="post-actions bdr-top">
                    <div class="post-action" id="hover-rem-<?=$post_id;?>">

                        <div class="d-flex justify-content-around">
<div class="reaction-wrapper">
<button class="text-capitalize reaction-button btn-none <?=$like_clr;?>" id="like-btn-<?=$post_id;?>" onclick="getlike('like',<?=$post_id;?>,<?=$user_mobile;?>)">
<?=$like_icon;?>
</button>
<svg width="20px" height="20px" viewBox="0 0 24 24"><rect x="0" fill="none" width="24" height="24"/><g><path d="M7 10l5 5 5-5"/></g></svg>
<div class="reactions-box">
<div class="d-flex flex-wrap">
<button class="reaction-icon" data-reaction="like" onclick="getlike('like',<?=$post_id;?>,<?=$user_mobile;?>)">👍</button>
<button class="reaction-icon" data-reaction="love" onclick="getlike('❤️',<?=$post_id;?>,<?=$user_mobile;?>)">❤️</button>
</div>
</div>
</div>
                </div>
                    </div>
                    <button class="post-action btn-none "  onclick="getcomments(<?=$post_id;?>,<?=$user_mobile;?>)">
                        <i class="far fa-comment"></i>
                        <span>Comment</span>
                    </button>
                    <!-- <div class="post-action">
                        <i class="fas fa-share"></i>
                        <span>Share</span>
                    </div> -->
                </div>
            </div>
           
            <?} ?>

<script type="text/javascript">
    
if ($('.post-slider').length) {
    const post_slider = new Swiper('.post-slider .swiper', {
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
$('.img-popup').magnificPopup({
    delegate: 'a',
    type: 'image',
    gallery:{
        enabled:true
    }
});</script> 

            <?$next_offset=$offset+$Limit;  
            $select_extra_post=mysqli_query($conn,"select * from post where 1=1 and status=1 $subquery order by id desc limit $next_offset,$Limit ");  if(mysqli_num_rows($select_extra_post)>>0){ ?> <div class="col-12 text-center" id="load_more">
                <button type="button" class="btn btn-primary" onclick="getPost(<?=$next_offset;?>)">Load More</button>
            </div><? } }?>