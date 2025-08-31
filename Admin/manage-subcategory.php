<?php include('contctn.php'); 
include('session-chk.php'); 


if(isset($_GET['del']))
{
  $id=$_GET['del'];
  $q="DELETE from subcategory where id='$id'";
  $fire=mysqli_query($db,$q);
  
  if($fire)
  {  echo "<script>alert('SubCategory Deleted')</script>"; }

} 


?>
<!doctype html>
<html class="fixed">
	<head>
		<meta charset="UTF-8">
		<title>Manage SubCategory</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.css" />
		<link rel="stylesheet" href="vendor/animate/animate.css">
		<link rel="stylesheet" href="vendor/font-awesome/css/all.min.css" />
		<link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.css" />
		<link rel="stylesheet" href="vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
		<link rel="stylesheet" href="vendor/bootstrap-fileupload/bootstrap-fileupload.min.css" />
		<link rel="stylesheet" href="vendor/datatables/media/css/dataTables.bootstrap4.css" />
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
						<h2>Manage Sub Category</h2>
					</header>

					<!-- start: page -->
						<div class="row">
							<div class="col">
								<section class="card">
									<header class="card-header">
										<div class="card-actions">
											<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
											<a href="#" class="card-action card-action-dismiss" data-card-dismiss></a>
										</div>
						
										<h2 class="card-title">Manage Sub Category</h2>
									</header>

									<?php  
									 $query="SELECT subcategory.id, subcategory.subcategory, subcategory.status, category.category from subcategory join category on subcategory.cid=category.id";
									 $r1=mysqli_query($db,$query);
									 if (mysqli_num_rows($r1) != 0) {
									 ?>


									<div class="card-body">
										<table class="table table-bordered table-striped mb-0" id="datatable-tabletools">
											<thead>
												<tr>
													<th>Subcategory</th>
													<th>category</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
											<?php  while($re=mysqli_fetch_assoc($r1)){ ?>
												<tr>
													<td><?php echo $re['subcategory']; ?></td>
													<td><?php echo $re['category']; ?></td>
													<td><?php if($re['status']==0){ echo "Disable";} else { echo "Enable";} ?></td>
													<td class="actions"><a class="btn btn-primary" href="edit-subcategory.php?edt=<?php echo $re['id'];?>"><i class="fas fa-pencil-alt"></i></a>
														<a class="btn btn-danger" onclick="return confirm('Are you sure?')" href="manage-subcategory.php?del=<?php echo $re['id'];?>"><i class="far fa-trash-alt"></i></a></td>
												</tr>
								<?php }   } else { echo "No records are found.";  } ?>	
											</tbody>
										</table>
									</div>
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
		<script src="vendor/datatables/media/js/jquery.dataTables.min.js"></script>
		<script src="vendor/datatables/media/js/dataTables.bootstrap4.min.js"></script>
		<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/dataTables.buttons.min.js"></script>
		<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.bootstrap4.min.js"></script>
		<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.html5.min.js"></script>
		<script src="vendor/datatables/extras/TableTools/Buttons-1.4.2/js/buttons.print.min.js"></script>
		<script src="vendor/datatables/extras/TableTools/JSZip-2.5.0/jszip.min.js"></script>
		<script src="vendor/datatables/extras/TableTools/pdfmake-0.1.32/pdfmake.min.js"></script>
		<script src="vendor/datatables/extras/TableTools/pdfmake-0.1.32/vfs_fonts.js"></script>
		<script src="js/examples/examples.datatables.tabletools.js"></script>
		<script src="js/theme.js"></script>
		<script src="js/custom.js"></script>
		<script src="js/theme.init.js"></script>
	</body>
</html>
