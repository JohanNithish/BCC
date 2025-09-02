<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
if($ID==''){header('Location:list-post.php');}
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$sel_post=mysqli_query($conn,"select * from post where id = '$ID' order by id asc"); 
$row_post = mysqli_fetch_array($sel_post); 
foreach($row_post as $K1=>$V1) $$K1 = $V1;
if($_POST['act']=='ust')
{
   ob_clean();
   //echo $Status;
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update post set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from post where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
   exit();
}

//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
      //alert(id);
             $.ajax({
            url:'view-post.php',
            data:'act=ust&id='+id+"&status="+st,      
            type:'POST',
            success:function(data){
            //alert(data)  
            drwStatus(id, st)
            }        
         });
}//alert(act);


</script>
   <script>
function drwStatus(id, St){

   if(St=='1'){
     
      document.getElementById("spSt").innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Approve" class="btn btn-success padx-5 radius-30">Approved</span>';
   }  
   else{
       document.getElementById("spSt").innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To Disapprove" class="btn btn-danger padx-5 radius-30">Disapproved</span>';
     
   }
}
 </script>

<body >


<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="col-xl-6">
<div class="card border-0 border-4 ">
  <h5 class="p-2 text-center view-hdr fw-3">Post Details</h5>
<div class="card-body p-5">
<div class="row g-3">
	<div class="col-md-6 pb-2">
<h6 for="inputFirstName" class="form-label mb-0 fw-bold">Status</h6>
</div>

<div class="col-md-6 pb-2">
<p for="client_name" class="client mb-0 fw-bold"><? if($status==1){echo "Active";}else{echo "Inactive";} ?> </p>
</div>

<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Title </h6>
</div>

<div class="col-md-6 bdr-tp-gray">
 <p for="client_name" class="client mb-0"><?=$title; ?></p>
</div> 
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Type</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$type; ?></p>
</div>

<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Publishing By</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<p for="client_name" class="client mb-0"><?=$published_by; ?></p>
</div> 
<? if($image1!=''){ for ($i = 1; $i <= 10; $i++) {
    $imageVar = ${'image' . $i}; 
    if ($imageVar != '') { ?>
        <div class="col-md-6 bdr-tp-gray">
            <h6 for="inputFirstName" class="form-label mb-0">Image <?= $i; ?></h6>
        </div>
        <div class="col-md-6 bdr-tp-gray">
            <a href="uploads/<?= $imageVar; ?>" target="_blank">
                <img src="uploads/<?= $imageVar; ?>" class="" width="50px;">
            </a>
        </div>
    <?php } } } if($pdf!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">PDF</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<a href="uploads/<?=$pdf; ?>" target="_blank"><img src="assets/images/Our/pdf.png" class="" width="50px;"></a>
</div>
<?} if($url!=''){?>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">URL</h6>
</div>

<div class="col-md-6 bdr-tp-gray">
<iframe width="180px" height="100px" src="https://www.youtube.com/embed/<?=$url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=0&fs=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
</div>
<?}?>
<div class="col-md-12 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0 text-decoration-underline">Post Content: </h6>
<p for="client_name" class="client mt-3 mb-0"><?=$content; ?></p>
</div>
<div class="col-md-6 bdr-tp-gray">
<h6 for="inputFirstName" class="form-label mb-0">Status </h6>

</div>
<div class="col-md-6 bdr-tp-gray">
<div id="spSt"></div>
<script>drwStatus('<?=$ID?>', '<?=$status?>');</script>
<a href="Javascript: Void(0)"></a>
</div>

</div>
</div>
</div>


  </div>

</div>  

</form>


<script src="assets/js/app.js"></script>
<?php

}
include 'template.php';
?>