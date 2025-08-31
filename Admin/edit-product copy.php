<?php 
include('contctn.php'); 
include('session-chk.php'); 
$pimgpath = "uploads/products"; // ✅ define path for image usage
?>
<?php require_once('ckeditor/ckeditor_php5.php'); ?>
<?php 
if (isset($_GET['edt'])) {
    $id = $_GET['edt'];
    $q = "SELECT * FROM product 
          INNER JOIN category ON product.catid = category.id 
          WHERE product.id = $id";
    $fire = mysqli_query($db, $q);
    $re = mysqli_fetch_assoc($fire);
}
?>


<!doctype html>
<html class="fixed">
	<head>
		<meta charset="UTF-8">
		<title>Edit Product</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.css" />
		<link rel="stylesheet" href="vendor/animate/animate.css">
		<link rel="stylesheet" href="vendor/font-awesome/css/all.min.css" />
		<link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.css" />
		<link rel="stylesheet" href="vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
		<link rel="stylesheet" href="vendor/bootstrap-fileupload/bootstrap-fileupload.min.css" />
		<link rel="stylesheet" href="css/theme.css" />
		<link rel="stylesheet" href="css/skins/default.css" />
		<link rel="stylesheet" href="css/custom.css">
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="ckeditor/ckeditor.js" ></script>

	</head>
	<body>
		<section class="body">
			<!-- start: header -->
			<?php include('header.php'); ?>
			<!-- end: header -->

			<div class="inner-wrapper">
				<!-- start: sidebar -->
				<?php include('sidemenu.php'); ?>
				<!-- end: sidebar -->

				<section role="main" class="content-body card-margin">
					<header class="page-header">
						<h2>Edit Product</h2>
					</header>

					<!-- start: page -->
						<div class="row">
							<div class="col">
								<section class="card">
									<form class="form-horizontal form-bordered" method="post" enctype="multipart/form-data">
									<header class="card-header">
										<div class="card-actions">
											<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
											<a href="#" class="card-action card-action-dismiss" data-card-dismiss></a>
										</div>
						
										<h2 class="card-title">Product Details</h2>
									</header>
									<div class="card-body">										
											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Product Name</label>
												<div class="col-lg-6">
													<input type="text" name="pname" value="<?php echo $re['pname']; ?>" class="form-control" id="inputDefault" required="required">
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">UPC</label>
												<div class="col-lg-6">
													<input type="text" name="upc" value="<?php echo $re['upc']; ?>" class="form-control" id="inputDefault" required="required">
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Select Category</label>
												<div class="col-lg-6">
													<select class="form-control mb-3" name="catid" required="required" id="category">

														<?php $qe="SELECT catid, subcatid from product where id=$id";
														$f=mysqli_query($db,$qe);
														$r=mysqli_fetch_assoc($f);?>

														<?php $ew=mysqli_query($db,"SELECT * from category");
														if(mysqli_num_rows($ew)!=0){
															 while($row = mysqli_fetch_array($ew,MYSQLI_BOTH)) {
															 	if($row['id']==$r['catid']){ 
															 		echo "<option value='".$row['id']."' selected>".$row['category']."</option>";
															 	}else {
															 	echo "<option value='".$row['id']."'>".$row['category']."</option>";
															 } } }?>
													</select>
												</div>
											</div>



											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="textareaDefault">Sort Description <br>(Next to the Product image)</label>
												<div class="col-lg-10">
													<textarea name="sdesc" required="required"><?php echo $re['sdesc'];?> </textarea>
									                <script>
									                        CKEDITOR.replace( 'sdesc' );
									                </script>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="textareaAutosize">Long Description</label>
												<div class="col-lg-10">
													<textarea name="ldesc" required="required"><?php echo $re['ldesc'];?> </textarea>
									                <script>
									                        CKEDITOR.replace( 'ldesc' );
									                </script>
												</div>
											</div>


											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Thumbnail</label>
												<div class="col-lg-6">
													<div class="fileupload fileupload-new" data-provides="fileupload">
														<div class="input-append">
															<div class="uneditable-input">
																<i class="fas fa-file fileupload-exists"></i>
																<span class="fileupload-preview"></span>
															</div>
															<span class="btn btn-default btn-file">
																<span class="fileupload-exists">Change</span>
																<span class="fileupload-new">Select file</span>
																<input type="file" name="pthumb" />	
															</span>
															<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
															<br>
															(Note Thumbnail Image size fix 250px width * 278px width)
														</div>
														<div style="margin-top: 15px;">
														
														<a class="img-thumbnail lightbox" href="<?php if($re['pthumb']!=""){ echo $pimgpath.'/thumb/'.$re['pthumb']; }else { echo 'items/noimage.jpg'; } ?>" data-plugin-options="{ &quot;type&quot;:&quot;image&quot; }" title="<?php echo $re['pname']; ?>">
																		
																		<img src="<?php if($re['pthumb']!=""){ echo $pimgpath.'/thumb/'.$re['pthumb']; }else { echo 'items/noimage.jpg'; } ?>" style="width: 80px; height: auto;" class="img-fluid">
																	</a>
														</div>
													</div>
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Image</label>
												<div class="col-lg-6">
													<div class="fileupload fileupload-new" data-provides="fileupload">
														<div class="input-append">
															<div class="uneditable-input">
																<i class="fas fa-file fileupload-exists"></i>
																<span class="fileupload-preview"></span>
															</div>
															<span class="btn btn-default btn-file">
																<span class="fileupload-exists">Change</span>
																<span class="fileupload-new">Select file</span>
																<input type="file" name="pimg" />
															</span>
															<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
														</div>
														<div style="margin-top: 15px;">

															<div class="thumbnail-gallery">
																	<a class="img-thumbnail lightbox" href="<?php if($re['pimage']!=""){ echo $pimgpath.$re['pimage']; }else { echo 'items/noimage.jpg'; } ?>" data-plugin-options="{ &quot;type&quot;:&quot;image&quot; }" title="<?php echo $re['pname']; ?>">
																		
																		<img src="<?php if($re['pimage']!=""){ echo $pimgpath.'/'.$re['pimage']; }else { echo 'items/noimage.jpg'; } ?>" style="width: 80px; height: auto;" class="img-fluid">
																	</a>
																</div>

														
														</div>
													</div>
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Select Status</label>
												<div class="col-lg-6">
													<select class="form-control mb-3" name="status" required="required" id="status">
														<option value="">Select Status</option>
														<option value="1" <?php if($re['status']==1){echo "selected"; } ?> >Enable</option>
														<option value="0" <?php if($re['status']==0){echo "selected"; } ?> >Disable</option>
													</select>
												</div>
											</div>

										</div>

											<footer class="card-footer text-right">
											<button class="btn btn-primary" type="Submit" name="sbtt">Update </button>
											</footer>
									</form>
								</section>
							</div>
						</div>
												
					<!-- end: page -->
				</section>
			</div>

		</section>
		<script src="vendor/jquery/jquery.js"></script>

<script>
$(document).ready(function() {
	$('#category').on('change', function() {
			var category_id = this.value;
			$.ajax({
				url: "pget.php",
				type: "POST",
				data: {
					category_id: category_id
				},
				cache: false,
				success: function(dataResult){
					$("#sub_category").html(dataResult);
				}
			});
		
		
	});
});
</script>

		<script src="vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
		<script src="vendor/popper/umd/popper.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.js"></script>
		<script src="vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
		<script src="vendor/common/common.js"></script>
		<script src="vendor/nanoscroller/nanoscroller.js"></script>
		<script src="vendor/magnific-popup/jquery.magnific-popup.js"></script>
		<script src="vendor/jquery-placeholder/jquery.placeholder.js"></script>
		<script src="vendor/autosize/autosize.js"></script>
		<script src="vendor/bootstrap-fileupload/bootstrap-fileupload.min.js"></script>
		<script src="js/theme.js"></script>
		<script src="js/custom.js"></script>
		<script src="js/theme.init.js"></script>
	</body>
</html>


<?php 
if(isset($_POST['sbtt'])){
	$prname=$_POST['pname'];
	$upc=$_POST['upc'];
  	$cid=$_POST['catid'];
  	$sdesc=$_POST['sdesc'];
  	$ldesc=$_POST['ldesc'];
  	$status=$_POST['status'];



$sqledt="UPDATE `product` SET `catid`='$cid', `pname`='$prname', `upc`='$upc', `sdesc`='$sdesc', `ldesc`='$ldesc'";

if ($_FILES["pthumb"]["name"] != "") {
    $pth = $_FILES["pthumb"]["name"];
    $pthtmp = $_FILES["pthumb"]["tmp_name"];
    $sqledt .= " ,`pthumb`='$pth' ";
    move_uploaded_file($pthtmp, $pimgpath . '/thumb/' . $pth);
}

if ($_FILES["pimg"]["name"] != "") {
    $pimg = $_FILES["pimg"]["name"];
    $pimgtmp = $_FILES["pimg"]["tmp_name"];
    $sqledt .= " ,`pimage`='$pimg' ";
    move_uploaded_file($pimgtmp, $pimgpath . '/' . $pimg);
}


  $sqledt .= ",`status`='$status' Where id='$id'";

$run = mysqli_query($db, $sqledt);
if ($run) {
      echo "<script>alert('Product Updated Successfully')</script>";
      echo "<script>window.location='manage-product.php'</script>";
} else {
      echo "Error: " . $sqledt . "<br>" . mysqli_error($db);
}
mysqli_close($db);
}
?>