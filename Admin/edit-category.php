<?php  include('contctn.php'); 
include('session-chk.php'); ?>


<?php

if(isset($_GET['edt']))
{

$id=$_GET['edt'];
$q="SELECT * from category where id=$id";
$fire=mysqli_query($db,$q);
$re=mysqli_fetch_assoc($fire);
}
?>

<!doctype html>
<html class="fixed">
	<head>
		<meta charset="UTF-8">

		<title>Edit Category</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

		<!-- Vendor CSS -->
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.css" />
		<link rel="stylesheet" href="vendor/animate/animate.css">

		<link rel="stylesheet" href="vendor/font-awesome/css/all.min.css" />
		<link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.css" />
		<link rel="stylesheet" href="vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />

		<!-- Specific Page Vendor CSS -->
		<link rel="stylesheet" href="vendor/bootstrap-fileupload/bootstrap-fileupload.min.css" />

		<!-- Theme CSS -->
		<link rel="stylesheet" href="css/theme.css" />

		<!-- Skin CSS -->
		<link rel="stylesheet" href="css/skins/default.css" />

		<!-- Theme Custom CSS -->
		<link rel="stylesheet" href="css/custom.css">

		<!-- Head Libs -->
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
						<h2>Edit Category</h2>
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
						
										<h2 class="card-title">Edit Category</h2>
									</header>
									<div class="card-body">
										
											<div class="form-group row">
												<label class="col-lg-3 control-label text-lg-right pt-2" for="inputDefault">Category Name</label>
												<div class="col-lg-6">
													<input type="text" name="cname" value="<?php echo $re['category']; ?>" class="form-control" id="inputDefault" >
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

  $dps=$_POST['cname'];

$sqledt="UPDATE `category` SET `category`='$dps' Where id='$id'";

 $run = mysqli_query($db, $sqledt);
 if($run) {
      echo "<script>alert('Category updated Successfully')</script>";
       echo "<script>window.location='manage-category.php'</script>";
} else {
      echo "Error: " . $sqledt . "<br>" . mysqli_error($db);
}
mysqli_close($db);
}
?>