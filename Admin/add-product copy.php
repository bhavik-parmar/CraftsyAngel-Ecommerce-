<?php  include('contctn.php'); include('session-chk.php');?>
<?php require_once('ckeditor/ckeditor_php5.php');  ?>
<!doctype html>
<html class="fixed">
	<head>
		<meta charset="UTF-8">
		<title>Add Product</title>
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
						<h2>Add Product</h2>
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
													<input type="text" name="pname" class="form-control" id="inputDefault" required="required">
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">UPC</label>
												<div class="col-lg-6">
													<input type="text" name="upc" class="form-control" id="inputDefault" required="required">
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Select Category</label>
												<div class="col-lg-6">
													<select class="form-control mb-3" name="catid" required="required" id="category">
														<option value="">Select Category</option>
														<?php $ew=mysqli_query($db,"SELECT * from category");
														if(mysqli_num_rows($ew)!=0){
															 while($row = mysqli_fetch_array($ew,MYSQLI_BOTH)) {
															 	echo "<option value='".$row['id']."'>".$row['category']."</option>";
															 } } ?>
													</select>
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Select Sub Category</label>
												<div class="col-lg-6">
													<select class="form-control mb-3" name="subcatid" id="sub_category">
													</select>
												</div>
											</div>	


											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="textareaDefault">Sort Description <br>(Next to the Product image)</label> 
												<div class="col-lg-10">
													<textarea name="sdesc" required="required"> </textarea>
									                <script>
									                        CKEDITOR.replace( 'sdesc' );
									                </script>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="textareaAutosize">Long Description</label>
												<div class="col-lg-10">
													<textarea name="ldesc" required="required"> </textarea>
									                <script>
									                        CKEDITOR.replace( 'ldesc' );
									                </script>
												</div>
											</div>


											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Thumbnail</label>
												<div class="col-lg-9">
													<div class="fileupload fileupload-new" data-provides="fileupload">
														<div class="input-append">
															<div class="uneditable-input">
																<i class="fas fa-file fileupload-exists"></i>
																<span class="fileupload-preview"></span>
															</div>
															<span class="btn btn-default btn-file">
																<span class="fileupload-exists">Change</span>
																<span class="fileupload-new">Select file</span>
																<input type="file" name="pthumb" required="required"/>
															</span>
															<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a> <br>
															(Note Thumbnail Image size fix 250px width * 278px width)
														</div>
													</div>
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Image</label>
												<div class="col-lg-9">
													<div class="fileupload fileupload-new" data-provides="fileupload">
														<div class="input-append">
															<div class="uneditable-input">
																<i class="fas fa-file fileupload-exists"></i>
																<span class="fileupload-preview"></span>
															</div>
															<span class="btn btn-default btn-file">
																<span class="fileupload-exists">Change</span>
																<span class="fileupload-new">Select file</span>
																<input type="file" name="pimg" required="required"/>
															</span>
															<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
														</div>
													</div>
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Status</label>
												<div class="col-lg-6">
													<select class="form-control mb-3" name="status" required="required" id="status">
														<option value="">Select Status</option>
														<option value="1" selected>Enable</option>
														<option value="0">Disable</option>
													</select>
												</div>
											</div>

										</div>

											<footer class="card-footer text-right">
											<button class="btn btn-primary" type="Submit" name="sbtt">Submit </button>
											<button type="reset" class="btn btn-default">Reset</button>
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
	$prname = $_POST['pname'];
	$upc = $_POST['upc'];
	$cid = $_POST['catid'];
	$subid = isset($_POST['subcatid']) && $_POST['subcatid'] !== '' ? $_POST['subcatid'] : "NULL";
	$sdesc = $_POST['sdesc'];
	$ldesc = $_POST['ldesc'];
	$status = $_POST['status'];

	// Upload directories
	$uploadDir = "uploads/product/";
	$thumbDir = "uploads/thumb/";

	// Handle thumbnail upload
	$pth = $_FILES["pthumb"]["name"];
	$pthtmp = $_FILES["pthumb"]["tmp_name"];
	move_uploaded_file($pthtmp, $thumbDir . $pth);

	// Handle main image upload
	$pimg = $_FILES["pimg"]["name"];
	$pimgtmp = $_FILES["pimg"]["tmp_name"];
	move_uploaded_file($pimgtmp, $uploadDir . $pimg);

	// Prepare and run SQL
	$sql = "INSERT INTO product (catid, subcatid, pname, upc, sdesc, ldesc, pthumb, pimage, status) 
	        VALUES ('$cid', " . ($subid === "NULL" ? "NULL" : "'$subid'") . ", '$prname', '$upc', '$sdesc', '$ldesc', '$pth', '$pimg', '$status')";

	if (mysqli_query($db, $sql)) {
		echo "<script>alert('New Product Added Successfully')</script>";
		echo "<script>window.location='manage-product.php'</script>";
	} else {
		echo "Error: " . $sql . "<br>" . mysqli_error($db);
	}
	mysqli_close($db);
}
?>
