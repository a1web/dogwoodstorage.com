<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $site_name; ?> - RV Storage</title>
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
		<h1>Milton <span class="yel"><acronym title="Recreational Vehicle">RV</acronym> Storage</span></h1>
        <h2>Best place in Northwest Florida to store your RV</h2>
      <p>Great fun on the weekend and vacation but take up so much of the driveway and yard. Keep your RV out of the elements with Dogwood Storage.  With our computerized gate access, on-site management, and lowest monthly rates, Dogwood Storage is the best place in Northwest Florida to store your RV. There is always a manager on duty, so your RV is safe and secure on our property.</p>
      <img src="/assets/images/man-needing-self-storage.png" alt="" />	
		</div>
        
        <div id="rightcol">
		<div>
        <h2>Milton's #1 Storage Facility</h2>
        <h3>RV <span class="yel">Storage</span></h3>
        <ul class="tk-list">
          <li>Un-clutter your yard or driveway. Your neighbors will thank you.</li>
          <li>Store your RV in a safe, convenient location.</li>
          <li>Access your RV whenever you are ready to take that much needed vacation</li>
        </ul>
        <h3>Secure <span class="yel">Self Storage</span></h3>
        <ul class="deep" >
          <li>Drive Up to All Storage Units</li>
          <li>Well Lighted Driveways</li>
          <li>Free 24 Hour Access</li>
          <li>On-Site Managers</li>
        </ul>
      </div>	
		</div>
      
      </div>
      
      <?php include "sharethis.php" ?>
      
      <?php include "footer.php" ?>
    
    </div>

</body>
</html>
