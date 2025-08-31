<?php include('contctn.php'); 
include('session-chk.php'); ?><!doctype html>
<html class="fixed">
	<head>
		<meta charset="UTF-8">
		<title>Add Sub Category</title>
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
						<h2>Add Sub Category</h2>
					</header>

					<!-- start: page -->
						<div class="row">
							<div class="col">
								<section class="card">
									<form class="form-horizontal form-bordered" method="post">
									<header class="card-header">
										<div class="card-actions">
											<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
											<a href="#" class="card-action card-action-dismiss" data-card-dismiss></a>
										</div>						
										<h2 class="card-title">Add Sub Category</h2>
									</header>
									<div class="card-body">
										
											<div class="form-group row">
												<label class="col-lg-3 control-label text-lg-right pt-2" for="inputDefault">Select Category Name</label>
												<div class="col-lg-6">
													<select class="form-control mb-3" name="cid" required="required">
														<?php $ew=mysqli_query($db,"SELECT * from category");
														if(mysqli_num_rows($ew)!=0){
															 while($row = mysqli_fetch_array($ew,MYSQLI_BOTH)) {
															 	echo "<option value='".$row['id']."'>".$row['category']."</option>";
															 } } ?>
													</select>
												</div>
											</div>	
											<div class="form-group row">
												<label class="col-lg-3 control-label text-lg-right pt-2" for="inputDefault">Sub Category Name</label>
												<div class="col-lg-6">
													<input type="text" name="scname" class="form-control" id="inputDefault" required="required">
												</div>
											</div>

											<div class="form-group row">
												<label class="col-lg-3 control-label text-lg-right pt-2" for="inputDefault">Status</label>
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
  $dps=$_POST['cid'];
  $sdps=$_POST['scname'];
  $status=$_POST['status'];

$sql = "INSERT INTO subcategory (cid,subcategory,status) VALUES ('$dps','$sdps','$status')";
if (mysqli_query($db, $sql)) {
      echo "<script>alert('New Sub Category Created Successfully')</script>";
       echo "<script>window.location='manage-subcategory.php'</script>";
} else {
      echo "Error: " . $sql . "<br>" . mysqli_error($db);
}
mysqli_close($db);
}
?>