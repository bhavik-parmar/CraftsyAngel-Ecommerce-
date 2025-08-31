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
												<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Price</label>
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
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Image (1)</label>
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
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Image (2)</label>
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
																<input type="file" name="pimg2"/>
															</span>
															<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
														</div>
													</div>
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Image (3)</label>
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
																<input type="file" name="pimg3" />
															</span>
															<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
														</div>
													</div>
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Image (4)</label>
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
																<input type="file" name="pimg4" />
															</span>
															<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
														</div>
													</div>
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-2 control-label text-lg-right pt-2">Product Image (5)</label>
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
																<input type="file" name="pimg5" />
															</span>
															<a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>
														</div>
													</div>
												</div>
											</div>
											<!-- Quantity -->
												<div class="form-group row">
													<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Quantity</label>
													<div class="col-lg-6">
														<input type="number" name="quantity" class="form-control" required="required" min="1">
													</div>
												</div>

												<!-- Availability -->
												<div class="form-group row">
													<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Availability</label>
													<div class="col-lg-6">
														<select name="availability" class="form-control" required="required">
															<option value="">Select</option>
															<option value="Yes">Yes</option>
															<option value="No">No</option>
														</select>
													</div>
												</div>

												<!-- Time to Deliver -->
												<div class="form-group row">
													<label class="col-lg-2 control-label text-lg-right pt-2" for="inputDefault">Time to Deliver</label>
													<div class="col-lg-6">
														<input type="text" name="delivery_time" class="form-control" placeholder="e.g., 3-5 days" required="required">
													</div>
												</div>

												<!-- Colors (multi-select) -->
												<!-- Colors (dynamic input fields) -->
												<div class="form-group row" id="color-field-group">
													<label class="col-lg-2 control-label text-lg-right pt-2">Colors</label>
													<div class="col-lg-6">
														<div class="input-group mb-2">
															<input type="text" name="colors[]" class="form-control" placeholder="Enter color" required>
															<div class="input-group-append">
																<button type="button" class="btn btn-success add-color">+</button>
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
		<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelector('.add-color').addEventListener('click', function () {
        const container = document.querySelector('#color-field-group .col-lg-6');

        const inputGroup = document.createElement('div');
        inputGroup.className = 'input-group mb-2';

        inputGroup.innerHTML = `
            <input type="text" name="colors[]" class="form-control" placeholder="Enter color" required>
            <div class="input-group-append">
                <button type="button" class="btn btn-danger remove-color">-</button>
            </div>
        `;

        container.appendChild(inputGroup);
    });

    // Delegate remove button
    document.querySelector('#color-field-group').addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('remove-color')) {
            e.target.closest('.input-group').remove();
        }
    });
});
</script>

	</body>
</html>

<?php 
if(isset($_POST['sbtt'])){
    // Escape input data
    $prname = mysqli_real_escape_string($db, $_POST['pname']);
    $upc = mysqli_real_escape_string($db, $_POST['upc']);
    $cid = (int)$_POST['catid'];
    $subid = isset($_POST['subcatid']) && $_POST['subcatid'] !== '' ? (int)$_POST['subcatid'] : "NULL";
    $sdesc = mysqli_real_escape_string($db, $_POST['sdesc']);
    $ldesc = mysqli_real_escape_string($db, $_POST['ldesc']);
    $status = mysqli_real_escape_string($db, $_POST['status']);
    $quantity = (int)$_POST['quantity'];
    $availability = mysqli_real_escape_string($db, $_POST['availability']);
    $delivery_time = mysqli_real_escape_string($db, $_POST['delivery_time']);
    $colors = isset($_POST['colors']) ? implode(',', array_map('mysqli_real_escape_string', array_fill(0, count($_POST['colors']), $db), $_POST['colors'])) : '';

    // Upload directories
    $uploadDir = "uploads/product/";
    $thumbDir = "uploads/thumb/";

    // Function to handle file upload
    function uploadImage($inputName, $targetDir) {
        if(isset($_FILES[$inputName]['name']) && $_FILES[$inputName]['name'] != '') {
            $filename = basename($_FILES[$inputName]["name"]);
            $tmp_name = $_FILES[$inputName]["tmp_name"];
            $targetPath = $targetDir . $filename;
            move_uploaded_file($tmp_name, $targetPath);
            return $filename;
        }
        return '';
    }

    // Upload all images
    $pthumb = uploadImage('pthumb', $thumbDir);
    $pimg = uploadImage('pimg', $uploadDir);
    $pimg2 = uploadImage('pimg2', $uploadDir);
    $pimg3 = uploadImage('pimg3', $uploadDir);
    $pimg4 = uploadImage('pimg4', $uploadDir);
    $pimg5 = uploadImage('pimg5', $uploadDir);

    // SQL insert
    $sql = "INSERT INTO product 
        (catid, subcatid, pname, upc, sdesc, ldesc, pthumb, pimage, pimage2, pimage3, pimage4, pimage5, quantity, availability, delivery_time, colors, status) 
        VALUES (
            '$cid', 
            " . ($subid === "NULL" ? "NULL" : "'$subid'") . ", 
            '$prname', 
            '$upc', 
            '$sdesc', 
            '$ldesc', 
            '$pthumb', 
            '$pimg', 
            '$pimg2', 
            '$pimg3', 
            '$pimg4', 
            '$pimg5', 
            '$quantity', 
            '$availability', 
            '$delivery_time', 
            '$colors', 
            '$status'
        )";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('New Product Added Successfully')</script>";
        echo "<script>window.location='manage-product.php'</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($db);
    }

    mysqli_close($db);
}
?>
