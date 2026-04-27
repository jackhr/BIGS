<?php $page = 'taxi'; ?>
<?php $title = 'Bigs Taxi Services Antigua - Book Online, Reliable and Efficient'; ?>
<?php $description = 'Book your Antigua Taxi online with Bigs. Call us on +1 (268) 773-9900 to book for today.'; ?>
<?php include_once 'includes/header.php'; ?>

	<section class="masthead background-img">
		<div class="background"></div>
		<div class="section-inner-wrap">
			<hgroup>
				<h1>Bigs Taxi Service Antigua.</h1>
				<h3>Get where you're going. On time.</h3>
			</hgroup>
		</div>
	</section>

	<section class="features background-solid">
		<div class="section-inner-wrap">
			<hgroup>
				<h2>Request a Taxi</h2>
			</hgroup>
			<p class="center">Whether you need a taxi from the airport to your hotel, or just a lift to St John's, Bigs has got you covered.<br />Submit the form below and we'll get back to you ASAP.</p>
			<form id="taxi-form">
				<label for="taxi-form-name">Contact Name:</label>
				<input type="text" id="taxi-form-name" name="name" placeholder="John Green" />
				<label for="taxi-form-name">Email - Phone:</label>
				<input type="text" id="taxi-form-email" name="email" placeholder="john@gmail.com" /> - <input type="text" id="taxi-form-phone" name="phone" class="phone" placeholder="7621234" />
				<label for="taxi-form-pickup">From - To:</label>
				<input type="text" id="taxi-form-pickup" name="from" placeholder="Pickup Location" /> - <input type="text" id="taxi-form-destination" name="to" placeholder="Destination" />
				<label for="taxi-form-date">Date - Time:</label>
				<input type="text" id="taxi-form-date" name="date" class="date" readonly="readonly" /> - <input type="text" id="taxi-form-time" name="time" class="time" readonly="readonly" />
				<label for="taxi-form-passengers"># of Passengers:</label>
				<input type="text" id="taxi-form-passengers" name="passengers" class="passengers" value="2" placeholder="2" />
				<label for="taxi-form-details">Details:</label>
				<textarea id="taxi-form-details" name="details" placeholder="Location details, instructions, etc."></textarea><br />
				<a href="#" class="button submit">Submit Request</a>
			</form>
			<div class="clear" />
		</div>
	</section>

	<section class="testimonials background-img">
		<div class="section-inner-wrap">
			<p class="testimonial-box">"Bigs sent someone within minutes, I can always depend on them when I need a taxi."</p>
		</div>
	</section>

	<section class="vehicle-select background-solid">
		<div class="section-inner-wrap">
			<hgroup>
				<h2>Our Taxi Fleet</h2>
			</hgroup>
			<div class="vehicle-select-all-vehicles">
				<?php
					
					$vehicles = mysqli_query($con, "SELECT vehicle, slug FROM vehicles WHERE type = 'taxi' || slug = 'toyota_estima'");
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
