<?php include("contctn.php");
if(isset($_POST['category_id'])&&$_POST['category_id']!=''){

$category_id=$_POST["category_id"];
	$result = mysqli_query($db,"select * from subcategory where cid=$category_id");
?>
<option value=" ">Select SubCategory</option>
<?php
while($row = mysqli_fetch_array($result)) {
?>
	<option value="<?php echo $row["id"];?>"><?php echo $row["subcategory"];?></option>
<?php
} }?>
