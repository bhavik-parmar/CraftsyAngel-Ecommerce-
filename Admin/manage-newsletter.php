<?php 
include('contctn.php'); 
include('session-chk.php'); 

// ✅ Delete single record
if(isset($_GET['del']))
{
  $id=$_GET['del'];
  $q="DELETE from newsletter where id='$id'";
  $fire=mysqli_query($db,$q);
  if($fire) {  
    echo "<script>alert('Email Deleted'); window.location='manage-category.php';</script>"; 
  }
} 


?>
<!doctype html>
<html class="fixed">
	<head>
		<meta charset="UTF-8">
		<title>Manage Newsletter</title>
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
			<?php include('header.php'); ?>
			<div class="inner-wrapper">
				<?php include('sidemenu.php'); ?>

				<section role="main" class="content-body card-margin">
					<header class="page-header">
						<h2>Manage Newsletter</h2>
					</header>

					<div class="row">
						<div class="col">
							<section class="card">
								<header class="card-header">
									<div class="card-actions">
										<a href="#" class="card-action card-action-toggle" data-card-toggle></a>
										<a href="#" class="card-action card-action-dismiss" data-card-dismiss></a>
									</div>
									<h2 class="card-title">Manage Newsletter</h2>
								</header>

								<?php  
								 $query="SELECT * from newsletter";
								 $r1=mysqli_query($db,$query);
								 if (mysqli_num_rows($r1) != 0) {
								?>

								<div class="card-body">
									<form method="POST" id="bulkForm">

										<table class="table table-bordered table-striped mb-0" id="datatable-tabletools">
											<thead>
												<tr>
													
													<th>Email</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
												<?php while($re=mysqli_fetch_assoc($r1)){ ?>
												<tr>
													
													<td><?php echo $re['email']; ?></td>
													<td class="actions">
														<a class="btn btn-danger" onclick="return confirm('Are you sure?')" href="manage-category.php?del=<?php echo $re['id'];?>"><i class="far fa-trash-alt"></i></a>
													</td>
												</tr>
												<?php } ?>
											</tbody>
										</table>
									</form>
								</div>
								<?php } else { echo "No records are found."; } ?>	
							</section>
						</div>
					</div>
				</section>
			</div>
		</section>

		<!-- JS -->
		<script src="vendor/jquery/jquery.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.js"></script>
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

		<script>
			// ✅ Select/Deselect all checkboxes
			$('#selectAll').on('click', function() {
				$('.rowCheckbox').prop('checked', this.checked);
			});
		</script>
	</body>
</html>
