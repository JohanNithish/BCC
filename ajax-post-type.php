<? include 'adminln/dilg/cnt/join.php';
$ID = $_POST['id'];
if($ID == 'undefined'){
$ID=0;
}else{
$ID=$ID;
}

 if($_POST['act']=='Image') 
{ 
if($ID !='0') {

$select_post_id=mysqli_query($conn,"select * from post where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_post_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<div class="col-md-4">
<label for="inputLastName" class="form-label">Image 1 <small class="color-red text-danger">( Use compressed image only A4 size )</small></label>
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
<label for="pdf" class="form-label">PDF <small class="color-red text-danger">( PDF only )</small></label>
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
<? } ?>