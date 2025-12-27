<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php"
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>About <?php echo $site_name; ?></title>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<meta name="keywords" content="<?php echo $site_keywords; ?>" />
<meta name="description" content="<?php echo $site_keywords; ?>" />
<meta name="author" content="<?php echo $site_author; ?>" />
<link rel="shortcut icon" href="<?php echo $site_favicon ?>" type="image/x-icon" />
<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
</head>
<body>
<div id="wrapper">
	<?php include "header.php" ?>
	<?php include "nav-top.php" ?>
	<div id="content">
		<h1>About <?php echo $site_name; ?></h1>
		<p>Dogwood Storage was established by respected citizen, Ralph Carver. Mr. Carver was known for helping impoverished families and widows find employment and housing all across Northwest Florida. Upon his death he willed the storage facility to his daughter. Her and her son continue to run the storage complex to this day and keep it modernized. The rates of Dogwood Storage have changed very little over the years in keeping with Ralph's desire to offer a good service at a good price.</p>
		<h2>Contact information</h2>
		<p>Please feel free to contact <a href="/contact/">Dogwood Storage</a>.</p>
		<br style="clear: both;" />
	</div>
	<?php include "footer.php" ?>
</div>
</body>
</html>
