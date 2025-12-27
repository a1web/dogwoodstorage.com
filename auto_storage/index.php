<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $site_name; ?> - Auto Storage</title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="<?php echo $site_keywords; ?>" />
	<meta name="description" content="<?php echo $site_keywords; ?>" />
	<meta name="author" content="<?php echo $site_author; ?>" />
	<link rel="shortcut icon" href="http://www.a1webconsulting.com/favicon.ico" type="image/x-icon" />
	<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />

</head>

<body>
	
    <div id="wrapper">
      
      <?php include "header.php" ?>
      
      <?php include "top-bar.php" ?>
      
      <div id="content_container">
        
        <div id="leftcol">
        <h1>Milton FL <span class="yel">Auto Storage</span></h1>
        <h2>Safest place to park your auto in Northwest Florida</h2>
				<p>Garage getting too stuffed for your car? Keep your Vehicle safe in our outdoor lot.  With computerized gate access, fence, lighting, and onsite management, Dogwood Storage is the safest place to store your auto in Northwest Florida!

</p>
			<img src="/assets/images/car-in-garage.jpg" alt="" />
			
		</div>
        
        <div id="rightcol">
        <h2>Milton Fl's Auto Storage Facility</h2>
				<h3>Our Mini <span class="yel">Warehouses</span></h3>
			<ul class="deep" >
				<li>Drive Up to All Storage Units</li>
				<li>Well Lighted Driveways</li>
				<li>Free 24 Hour Access</li>
				<li>On-Site Managers</li>
			</ul>
			<h3>Car <span class="yel"> Storage</span></h3>
			<ul class="tk-list" >
                <li>Make room in your driveway</li>
                <li>Store your vehicle securely</li>
                <li>Keep your car safe from the elements</li>
                <li>Burglar-proof your car by storing with us</li>
			</ul>
			
		</div>
      
      </div>
      
      <?php include "sharethis.php" ?>
      
      <?php include "footer.php" ?>
    
    </div>

</body>
</html>
