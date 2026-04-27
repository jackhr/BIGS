<?
// Make sure pages from old site still redirect
if($page=='rentals') {
	switch ($_GET['page']) {
		case "reservations": header('Location: rental-form.php'); break;
		case "faq": header('Location: faq.php'); break;
		case "antigua": header('Location: antigua.php'); break;
	}
}
?>
<? include_once 'connection.php'; ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1" />
	<meta name="description" content="<? echo $description ?>" />
	<title><? echo $title ?></title>
	<link type="text/css" rel="stylesheet" href="style.css" />
	<link type="text/css" rel="stylesheet" href="js/datetimepicker/jquery.datetimepicker.css" />
	<link type="text/css" rel="stylesheet" href="js/validity/jquery.validity.css" />
	<script>
		document.createElement('header');
		document.createElement('footer');
		document.createElement('section');
		document.createElement('hgroup');
		document.createElement('nav');
	</script>
</head>
<body id="<? echo $page ?>-page">

	<div id="nav-overlay"></div>
	<header>
		<div class="section-inner-wrap">
			<a href="index.php" class="logo-link"><img class="logo-color" src="images/bigs-logo.png" width="100" height="67" /><img class="logo-white" src="images/bigs-logo-white.png" width="200" height="67" /></a>
			<nav>
				 <a class="<? if($page=='rentals') echo 'current' ?>" href="index.php"><span>Rentals</span></a
				><a class="<? if($page=='taxi') echo 'current' ?>" href="taxi.php"><span>Taxi</span></a
				><a class="<? if($page=='vip') echo 'current' ?>" href="vip.php"><span>V.I.P.</span></a
				><a class="<? if($page=='antigua') echo 'current' ?>" href="antigua.php"><span>Antigua</span></a
				><a class="<? if($page=='faq') echo 'current' ?>" href="faq.php"><span>F.A.Q.</span></a
				><a class="<? if($page=='contact') echo 'current' ?>" href="contact.php"><span>Contact<span></a>
			</nav>
			<a id="mobile-menu"><img src="images/menu.png" width="40" height="28" /></a>
		</div>
	</header>
