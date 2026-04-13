<?php
$filename = '';
$name = '';
if(isset($_POST['data'])){
	$files = glob('output/*'); 
	foreach($files as $file){ 
		if(is_file($file)) {
			unlink($file); 
		}
	}
	$PNG_WEB_DIR = 'output/';
	include "qrlib.php";    
	$filename = $PNG_WEB_DIR.$_POST['data'].'.png';
	$name = $_POST['data'];
	QRcode::png($_POST['data'], $filename , 'H',10, 1);    
}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>QR Code Generator</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="shortcut icon" href="logo.png" type="image/x-icon">
		<link href="bootstrap.min.css" rel="stylesheet">
		<script src="bootstrap.bundle.min.js"></script>
	</head>
	
<body>
	<div class="container-fluid p-1 bg-dark text-white text-center">
		<h1 class='mb-0' ><label class='text-danger' >CPSU</label> - <label class='text-success' >eTrack</label></h1>
		<p>Quick Response Code Generator</p> 
	</div>
  
	<div class="container m-5">
		<div class="row">
			<div class="col-sm-6">
				<form action='index.php' method='post' >
					<div class='mb-3' >
						<input type='text' name='data' class='form-control' placeholder='Enter ID Number' >
					</div>
					<div class='mb-3' >
						<button class='btn btn-primary' type='submit' >GENERATE</button>
					</div>
				</form>
			</div>
			
			<div class="col-sm-6">
				<center>
					<?php   echo '<img src="'.$filename.'" />';   ?>
					<p><?php echo $name; ?></p>
				</center>
			</div>
		</div>
	</div>
</body>
</html>
