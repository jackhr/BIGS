<?php $page = 'contact'; ?>
<?php $title = 'Contact Bigs Car Rental & Taxi Service'; ?>
<?php $description = 'Send us an email, call our office, or radio us on VHF #68.'; ?>
<?php include_once 'includes/header.php'; ?>

	<section class="masthead background-img">
		<div class="background"></div>
		<div class="section-inner-wrap">
			<hgroup>
				<h1>Contact Bigs Car Rental</h1>
				<h3>The most reliable way to drive Antigua.</h3>
			</hgroup>
		</div>
	</section>

	<section class="features background-solid">
		<div class="section-inner-wrap">
			<hgroup>
				<h2>Contact</h2>
			</hgroup>
			<p>If you'd rather speak with us directly, you can email or call our office in Antigua.</p>
			<h3>Email: <a href="mailto:info@bigscarrental.com">info@bigscarrental.com</a></h3>
			<h3>Office Phone: +1 (268) 562-4901</h3>
			<!-- <h3>Cel Phone 1: +1 (268) 727-1732</h3> -->
			<h3>Cel Phone: +1 (268) 772-9900</h3>
			<h3>VHF Channel: #68</h3>
			<br />
			<h3>Bigs has 2 offices on the island located at:</h3>
			<h4>English Harbour</h4>
			<h4>Pineapple Resort</h4>
			<img id="contact-map" src="images/antigua-map-bigs-offices.gif" width="600" height="400" />
			<div class="clear" />
		</div>
	</section>
<!--
	<script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true"></script>
	    <script>
	function initialize() {
	  var myLatlng = new google.maps.LatLng(-25.363882,131.044922);
	  var mapOptions = {
	    zoom: 4,
	    center: myLatlng
	  }
	  var map = new google.maps.Map(document.getElementById('map'), mapOptions);

	  var marker = new google.maps.Marker({
	      position: myLatlng,
	      map: map,
	      title: 'Hello World!'
	  });
	}

	google.maps.event.addDomListener(window, 'load', initialize);

	    </script> -->

<?php include_once 'includes/footer.php'; ?>
