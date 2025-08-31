<?php include('contctn.php');  include('session-chk.php'); 
if(isset($_GET['del'])){ $id=$_GET['del'];
  $q="DELETE from product where id='$id'";
  $fire=mysqli_query($db,$q);  
  if($fire){  echo "<script>alert('Product Deleted')</script>"; } }  ?>
<!doctype html>
<html class="fixed">
	<head>
		<meta charset="UTF-8">
		<title>Manage Products</title>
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
						<h2>Manage Orders</h2>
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
						
										<h2 class="card-title">Manage Orders</h2>
									</header>
<?php  
$query = "SELECT o.*, u.username 
          FROM orders o
          LEFT JOIN users u ON o.user_id = u.id
          ORDER BY o.id DESC";

$r1 = mysqli_query($db, $query);
?>

<div class="card-body">
    <table class="table table-bordered table-striped mb-0" id="datatable-tabletools">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Color</th>
                <th>Grand Total</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php  
            if (mysqli_num_rows($r1) > 0) {
                while($order = mysqli_fetch_assoc($r1)){ 
                    
                    // fetch products for this order
                    $items_sql = "SELECT oi.*, p.pname 
                                  FROM order_items oi 
                                  JOIN product p ON oi.product_id = p.id 
                                  WHERE oi.order_id = ".$order['id'];
                    $items_res = mysqli_query($db, $items_sql);

                    // now loop each product and print its own row
                    while($item = mysqli_fetch_assoc($items_res)){
            ?>
           <tr>
    <td>#<?php echo $order['id']; ?></td>
    <td>
        <?php echo $order['first_name']." ".$order['last_name']; ?><br>
        <small><?php echo $order['email']."<br>".$order['phone']; ?></small>
    </td>
    <td><?php echo $item['pname']; ?></td>
    <td><?php echo $item['quantity']; ?></td>
    <td>₹<?php echo $item['price']; ?></td>
    <td>
        <?php if(!empty($item['color'])) { ?>
            <div style="width:20px; height:20px; border:1px solid #ccc; background-color: <?php echo strtolower($item['color']); ?>; border-radius:4px;"></div>
        <?php } else { echo '-'; } ?>
    </td>
    <td>₹<?php echo $order['grand_total']; ?></td>
    <td><?php echo $order['order_date']; ?></td>
    <td><?php echo $order['status']; ?></td>
    <td class="actions">
        <a class="btn btn-success" href="view-order.php?id=<?php echo $order['id'];?>"><i class="fa fa-eye"></i></a>
        <a class="btn btn-primary" href="edit-order.php?id=<?php echo $order['id'];?>"><i class="fas fa-pencil-alt"></i></a>
        <a class="btn btn-danger" href="manage-orders.php?del=<?php echo $order['id'];?>" onclick="return confirm('Are you sure?')"><i class="far fa-trash-alt"></i></a>
    </td>
</tr>

            <?php 
                    } // end product loop
                } // end order loop
            } else { 
            ?>
                <tr><td colspan="10" class="text-center">No records are found.</td></tr>
            <?php } ?>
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
		<script>
    $(document).ready(function() {
        $('.image-popup').magnificPopup({
            type: 'image',
            closeOnContentClick: true,
            mainClass: 'mfp-img-mobile',
            image: {
                verticalFit: true
            }
        });
    });
</script>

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
		<script>
  $(document).ready(function() {
    $('.popup-link').magnificPopup({
      type: 'image',
      closeOnContentClick: true,
      mainClass: 'mfp-img-mobile',
      image: {
        verticalFit: true
      }
    });
  });
</script>

	</body>
</html>