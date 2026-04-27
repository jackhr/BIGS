<?php $page = 'vip'; ?>
<?php $title = 'Bigs VIP Services Antigua - Private Jet / Yacht Transfer - Book Online'; ?>
<?php $description = 'Reserve a VIP Escort in Antigua online here with Bigs. Call us on +1 (268) 773-9900 to book for today.'; ?>
<?php include_once 'includes/header.php'; ?>

	<section class="masthead background-img">
		<div class="background"></div>
		<div class="section-inner-wrap">
			<hgroup>
				<h1>Bigs VIP Escort Antigua</h1>
				<h3>For those who require efficient and low-key transport.</h3>
			</hgroup>
		</div>
	</section>

	<section class="features background-solid">
		<div class="section-inner-wrap">
			<hgroup>
				<h2>Request a VIP Escort</h2>
			</hgroup>
			<p class="center">Bigs offers high-quality low-key transfers for VIPs, from yacht to jet, or villa to club.<br />Submit the form below and we'll get back to you ASAP.</p>
			<form id="vip-form">
				<label for="vip-form-name">Contact Name:</label>
				<input type="text" id="vip-form-name" name="name" placeholder="John Green" />
				<label for="vip-form-name">Email - Phone:</label>
				<input type="text" id="vip-form-email" name="email" placeholder="john@gmail.com" /> - <input type="text" id="vip-form-phone" name="phone" class="phone" placeholder="7621234" />
				<label for="vip-form-pickup">From - To:</label>
				<input type="text" id="vip-form-pickup" name="from" placeholder="Pickup Location" /> - <input type="text" id="vip-form-destination" name="to" placeholder="Destination" />
				<label for="vip-form-date">Date - Time:</label>
				<input type="text" id="vip-form-date" name="date" class="date" readonly="readonly" /> - <input type="text" id="vip-form-time" name="time" class="time" readonly="readonly" />
				<label for="vip-form-passengers"># of Passengers:</label>
				<input type="text" id="vip-form-passengers" name="passengers" class="passengers" value="2" placeholder="2" />
				<label for="vip-form-details">Details:</label>
				<textarea id="vip-form-details" name="details" placeholder="Yacht, client name, etc."></textarea><br />
				<a href="#" class="button submit">Submit Request</a>
			</form>
			<div class="clear" />
		</div>
	</section>

	<section class="testimonials background-img">
		<div class="section-inner-wrap">
			<p class="testimonial-box">"Professional and efficient service. I use Bigs whenever any of my clients are in Antigua."</p>
		</div>
	</section>

	<section class="vehicle-select background-solid">
		<div class="section-inner-wrap">
			<hgroup>
				<h2>Our VIP Fleet</h2>
			</hgroup>
			<div class="vehicle-select-all-vehicles">
				<?
					$vehicles = mysqli_query($con, "SELECT vehicle, slug FROM vehicles WHERE type = 'vip' || slug = 'toyota_prado' || slug = 'toyota_hiace' ");
					if($vehicles === false) {
						// Handle failure - log the error, notify administrator, etc.
						echo 'error';
					} else {
						$rows = array();
						while ($row = mysqli_fetch_assoc($vehicles)) { $rows[] = $row; }
					}
				?>
				<?php foreach($rows as $vehicle) : ?>
					<div class="vehicle-select-car">
						<h4><?php echo $vehicle['vehicle']; ?></h4>
						<img src="images/vehicles/<?php echo $vehicle['slug']; ?>.jpg" width="250" height="125" />
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

<?php include_once 'includes/footer.php'; ?>
