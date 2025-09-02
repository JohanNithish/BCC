<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');
$ID = $_POST['id'];
if($_POST['act']=='menu') 
{ 
if($ID !='0') {
$select_size=mysqli_query($conn,"select * from  category where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_size);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-6">
<label for="inputMenu" class="form-label">Category Name</label>
<input type="text" class="form-control" id="category_name" name="category_name" value="<?=$category_name; ?>" placeholder="Category Name" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Size" required>
</div>

<div class="col-md-6">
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
<div class="col-md-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<? } 
?>
<?
if($_POST['act']=='user') 
{ 
if($ID !='0') {
$select_sizes=mysqli_query($conn,"select * from  registration where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_sizes);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$category_name=explode(',',$category_name);
if($register_date == ''){
$Reg_date = $currentdate;
}else{
$Reg_date = $register_date;
}
$currentYear = date('Y', strtotime($Reg_date));
$thresholdDate = strtotime($currentYear . '-03-31');

if (strtotime($register_date) <= $thresholdDate) {
    $expiryYear = $currentYear;
} else {
    $expiryYear = $currentYear + 1;
}

$ExpireDate = '31-03-'.$expiryYear;

}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data" onsubmit="return checkboxVal(event);">


<div class="col-md-3">
<label for="inputMenu" class="form-label color-000">Register Date</label>
<input type="date" class="form-control" id="register_date" onchange="getrenewaltype();" name="register_date" value="<?=$Reg_date; ?>" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Size" required>
</div>



<div class="col-md-3">
<label for="inputAddress " class="form-label width-100 color-000" >Expiry Date</label>
<p id="end_date" class="color-000"><b><?=date('d-m-Y', strtotime($ExpireDate)); ?></b></p>
</div>


<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Approved"; } else echo "Add";?>" >
</div>
</form>
<? } if($_POST['act']=='Image') 
{ 
if($ID !='0') {
$select_post_id=mysqli_query($conn,"select * from post where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_post_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 1 <small class="color-red">( Use compressed image only A4 size )</small></label>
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

<? } if($_POST['act']=='PDF') 
{ 
if($ID !='0') {
$select_post_id=mysqli_query($conn,"select * from post where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_post_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="col-md-4">
<label for="pdf" class="form-label">PDF <small class="color-red">( PDF only )</small></label>
<input class="form-control" type="file" id="pdf" name="pdf" value="<?=$pdf; ?>" <?if($pdf==''){?>required <?}?>>
<?if($pdf!=''){?>
<div class="mt-2">
<a href="uploads/<?=$pdf; ?>" target="_blank"><img src="assets/images/Our/pdf.png" width="50px"></a>
</div>
<? } ?>
</div>
<? } if($_POST['act']=='URL') 
{ 
if($ID !='0') {
$select_post_id=mysqli_query($conn,"select * from post where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_post_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="col-md-4">
<label for="url" class="form-label">URL <small class="text-danger">(Youtube URL Only)</small></label>
<input class="form-control" type="text" id="url" name="url" value="<?if($url!=''){ echo "https://www.youtube.com/watch?v=".$url;}?>" required >
<?if($url!=''){ ?><iframe width="180px" class="mt-2" height="100px" src="https://www.youtube.com/embed/<?=$url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=0&fs=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe><?}?>
</div>
<? } 
if($_POST['act']=='category') 
{ 
if($ID !='0') {
$select_qry=mysqli_query($conn,"select * from category where id='$ID' "); 
$row_R=mysqli_fetch_array($select_qry);
foreach($row_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-0055ff"></i>
</div>
<h5 class="mb-0 text-primary color-0d6f00"><? if($ID =='0'){echo "Add";}else{echo "Update";}?> Business Type</h5>
</div>
<hr>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-12">
<label for="inputFirstName" class="form-label">Business Type</label>
<input type="text" name="category_name" id="category_name" class="form-control" value="<?=$category_name;?>" placeholder="Business Type" required>
<input type="hidden" name="old_category" value="<?=$category_name;?>">
<input type="hidden" name="MainId" value="<?=$ID;?>">
</div>

<div class="col-md-12">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>
</div>

</div>

<div class="col-6">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>


</form>

<? }?>
