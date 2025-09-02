<?php

//upload.php

if(isset($_POST["image"]))
{
	$data = $_POST["image"];

	$image_array_1 = explode(";", $data);

	$image_array_2 = explode(",", $image_array_1[1]);

	$data = base64_decode($image_array_2[1]);

	$imageName = time() . '.png';

	file_put_contents('adminln/uploads/profile-images/'.$imageName, $data);

	echo '<img src="adminln/uploads/profile-images/'.$imageName.'" class="img-thumbnail" width="80px"/>';

}

?>
<script>
$('#profile_images').val('<?=$imageName; ?>');
</script>