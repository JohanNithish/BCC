<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$UID=$_SESSION['UID'];
$Statuspost=$_GET['status'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($fromDate !='' && $endDate !=''){
$subqry=" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')";
}else{
$subquery=" limit 200 ";
}

if($_SESSION['USERTYPE'] != 0){
$Suqry = 'and created_by ="'.$_SESSION['UID'].'"';
}
if($Statuspost != ''){
$subqry = " and status='$Statuspost'";
} 
if($act=='delete' && $id>0) 
{

$select_post_image=mysqli_query($conn,"select * from  post where id='$ID' "); 

$post_rows=mysqli_fetch_array($select_post_image);

    if($post_rows['image1'] !=''){unlink('uploads/'.$post_rows['image1']);}
    if($post_rows['image2'] !=''){unlink('uploads/'.$post_rows['image2']);}
    if($post_rows['image3'] !=''){unlink('uploads/'.$post_rows['image3']);}
    if($post_rows['image4'] !=''){unlink('uploads/'.$post_rows['image4']);}
    if($post_rows['image5'] !=''){unlink('uploads/'.$post_rows['image5']);}
    if($post_rows['image6'] !=''){unlink('uploads/'.$post_rows['image6']);}
    if($post_rows['image7'] !=''){unlink('uploads/'.$post_rows['image7']);}
    if($post_rows['image8'] !=''){unlink('uploads/'.$post_rows['image8']);}
    if($post_rows['image9'] !=''){unlink('uploads/'.$post_rows['image9']);}
    if($post_rows['image10'] !=''){unlink('uploads/'.$post_rows['image10']);}
    if($post_rows['pdf'] !=''){unlink('uploads/'.$post_rows['pdf']);}
    
    $post_DeleteValues = mysqli_query($conn,"delete from post where id = '$ID' ");
    $like_DeleteValues = mysqli_query($conn,"delete from likes where post_id = '$ID' ");
    $comment_DeleteValues = mysqli_query($conn,"delete from comment where post_id = '$ID' ");
   if($post_DeleteValues)
   {
      $alert_msg = 'Post Details Deleted Successfully';
      header('Location:list-post.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:list-post.php?alert_msg='.$alert_msg);
   }

}
 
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
             $.ajax({
            url:'list-post.php',
            data:'act=ust&id='+id+"&status="+st,      
            type:'POST',
            success:function(data){
            drwStatus(id, st)
            }        
         });
}


</script>
   <script>
function drwStatus(id, St){

   if(St=='1'){
     
      document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Approve" class="btn btn-success padx-5 radius-30">Approved</span>';
   }  
   else{
       document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To Disapprove" class="btn btn-danger padx-5 radius-30">Disapproved</span>';
     
   }
}
 </script>
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Post</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">List Post</li>
              </ol>
            </nav>
          </div>
        </div>
        
        <hr/>
        <form action="<?=$_SERVER['PHP_SELF'];?>" class="mb-3" method="post">
<div class="d-flex gap-2">

<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>"  name="fromDate">

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>"  name="endDate">

</div>

<div class="col-lg-3 d-flex gap-2 flex-wrap mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">
<a href="list-post.php" class="btn btn-danger">Clear</a>
</div>

</div> 
</form>
        <?  $select_post=mysqli_query($conn,"select * from  post  where 1=1 $subqry $Suqry order by id desc $subquery");
                        if(mysqli_num_rows($select_post)>>0){ 

                         ?>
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
        <div class="card">

          <div class="card-body">

            <div class="table-responsive">
              <table id="example" class="table table-striped table-bordered " style="width:100%">
                <thead>
                  <tr>
                  <th style="display: none;">SNo</th>
                   <th >Date & Time</th>
                    <th>Published by</th>
                           <th>Title</th>
                           <th>Type</th>
                           <th>Img / PDF / Url</th>
                           <th >Status</th>                                 
                           <th>Action</th>
                          
                  </tr>
                </thead>
                <tbody>
                  <?   
                                 $SNo = 0;
                                 while($row_post=mysqli_fetch_array($select_post))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $post_id=$row_post['id'];
                                 $title=$row_post['title'];
                                 $url=$row_post['url'];
                                 $type=$row_post['type'];
                                 $published_by=$row_post['published_by'];
                                 $created_by=$row_post['created_by'];
                                 $select_user_name=mysqli_query($conn,"select * from  user where Id='$created_by' ");
                                 $row_user_name=mysqli_fetch_array($select_user_name);
                                 $UserName=$row_user_name['name'];
                                 $image1=$row_post['image1'];
                                 $pdf=$row_post['pdf'];
                                 $status=$row_post['status'];
                                 $created_datetime=$row_post['created_datetime'];
                              if($published_by == ''){
                                $Sel_published = mysqli_query($conn,"select * from registration where id='$created_by'");
                                $row_published=mysqli_fetch_array($Sel_published);
                                 $published_by = $row_published['name'];
                              }else{
                              $published_by = $published_by;
                              }
                                 ?>
                  <tr>
                    <td style="display: none;"><?=$SNo ;?></td>
                     <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
                            <td><?=$published_by; ?></td>
                    <td><? echo wordwrap($title, 20, "<br />\n"); ?></td>
                    <td><?=$type; ?></td>
                    <td><? if($type =='Image') { ?><a href="uploads/<?=$image1; ?>" target="_blank"><img src="uploads/<?=$image1; ?>" width="60px"></a><? } elseif($type =='URL') { ?><iframe width="180px" height="100px" src="https://www.youtube.com/embed/<?=$url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=0&fs=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe><? } elseif($type=='PDF' && $pdf!=''){ ?><a href="uploads/<?=$pdf; ?>" target="_blank"><img src="assets/images/Our/pdf.png" width="50px"></a><? }else{echo "-";} ?></td>
                             <td><div id="spSt<?=$post_id?>"></div>
            <script>drwStatus('<?=$post_id?>', '<?=$status?>')</script></td>
            
                    <td>
                      <div class="d-flex gap-2 order-actions">
                         <a href="view-post.php?id=<?=$post_id ?>" class="btn btn-add btn-sm" ><i class="lni lni-eye"></i></a>
                         <a href="add-post.php?id=<?=$post_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

                        <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-post.php?act=delete&id=<?=$post_id ?> ' }"><i class="bx bxs-trash"></i></a>
                      </div>
                    </td>
                  </tr>
                  <? } ?>
                  
                </tbody>
                
              </table>
            </div>
          </div>
        </div>
      <? } else { echo "No Records Found";  } ?>

<?php

}

include 'template.php';

?>