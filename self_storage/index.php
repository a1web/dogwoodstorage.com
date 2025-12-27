<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $site_name; ?> - Self Storage</title>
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
        <h1>Milton <span class="yel">Self-Storage</span></h1>
        <h2>Best Climate-Controlled Mini Warehouses</h2>
				<p>Serving Milton, Florida and the surrounding since 1994, Dogwood Storage has become the trusted warehouse Milton residents and Whiting Field Naval aviators place 
			    their belongings.</p>
			<img src="/assets/images/man-needing-self-storage.png" alt="" />
        </div>
        
        <div id="rightcol">
        <div>
				<h2>Milton's #1 Storage Facility</h2>
				<h3>Our Mini <span class="yel">Warehouses</span></h3>
			<ul class="tk-list" >
				<li>Store securely.</li>
                <li>Conveniently located.</li>
                <li>Easily accessed.</li>
                <li>Cheaper than buying or renting a larger home.</li>
			</ul>
		<h3>Secure <span class="yel">Self Storage</span></h3>
			<ul class="deep">
				<li>Drive Up to All Storage Units</li>
				<li>Well Lighted Driveways</li>
				<li>Free 24 Hour Access</li>
				<li>On-Site Managers</li>
			</ul>
				<h3>Flexible Payment Plans</h3>
			<ul class="deep">
				<li>Lowest monthly rates in Milton</li>
				<li>No deposit options</li>
				<li>1<sup>st</sup> Month <b>FREE</b> option</li>
				<li>Rent Month to Month</li>
			</ul>

			<h3>Secure Storage</h3>
			<ul class="deep">
				<li>Computerized gate access</li>
				<li>Security Fenced</li>
				<li>Nighttime illuminated</li>
				<li>On-site management</li>
				<li>Thick cinder block exterior walls</li>
				<li>Fire retardent warehouse partitions</li>
			</ul>
		</div>
        </div>
      
      </div>
      
      <?php include "sharethis.php" ?>
      
      <?php include "footer.php" ?>
    
    </div>

</body>
</html>
