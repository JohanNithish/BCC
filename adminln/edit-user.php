<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
include "image-upload-script.php";

if($Submit=='Update')
{
$name = addslashes($name);
$category_name = addslashes($category_name);
$residential_address = addslashes($residential_address);
$spouse = addslashes($spouse);
$childern1 = addslashes($childern1);
$childern2 = addslashes($childern2);
$childern3 = addslashes($childern3);
$father_name = addslashes($father_name);
$caste = addslashes($caste);
$community = addslashes($community);
$education_qualification = addslashes($education_qualification);
$is_other_association = addslashes($is_other_association);
$intrested_field = addslashes($intrested_field);
$membership_type = addslashes($membership_type);

if($profile_images !=''){
$subQry .= ", profile_picture = '".$profile_images."'";
}

$update_register=mysqli_query($conn,"update registration set name = '$name',category_name='$category_name',mobile='$mobile',email='$email',pincode='$pincode',dob='$dob',residential_address='$residential_address',spouse='$spouse',childern1='$childern1',childern2='$childern2',childern3='$childern3',father_name='$father_name',gender='$gender',blood_group='$blood_group',caste='$caste',community='$community',phone_number='$phone_number',education_qualification='$education_qualification',marrital_status='$marrital_status',children_age1='$children_age1',children_age2='$children_age2',children_age3='$children_age3',is_other_association='$is_other_association',association1='$association1',association2='$association2',association3='$association3',is_comnunity_improvement='$is_comnunity_improvement',intrested_field='$intrested_field',membership_type='$membership_type',modify_datetime = '$currentTime' $subQry where id='$ID'");

$fname=$_POST['name'];
$emails=$_POST['email'];


$mobile=$_POST['mobile'];
$password = $_POST['password'];
// $decrypt_password = encrypt_decrypt('decrypt',$password);

if($update_register)
{
$msg="Member Info Updated Successfully";
header('location:list-users.php?msg='.$msg);


}
else
{
$errors = "Error Occured.Try Once Again";

} 

}


if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  registration where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_product_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

 <script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>
<link rel="stylesheet" href="crop/croppie.css"/>

<body <? if($ID !='') { ?> onLoad="getcategory('<?=$rcategory_id; ?>');getsubcategory('<?=$rcategory_id; ?>', '<?=$category_id; ?>')" <? } ?>>


<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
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
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">

<div class="row g-3">

<h5>Main Profile</h5>
<hr />

<div class="col-md-3">
<div class="form-group has-placeholder">
<label for="inputFirstName" class="form-label">Name <span class="required"></span></label>
<input type="text" aria-required="true"  name="name" id="name" class="form-control" value="<?=$name; ?>" placeholder="Enter Name" required>
</div>
</div>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="name"  class="form-label">DOB <span class="required"></span></label>
<input type="date" aria-required="true" size="30"  name="dob" id="dob" value="<?=$dob; ?>" class="form-control" required>
</div>
</div>

<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="name"  class="form-label">Father / Husband Name <span class="required">*</span></label>
<input type="text" aria-required="true" size="30"  name="father_name" value="<?=$father_name; ?>" id="father_name" class="form-control" placeholder="Father / Husband Name" required>
</div>
</div>

<div class="col-12 col-sm-3">

<label for="inputAddress" class="form-label width-100" >Gender</label>
<div class="form-check form-check-inline">

<input id="radio-1" name="gender" value="Male" class="form-check-input" type="radio" <? if($gender == 'Male'){ echo "checked"; } ?>>
<label for="radio-1" class="radio-label clr-000">Male</label>
</div>
<div class="form-check form-check-inline">

<input id="radio-2" name="gender" value="Female" class="form-check-input" type="radio" <? if($gender == 'Female'){ echo "checked"; } ?>>
<label  for="radio-2" class="radio-label clr-000">Female</label>
</div>
</div>

<div class="col-12 col-sm-3">
<div class="form-group has-placeholder" >
<label for="blood_group"  class="form-label">Blood Group <span class="required"></span></label>
<select name="blood_group" class="form-select" required>
<option value="">- Blood Group - </option>
<option value="A +"  <? if($blood_group == 'A +'){ echo "selected"; } ?>>A +</option>
<option value="A -"  <? if($blood_group == 'A -'){ echo "selected"; } ?>>A -</option>
<option value="B +"  <? if($blood_group == 'B +'){ echo "selected"; } ?>>B +</option>
<option value="B -"  <? if($blood_group == 'B -'){ echo "selected"; } ?>>B -</option>
<option value="AB +"  <? if($blood_group == 'AB +'){ echo "selected"; } ?>>AB +</option>
<option value="AB -"  <? if($blood_group == 'AB -'){ echo "selected"; } ?>>AB -</option>
<option value="O +"  <? if($blood_group == 'O +'){ echo "selected"; } ?>>O +</option>
<option value="O -"  <? if($blood_group == 'O -'){ echo "selected"; } ?>>O -</option>


</select>
</div>
</div>


<div class="col-12 col-sm-3">
<div class="form-group has-placeholder" >
<label for="Community"  class="form-label">Community<span class="required"></span></label>
<input type="text" aria-required="true"  name="community" id="community" value="<?=$community; ?>" class="form-control" placeholder="Community" required>
</div>
</div>

<div class="col-12 col-sm-3">
<div class="form-group has-placeholder" >
<label for="mobile"  class="form-label">Mobile Number<span class="required"></span></label>
<input type="text" aria-required="true"  name="mobile" id="mobile" value="<?=$mobile; ?>" class="form-control" placeholder="Mobile Number" required maxlength="10" minlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'');">

</div>
</div>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder" >
<label for="email"  class="form-label">Email address<span class="required"></span></label>
<input type="email" aria-required="true" name="email" id="email" value="<?=$email; ?>" class="form-control" placeholder="E-mail Address" required>
</div>
</div>


<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="education_qualification"  class="form-label">Education Qualification <span class="required"></span></label>
<select name="education_qualification" class="form-select">
<option value="">Education Qualification</option>
<option value="Below 10th" <? if($education_qualification == 'Below 10th'){ echo "selected"; } ?>>Below 10th</option>
<option value="12th" <? if($education_qualification == '12th'){ echo "selected"; } ?>>12th</option>
<option value="Diploma" <? if($education_qualification == 'Diploma'){ echo "selected"; } ?>>Diploma</option>
<option value="Bachelor's" <? if($education_qualification == "Bachelor's"){ echo "selected"; } ?>>Bachelor's</option>
<option value="Master's" <? if($education_qualification == "Master's"){ echo "selected"; } ?>>Master's</option>
<option value="Engineering" <? if($education_qualification == 'Engineering'){ echo "selected"; } ?>>Engineering</option>
<option value="Doctorate" <? if($education_qualification == 'Doctorate'){ echo "selected"; } ?>>Doctorate</option>

</select>
</div>
</div>


<div class="col-12 col-sm-3">

<div class="form-group has-placeholder" >
<label for="message"  class="form-label">Address</label>
<textarea aria-required="true" rows="4" cols="30" name="residential_address" id="residential_address" class="form-control" placeholder="Address" required><?=$residential_address; ?></textarea>
</div>
</div>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder" >
<label for="email"  class="form-label">Pincode<span class="required"></span></label>
<input type="text" aria-required="true" minlength="6" maxlength="6" name="pincode" value="<?=$pincode; ?>" id="pincode" class="form-control" placeholder="Pincode" required>
</div>
</div>


<h5>Family Info</h5>
<hr />

<div class="col-12 col-sm-3">

<label for="inputAddress" class="form-label width-100" >Marritial Status</label>
<div class="form-check form-check-inline">
<input id="show" name="marrital_status" class="form-check-input" value="Married" type="radio" <? if($marrital_status == 'Married'){ echo "checked"; } ?>>
<label for="show" class="radio-label clr-000">Married</label>
</div>
<div class="radio form-check form-check-inline">
<input  name="marrital_status" id="hide" class="form-check-input" value="UnMarried" type="radio" <? if($marrital_status == 'UnMarried'){ echo "checked"; } ?>>
<label  for="hide" class="radio-label clr-000">UnMarried</label>
</div>
</div>
<? if($marrital_status == 'Married'){ ?>
<div class="col-12 col-sm-3" id="box1">
<div class="form-group has-placeholder">
<label for="email"  class="form-label">Spouse Name<span class="required"></span></label>
<input type="text" aria-required="true" name="spouse" id="spouse" class="form-control" value="<?=$spouse; ?>" placeholder="Husband / Wife Name">
</div></div>

<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="childern1"  class="form-label">Children Name 1<span class="required"></span></label>
<input type="text" aria-required="true" name="childern1" id="childern1" value="<?=$childern1; ?>" class="form-control" placeholder="Name">
</div></div>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="childern2"  class="form-label">Children Age<span class="required"></span></label>
<input type="text" aria-required="true"  name="children_age1" id="children_age1" value="<?=$children_age1; ?>" class="form-control" placeholder="Age">
</div></div>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="childern1"  class="form-label">Children Name 2<span class="required"></span></label>
<input type="text" aria-required="true"  name="childern2" id="childern2" value="<?=$childern2; ?>" class="form-control" placeholder="Name">
</div></div>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="email"  class="form-label">Children Age<span class="required"></span></label>
<input type="text" aria-required="true"  name="children_age2" id="children_age2" value="<?=$children_age2; ?>" class="form-control" placeholder="Age">
</div></div>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="childern3"  class="form-label">Children Name 3<span class="required"></span></label>
<input type="text" aria-required="true" name="childern3" id="childern3" class="form-control" value="<?=$childern3; ?>" placeholder="Name">
</div></div>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="email"  class="form-label">Children Age<span class="required"></span></label>
<input type="text" aria-required="true"  name="children_age3" id="children_age3" class="form-control" value="<?=$children_age3; ?>" placeholder="Age">
</div></div><? } ?>

<div class="mt-3"></div>

<h5>Business Details</h5>
<hr />

<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="childern3"  class="form-label">Company Name<span class="required"></span></label>
<input type="text" aria-required="true" name="company_name" id="company_name" value="<?=$company_name; ?>" class="form-control" placeholder="Company Name">
</div></div>

<div class="col-sm-3">
  <label class="color-000" style="margin-bottom: 5px;">Company Logo</label><br>
<input type="file" name="company_logo" class="form-control ds-none" id="company_logo" placeholder="Company Logo" >
<? if($company_logo !=''){ echo '<img src="uploads/company-images/'.$company_logo.'" style="width:75px;margin-top:10px;">'; }; ?>
</div>

<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="category_name"  class="form-label">Business Type<span class="required"></span></label>

<select class="form-select" name="category_name"  value="<?=$category_name; ?>" id="category_name">
<option value="">Select Category *</option>
<? 
$sql=mysqli_query($conn,"select * from category ORDER BY category_name asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $category_name) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>
</select>


</div>
</div>
<div class="col-12 col-sm-3">
<label for="inputAddress" class="form-label width-100" >Are you in any other Association</label>
<div class="form-check form-check-inline">

<input id="show1" name="is_other_association" class="form-check-input" value="Yes" type="radio" <? if($is_other_association == 'Yes'){ echo "checked"; }?>>
<label for="show1" class="radio-label clr-000">Yes </label>
</div>
<div class="radio form-check form-check-inline">
<input id="hide1" name="is_other_association" class="form-check-input" value="No" type="radio"  <? if($is_other_association == 'No'){ echo "checked"; }?>>
<label  for="hide1" class="radio-label clr-000">No</label>
</div>
</div>
<? if($is_other_association == 'Yes'){ ?>
<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="association1"  class="form-label">Mention the association names 1<span class="required"></span></label>
<input type="text" aria-required="true" size="30" value="" name="association1" value="<?=$association1; ?>" id="association1" class="form-control" placeholder="Association Names 1">
</div></div>

<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="association2"  class="form-label">Mention the association names 2<span class="required"></span></label>
<input type="text" aria-required="true" size="30" value="" name="association2" value="<?=$association2; ?>" id="association2" class="form-control" placeholder="Association Names ">
</div></div>

<div class="col-12 col-sm-3">
<div class="form-group has-placeholder">
<label for="association3"  class="form-label">Mention the association names 3<span class="required"></span></label>
<input type="text" aria-required="true" name="association3" id="association3" value="<?=$association3; ?>" class="form-control" placeholder="Association Names 3">
</div></div><? } ?>


<div class="col-sm-3">
 <label class="color-000" style="margin-bottom: 5px;">Image 1</label><br>
<input type="file" name="image1" class="form-control ds-none" id="image1" placeholder="Image 1">
<div id="output1">
<? if($image1 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br>
<img src="uploads/business-images/<?=$image1; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-sm-3">
  <label class="color-000" style="margin-bottom: 5px;">Image 2</label><br>
<input type="file" name="image2" class="form-control ds-none" id="image2" placeholder="Image 2">

<div id="output2">
<? if($image2 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,2)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br>
<img src="uploads/business-images/<?=$image2; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-sm-3">
   <label class="color-000" style="margin-bottom: 5px;">Image 3</label><br>
<input type="file" name="image3" class="form-control ds-none" id="image3" placeholder="Image 3">

<div id="output3">
<? if($image3 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,3)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br>
<img src="uploads/business-images/<?=$image3; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-sm-3">
   <label class="color-000" style="margin-bottom: 5px;">Image 4</label><br>
<input type="file" name="image4" class="form-control ds-none" id="image4" placeholder="Image 4" >
<div id="output4">
<? if($image4 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,4)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br>
<img src="uploads/business-images/<?=$image4; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>
<div class="col-sm-3">
   <label class="color-000" style="margin-bottom: 5px;">Image 5</label><br>
<input type="file" name="image5" class="form-control ds-none" id="image5" placeholder="Image 5" >
<div id="output5">
<? if($image5 !=''){ ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,5)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br>
<img src="uploads/business-images/<?=$image5; ?>" style="width:75px;margin-top:10px;"> <? } ?>
</div>
</div>

<div class="mt-3"></div>
<h5>Personal Details</h5>
<hr />

<div class="col-12 col-sm-6">
<label for="inputAddress" class="form-label width-100" >Are you Interested in working for Our Community Improvement</label>
<div class="form-check form-check-inline">

<input id="show3" name="is_comnunity_improvement" class="form-check-input"  value="Yes" type="radio" <? if($is_comnunity_improvement == 'Yes'){ echo "checked"; }?>>
<label for="show3" class="radio-label clr-000">Yes </label>
</div>
<div class="radio form-check form-check-inline">
<input id="hide3" name="is_comnunity_improvement" class="form-check-input"  value="No" type="radio" <? if($is_comnunity_improvement == 'No'){ echo "checked"; }?>>
<label  for="hide3" class="radio-label clr-000">No</label>
</div>
</div>
<? if($is_other_association == 'Yes'){ ?>
<div class="col-12 col-sm-6" id="box3">
<div class="form-group has-placeholder">
<label for="intrested_field"  class="form-label">If so you are interested in which field <span class="required"></span></label>
<select name="intrested_field" class="form-select">
<option value="">Select Field</option>
<option value="Medical support">Medical support</option>
<option value="Law support">Law support</option>
</select>
</div>
</div><? } ?>
<div class="col-12 col-sm-6">
	<label for="inputAddress" class="form-label width-100" >Membership Type</label>
<div class="form-check form-check-inline">

<input id="General" name="membership_type" class="form-check-input"  value="General IMPA Member Rs: 250" type="radio" <? if($membership_type == 'General IMPA Member Rs: 250'){ echo "checked"; }?>>
<label for="General" class="radio-label clr-000">General IMPA Member Rs: 250 </label>
</div>
<div class="radio form-check form-check-inline">
<input id="Business" name="membership_type" class="form-check-input"  value="Business Entrepreneurs Rs: 5000" type="radio" <? if($membership_type == 'Business Entrepreneurs Rs: 5000'){ echo "checked"; }?>>
<label  for="Business" class="radio-label clr-000">Business Entrepreneurs Rs: 5000</label>
</div>
<div class="radio form-check form-check-inline">
<input id="B2B " name="membership_type" class="form-check-input"  value="B2B Rs: Rs : 9000" type="radio" <? if($membership_type == 'B2B Rs: Rs : 9000'){ echo "checked"; }?>>
<label  for="B2B " class="radio-label clr-000">B2B Rs: Rs : 9000</label>
</div></div>

<div class="col-12 col-sm-6">
<label  class="form-label">Profile Picture </label>
<input type="file" class="form-control ds-none" name="upload_image" id="file1"  <? if($profile_picture ==''){ ?>required="" <? } ?> onchange="preview(1)" />
<input type="hidden" name="profile_images" value="<?=$profile_picture; ?>" class="form-control" id="profile_images" placeholder="profile_images" >
<? if($profile_picture !=''){ echo '<img src="uploads/profile-images/'.$profile_picture.'" style="width:75px;margin-top:10px;">'; }; ?>
</div>
<div class="col-6"><div id="uploaded_image"></div></div>



</div>

<div class="col-12 ">
<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>

</div>
</form>

<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
	<a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>
<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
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

<script>  
$(document).ready(function(){

	$image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:530,
      height:530,
      type:'circle' //circle
    },
    boundary:{
      width:550,
      height:530
    }
  });

  $('.crop_image').click(function(event){
    $image_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){

    var ID =$("#idval").val();
      $.ajax({
        url:"upload2.php",
        type: "POST",
        data:{"image": response,"ID": ID},
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image'+ID).html(data);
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

function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "ajax-image-delete2.php", 
type: "POST",
data: "product_id="+id+"&imagetype="+value,
success: function(result){

$("#output"+value).html(result);
}}); 
}
}

</script>


  <script src="assets/js/app.js"></script>

<?php

}

include 'template.php';

?>