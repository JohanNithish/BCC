<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
if($ID!=''){
  $Get_id=$ID;
}else{
  $Get_id=0;
}
$title = addslashes($title);
$published_by = addslashes($published_by);
$content = addslashes($content);
$url = addslashes($url);
$pdf = addslashes($pdf);
$short_description = addslashes($short_description);
if(isset($_POST['Submit']))
{

if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
}
if($filetext2 !=''){
$img_subqry .= ", image2 = '$filetext2'";
}
if($filetext3 !=''){
$img_subqry .= ", image3 = '$filetext3'";
}
if($filetext4 !=''){
$img_subqry .= ", image4 = '$filetext4'";
}
if($filetext5 !=''){
$img_subqry .= ", image5 = '$filetext5'";
}
if($filetext6 !=''){
$img_subqry .= ", image6 = '$filetext6'";
}
if($filetext7 !=''){
$img_subqry .= ", image7 = '$filetext7'";
}
if($filetext8 !=''){
$img_subqry .= ", image8 = '$filetext8'";
}
if($filetext9 !=''){
$img_subqry .= ", image9 = '$filetext9'";
}
if($filetext10 !=''){
$img_subqry .= ", image10 = '$filetext10'";
}

$filename11 = $_FILES['pdf']['name'];
$filesize11 = $_FILES['pdf']['size'];
if($filename11 !=''){
$ext1 = strtolower(substr(strrchr($filename11, "."), 1));
if($ext1 == 'pdf'){
$image_size1 = ($filesize11 / 1024);
      $path1 = time().''.str_replace(" ","",$filename11);
      $file_path1 = "uploads/post-documents/".$path1;
      $up_path1 = "post-documents/".$path1;
      copy($_FILES['pdf']['tmp_name'],$file_path1);
      $pdf_name=pathinfo($filename11, PATHINFO_FILENAME);
if ($filesize11 < 1024) {
    $pdf_size= $filesize11 . " Bytes";
} elseif ($filesize11 < 1024 * 1024) {
    $fileSizeInKB = $filesize11 / 1024;
    $pdf_size= number_format($fileSizeInKB, 2) . " KB";
} elseif ($filesize11 < 1024 * 1024 * 1024) {
    $fileSizeInMB = $filesize11 / (1024 * 1024);
    $pdf_size= number_format($fileSizeInMB, 2) . " MB";
} elseif ($filesize11 < 1024 * 1024 * 1024 * 1024) {
    $fileSizeInGB = $filesize11 / (1024 * 1024 * 1024);
    $pdf_size= number_format($fileSizeInGB, 2) . " GB";
} else {
    $fileSizeInTB = $filesize11 / (1024 * 1024 * 1024 * 1024);
    $pdf_size= number_format($fileSizeInTB, 2) . " TB";
}

      $img_subqry = " , pdf = '$up_path1', pdf_name = '$pdf_name', pdf_size = '$pdf_size'";

}
}
if($type == 'URL' && $url!=''){
$video_urlvalue=explode("v=", $url);
$Url=$video_urlvalue[1];
$img_subqry .= ", url='$Url' ";
}
if($Submit=='Add')
{
$insert_post=mysqli_query($conn,"insert into post set title='$title', type='$type', published_by='$published_by', content='$content', status = '$status', created_datetime = '$currentTime' $img_subqry ");
if($insert_post)
{

$msg = 'Post Added Successfully';
header('Location:list-post.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
} 
 
}

if($Submit=='Update')
{

$select_post=mysqli_query($conn,"select * from  post  where id='$ID' ");
$row_post=mysqli_fetch_array($select_post);

if(($filetext1 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image1']!=''){
unlink('uploads/'.$row_post['image1']);
$img_subqry .= ", image1 = '$filetext1'";
}
if(($filetext2 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image2']!=''){
unlink('uploads/'.$row_post['image2']);
$img_subqry .= ", image2 = '$filetext2'";
}
if(($filetext3 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image3']!=''){
unlink('uploads/'.$row_post['image3']);
$img_subqry .= ", image3 = '$filetext3'";
}
if(($filetext4 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image4']!=''){
unlink('uploads/'.$row_post['image4']);
$img_subqry .= ", image4 = '$filetext4'";
}
if(($filetext5 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image5']!=''){
unlink('uploads/'.$row_post['image5']);
$img_subqry .= ", image5 = '$filetext5'";
}
if(($filetext6 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image6']!=''){
unlink('uploads/'.$row_post['image6']);
$img_subqry .= ", image6 = '$filetext6'";
}
if(($filetext7 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image7']!=''){
unlink('uploads/'.$row_post['image7']);
$img_subqry .= ", image7 = '$filetext7'";
}
if(($filetext8 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image8']!=''){
unlink('uploads/'.$row_post['image8']);
$img_subqry .= ", image8 = '$filetext8'";
}
if(($filetext9 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image9']!=''){
unlink('uploads/'.$row_post['image9']);
$img_subqry .= ", image9 = '$filetext9'";
}
if(($filetext10 !='' ||  ($row_post['type']=='Image' && $type!='Image')) &&  $row_post['image10']!=''){
unlink('uploads/'.$row_post['image10']);
$img_subqry .= ", image10 = '$filetext10'";
}

if(($up_path1 !='' ||  ($row_post['type']=='PDF' && $type!='PDF'))  &&  $row_post['pdf']!=''){
unlink('uploads/'.$row_post['pdf']);
$img_subqry .= ", pdf = '$up_path1', pdf_name = '$pdf_name', pdf_size = '$pdf_size'";
}
if(($row_post['type']=='URL' && $type!='URL') &&  $row_post['url']!=''){
$img_subqry .= ", url = '' ";
}

$insert_post=mysqli_query($conn,"update post set title='$title', type='$type', published_by='$published_by', content='$content', status = '$status', created_by = '$created_by', modified_datetime = '$currentTime' $img_subqry where id='$ID' ");
      if($insert_post)
   {
      $msg = 'Post Updated Successfully';
      header('Location:list-post.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

 }

}

if($ID !='') {
$select_post_id=mysqli_query($conn,"select * from  post where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_post_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>
<style>
  .ck-editor__editable{
height: 300px !important;
  }
   input:required:focus {
      border: 2px solid red;
      outline: none;
     }

</style>

 <script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>
<link rel="stylesheet" href="crop/croppie.css"/>
  <body >
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Posts</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add Post</li>
                     </ol>
                  </nav>
               </div>
              
            </div>

           <form action="#" method="post" enctype="multipart/form-data" name="form1" onsubmit="return submitResult(event);">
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
               <div class="col-xl-12 p-0">
                 
                  <div class="card border-top border-0 border-4 border-primary">
                     <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                           
                          <h5 class="mb-0 text-uppercase">Post Info</h5>
                  <hr/>
                        </div>
                        <hr>
                        <div class="row g-3">
                          
                           <div class="col-md-5">
                              <label for="inputtext" class="form-label">Title</label>
                              <input type="text" class="form-control" id="title" name="title" placeholder="Title" value="<?=$title; ?>" required>
                           </div>
                           <div class="col-md-3">
                              <label for="inputtext" class="form-label">Type</label>
                              <div>
                                <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="Image" value="Image" onclick="gettype(this.value,<?=$Get_id;?>);" <? if($type =='Image' || $type=='') { echo 'checked'; } ?>>
<label class="form-check-label fw-normal color-000" for="Image">Image</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="PDF" value="PDF" onclick="gettype(this.value,<?=$Get_id;?>);" <? if($type =='PDF') { echo 'checked'; } ?>>
<label class="form-check-label fw-normal color-000" for="PDF">PDF</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="URL" value="URL" onclick="gettype(this.value,<?=$Get_id;?>);" <? if($type =='URL') { echo 'checked'; } ?>>
<label class="form-check-label fw-normal color-000" for="URL">URL</label>
</div>
                              </div>
                           </div>
<?if($created_by==0){?>
                           <div class="col-md-4">
                              <label for="inputtext" class="form-label width-100">Publishing By</label>
                              <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="published_by" id="published_by1" value="Admin" <? if($published_by =='Admin' || $published_by=='') { echo 'checked'; } ?>>
                  <label class="form-check-label fw-normal color-000" for="published_by1">Admin</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="published_by" id="published_by2" value="Team BCC" <? if($published_by =='Team BCC') { echo 'checked'; } ?>>
                  <label class="form-check-label fw-normal color-000" for="published_by2">Team BCC</label>

                </div>
                           </div>
                          <?}else{?><input type="hidden" name="created_by" id="created_by" value="<?=$created_by;?>" ><?}?>
<div>
<div class="row g-3" id="type-section">
<? if($type=='Image' || $type==''){  ?>
<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 1 <small class="color-red m-fs-11">( Use compressed image only A4 size )</small></label>
<input class="form-control" type="file" id="file1" name="file1" onchange="preview(1)" <? if($image1 =='') { echo "required"; } ?>>
<input type="hidden" name="filetext1" value="" class="form-control" id="profile_images1" placeholder="profile_images" >
<div id="output1" class="mt-2">
<? if($image1 !='') { if(file_exists('uploads/'.$image1)) { $thumb_img_src1 = 'uploads/'.$image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
 <img src="<?=$thumb_img_src1?>" style=" max-height:100px;" >
<? } ?></div>
</div>
<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 2</label>
<input class="form-control" type="file" id="file2" name="file2" onchange="preview(2)">
<input type="hidden" name="filetext2" value="" class="form-control" id="profile_images2" placeholder="profile_images" >
<div id="output2" class="mt-2">
<? if($image2 !='') { if(file_exists('uploads/'.$image2)) { $thumb_img_src2 = 'uploads/'.$image2; } else { $thumb_img_src2 = 'uploads/'.$image2; } ?>
<img src="<?=$thumb_img_src2?>" class="vert-top" style=" max-height:100px;" ><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,2)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>
<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 3</label>
<input class="form-control" type="file" id="file3" name="file3" onchange="preview(3)">
<input type="hidden" name="filetext3" value="" class="form-control" id="profile_images3" placeholder="profile_images" >
<div id="output3" class="mt-2">
<? if($image3 !='') { if(file_exists('uploads/'.$image3)) { $thumb_img_src3 = 'uploads/'.$image3; } else { $thumb_img_src3 = 'uploads/'.$image3; } ?>
<img src="<?=$thumb_img_src3?>"  class="vert-top" style=" max-height:100px;" >
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,3)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>
<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 4</label>
<input class="form-control" type="file" id="file4" name="file4" onchange="preview(4)">
<input type="hidden" name="filetext4" value="" class="form-control" id="profile_images4" placeholder="profile_images" >
<div id="output4" class="mt-2">
<? if($image4 !='') { if(file_exists('uploads/'.$image4)) { $thumb_img_src4 = 'uploads/'.$image4; } else { $thumb_img_src4 = 'uploads/'.$image4; } ?>
<img src="<?=$thumb_img_src4?>"  class="vert-top" style=" max-height:100px;" >
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,4)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>
<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 5</label>
<input class="form-control" type="file" id="file5" name="file5" onchange="preview(5)">
<input type="hidden" name="filetext5" value="" class="form-control" id="profile_images5" placeholder="profile_images" >
<div id="output5" class="mt-2">
<? if($image5 !='') { if(file_exists('uploads/'.$image5)) { $thumb_img_src5 = 'uploads/'.$image5; } else { $thumb_img_src5 = 'uploads/'.$image5; } ?>
<img src="<?=$thumb_img_src5?>"  class="vert-top" style=" max-height:100px;" >
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,5)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>

<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 6</label>
<input class="form-control" type="file" id="file6" name="file6" onchange="preview(6)">
<input type="hidden" name="filetext6" value="" class="form-control" id="profile_images6" placeholder="profile_images" >
<div id="output6" class="mt-2">
<? if($image6 !='') { if(file_exists('uploads/'.$image6)) { $thumb_img_src6 = 'uploads/'.$image6; } else { $thumb_img_src6 = 'uploads/'.$image6; } ?>
<img src="<?=$thumb_img_src6?>"  class="vert-top" style=" max-height:100px;" >
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,6)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>

<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 7</label>
<input class="form-control" type="file" id="file7" name="file7" onchange="preview(7)">
<input type="hidden" name="filetext7" value="" class="form-control" id="profile_images7" placeholder="profile_images" >
<div id="output7" class="mt-2">
<? if($image7 !='') { if(file_exists('uploads/'.$image7)) { $thumb_img_src7 = 'uploads/'.$image7; } else { $thumb_img_src7 = 'uploads/'.$image7; } ?>
<img src="<?=$thumb_img_src7?>"  class="vert-top" style=" max-height:100px;" >
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,7)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>


<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 8</label>
<input class="form-control" type="file" id="file8" name="file8" onchange="preview(8)">
<input type="hidden" name="filetext8" value="" class="form-control" id="profile_images8" placeholder="profile_images" >
<div id="output8" class="mt-2">
<? if($image8 !='') { if(file_exists('uploads/'.$image8)) { $thumb_img_src8 = 'uploads/'.$image8; } else { $thumb_img_src8 = 'uploads/'.$image8; } ?>
<img src="<?=$thumb_img_src8?>"  class="vert-top" style=" max-height:100px;" >
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,8)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>


<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 9</label>
<input class="form-control" type="file" id="file9" name="file9" onchange="preview(9)">
<input type="hidden" name="filetext9" value="" class="form-control" id="profile_images9" placeholder="profile_images" >
<div id="output9" class="mt-2">
<? if($image9 !='') { if(file_exists('uploads/'.$image9)) { $thumb_img_src9 = 'uploads/'.$image9; } else { $thumb_img_src9 = 'uploads/'.$image9; } ?>
<img src="<?=$thumb_img_src9?>"  class="vert-top" style=" max-height:100px;" >
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,9)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>

<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 10</label>
<input class="form-control" type="file" id="file10" name="file10" onchange="preview(10)">
<input type="hidden" name="filetext10" value="" class="form-control" id="profile_images10" placeholder="profile_images" >
<div id="output10" class="mt-2">
<? if($image10 !='') { if(file_exists('uploads/'.$image10)) { $thumb_img_src10 = 'uploads/'.$image10; } else { $thumb_img_src10 = 'uploads/'.$image10; } ?>
<img src="<?=$thumb_img_src10?>"  class="vert-top" style=" max-height:100px;" >
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,10)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a>
<? } ?></div>
</div>


<? }  if($type=='PDF') 
{ 
?>
<div class="col-md-4">
<label for="pdf" class="form-label">PDF <small class="color-red">( PDF only )</small></label>
<input class="form-control" type="file" id="pdf" name="pdf" >
<?if($pdf!=''){?>
<div class="mt-2">
<a href="uploads/<?=$pdf; ?>" target="_blank"><img src="assets/images/Our/pdf.png" width="50px"></a>
</div>
<? } ?>
</div>
<? } if($type=='URL') 
{ 
?>
<div class="col-md-4">
<label for="url" class="form-label">URL <small class="text-danger">(Youtube URL Only)</small> </label>
<input class="form-control" type="text" id="url" name="url" value="<?if($url!=''){ echo "https://www.youtube.com/watch?v=".$url;}?>" required >
<?if($url!=''){ ?><iframe width="180px" class="mt-2" height="100px" src="https://www.youtube.com/embed/<?=$url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=0&fs=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe><?}?>
</div>
<? } ?>
</div>

</div>

                             <div class="col-12">
                              <label for="inputAddress" class="form-label">Post Content</label>
                              <textarea id="editor" name="content" ><?=stripslashes($content)?></textarea>

                           </div>

                            <hr/>
                           
 

                           <div class="col-md-3 col-12">
                    <label for="inputAddress" class="form-label width-100" >Status</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="status1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="status1">Active</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="status2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="status2">Inactive</label>

                </div>

                  </div>
                        </div>
                     </div>
                  </div>
                 
               </div>  
   
                        <div class="row g-3">
                        
                            <div class="col-12 ">
                    
                     <input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
                  </div>

                        </div>
                   
            </div>
            </form>
    
<div id="uploadimageModal" class="modal mt-5 mt-lg-0 pt-5 pt-lg-0" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
    <a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="assets/images/Our/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" class="pt-2" style="width:100%;"></div>
</div>
<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>

<script src="assets/plugins/ckeditor/ckeditor.js"></script>

    <script> 

ClassicEditor
  .create( document.querySelector( '#editor' ) )
  .catch( error => {
    console.error( error );
  } );
         

</script>
<script >
 $(document).ready(function(){


        
  if ($(window).width() > 600) {
            viewportWidth = 298;
            viewportHeight = 421;
            boundaryWidth = 328;
            boundaryHeight = 451;
        } else {
            viewportWidth = 298;
            viewportHeight = 421;
            boundaryWidth = 308;
            boundaryHeight = 431;
        }
    
        $image_crop = $('#image_demo').croppie({
            enableExif: true,
            viewport: {
                width: viewportWidth,
                height: viewportHeight,
                type: 'square' // Use 'circle' for circular viewport
            },
            boundary: {
                width: boundaryWidth,
                height: boundaryHeight
            }
        });
    


  // $('#upload_image').on('change', function(){
   
  // });


  $('.crop_image').click(function(event){
    $(".preloader").show();
    $("#body-hidden").addClass('overflow-hidden');

    $image_crop.croppie('result', {
      type: 'canvas',
      quality :0.8,
      format:'webp',
      size: 'viewport',size: { width: 595, height: 842 }
    }).then(function(response){

    var ID =$("#idval").val();
      $.ajax({
        url:"upload.php",
        type: "POST",
        data:{"image": response,"ID": ID},
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#output'+ID).html(data);
          $(".preloader").hide();
          $("#body-hidden").removeClass('overflow-hidden');
        }
      });
    })
  });

});  
 


function preview(id)
{
var dc = document.getElementById("file"+id).files;
$("#idval").val(id);
var reader = new FileReader();
reader.onload = function (event) {
$image_crop.croppie('bind', {
url: event.target.result
}).then(function(){
console.log('jQuery bind complete');
});
}
reader.readAsDataURL(dc[0]);
$('#uploadimageModal').modal('show');
}
function modalclose(){
    $('#uploadimageModal').modal('hide');

}
</script>
   <script type="text/javascript">

    function gettype(val,id) {
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+id+"&act="+val,
success: function(result){
$("#type-section").html(result);
}});   
        }
function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "ajax-image-delete.php", 
type: "POST",
data: "post_id="+id+"&imagetype="+value,
success: function(result){

$("#output"+value).html(result);
}}); 
}
}

  </script> 

<?php

}

include 'template.php';

?>