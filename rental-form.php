<? $page = 'rentalform'; ?>
<? $title = 'Bigs Car Rental Antigua - Book Vehicle Online Here'; ?>
<? $description = 'Get a quote and book your rental car online easily with Bigs. Call us on +1 (268) 773-9900 to book for today.'; ?>
<? include_once 'includes/header.php'; ?>

	<section class="masthead background-img">
		<div class="background"></div>
		<div class="section-inner-wrap">
			<hgroup>
				<h1>Rent Your Vehicle</h1>
				<h3>Complete the steps below to send us a rental request.</h3>
			</hgroup>
		</div>
	</section>

	<section class="rental-form-section vehicle-select background-solid current" data-section-index="1">
		<div class="section-inner-wrap">
			<hgroup class="form-section-header">
				<h2>1. Select Your Vehicle</h2>
				<h3 id="preview-vehicle"></h3>
			</hgroup>
			<div class="rental-form-section-content">
				<nav class="vehicle-select">
					<a class="current" href="#" id="vehicletype-all">All</a> |
					<a href="#" id="vehicletype-compact">Compact</a> |
					<a href="#" id="vehicletype-midsize">Mid Size</a> |
					<a href="#" id="vehicletype-jeep">Jeep</a> |
					<a href="#" id="vehicletype-truck">Truck</a> |
					<a href="#" id="vehicletype-van">Van</a> |
					<a href="#" id="vehicletype-luxury">Luxury</a>
				</nav>
				<select class="vehicle-select">
					<option value="all" selected="selected">All Vehicles</option>
					<option value="compact">Compact Vehicles</option>
					<option value="midsize">Mid Size Vehicles</option>
					<option value="jeep">Jeeps</option>
					<option value="truck">Trucks</option>
					<option value="van">Vans</option>
					<option value="luxury">Luxury Vehicles</option>
				</select>
				<div class="vehicle-select-all-vehicles">
					<?	
						if ($result = mysqli_query($con, "SELECT * FROM vehicles WHERE showing!='0' && type!='vip' && type!='taxi' ORDER BY price_day, vehicle")) {
							$vehicles = $result;
							$rows = array();
							while ($row = mysqli_fetch_assoc($vehicles)) { $rows[] = $row; }
						} else {
							echo 'error';
						}
					?>
					<? foreach($rows as $vehicle) : ?>
						<div class="vehicle-select-car vehicletype-<? echo $vehicle['type']; ?> <? echo $vehicle['slug']==$_GET[v] ? 'selected' : ''; ?>"
							data-vehiclename="<? echo $vehicle['vehicle'] ?>"
							data-vehicleslug="<? echo $vehicle['slug'] ?>"
							data-vehicletype="<? echo $vehicle['type'] ?>"
							data-vehiclepriceday="<? echo $vehicle['price_day'] ?>"
							data-vehiclepricetwoday="<? echo $vehicle['price_twoday'] ?>"
							data-vehiclepriceweek="<? echo $vehicle['price_week'] ?>">

							<h4><? echo $vehicle['vehicle']; ?></h4>

							<img src="images/vehicles/<? echo $vehicle['slug']; ?>.jpg" width="250" height="125" />
							<table><tr>
								<td title="Holds 5 People"><img src="images/icon/people.png" width="20" height="20" /> <? echo $vehicle['people']; ?></td>
								<td title="4-Wheel Drive"><img src="images/icon/4wd.png" width="20" height="20" /> <? echo $vehicle['4wd'] ? '4wd' : '2wd'; ?></td>
								<td title="<? echo $vehicle['manual'] ? 'Automatic or Manual' : 'Automatic'; ?> Transmission"><img src="images/icon/transmission.png" width="20" height="20" /> <? echo $vehicle['manual'] ? 'a/m' : 'a'; ?></td>
							</tr></table>
							<table class="price">
								<tr><? if($vehicle['price_twoday']): ?><td><img src="images/icon/price.png" width="20" height="20" /> us$<? echo $vehicle['price_twoday'] ?> per Day</td><? endif; ?></tr>
								<tr><? if($vehicle['price_day']): ?><td><img src="images/icon/price.png" width="20" height="20" /> us$<? echo $vehicle['price_day'] ?> (Single Day)</td><? endif; ?></tr>
							</table>
							<input class="vehicle-slug" type="hidden" value="<? echo $vehicle['slug']; ?>" />
						</div>
					<? endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="rental-form-section details background-solid" data-section-index="2">
		<div class="section-inner-wrap">
			<hgroup class="form-section-header">
				<h2>2. Enter Your Details</h2>
				<h3 id="preview-details"></h3>
			</hgroup>
			<div class="rental-form-section-content">

				<form>
					<label for="rental-form-pickup">Pick Up &nbsp;-&nbsp; Return:</label>
					<? $itinS = $_GET[itinS] ? new DateTime($_GET[itinS]) : new DateTime('tomorrow');  ?>
					<input type="text" id="rental-form-pickup" name="fromdate" class="date date-range start" value="<? echo $itinS->format('m/d/Y'); ?>" readonly="readonly" />
					-
					<input type="text" id="rental-form-dropoff" name ="todate" class="date date-range end" value="<? echo $_GET[itinE]; ?>" readonly="readonly" />
					<label for="rental-form-pickuploc">Pick Up Location:</label>
					<select id="rental-form-pickuploc" name="pickuploc">
						<option id="rental-form-pickuploc-englishharbour">English Harbour Office</option>
						<option id="rental-form-pickuploc-pineapple">Pineapple Office</option>
						<option id="rental-form-pickuploc-airport">Airport</option>
						<option id="rental-form-pickuploc-hotel">Your Hotel</option>
						<option id="rental-form-pickuploc-other">Other</option>
					</select>
					<br />
					<input type="text" class="rental-form-pickuploc-details" name="pickuplocairportdetails" id="rental-form-pickuploc-airport-details" placeholder="Flight # / Arrival Time" />
					<input type="text" class="rental-form-pickuploc-details" name="pickuplochoteldetails" id="rental-form-pickuploc-hotel-details" placeholder="Hotel Name" />
					<input type="text" class="rental-form-pickuploc-details" name="pickuplocotherdetails" id="rental-form-pickuploc-other-details" placeholder="Another Location" />

					<label for="rental-form-name">Contact Name</label>
					<input type="text" id="rental-form-name" name="name" placeholder="John Green" />

					<label for="rental-form-email">Email &nbsp;-&nbsp; Phone:</label>
					<input type="text" id="rental-form-email" name="email" class="email" placeholder="john@gmail.com" />
					-
					<input type="text" id="rental-form-phone" name="phone" placeholder="+447803924762" />

					<label for="rental-form-licencenumber">Driving License Number &nbsp;-&nbsp; Expiration Date:</label>
					<input type="text" id="rental-form-licencenumber" name="licensenum" placeholder="GREEN708271SM9BN" />
					-
					<input type="text" id="rental-form-licenseexpiration" name="licenseexp" class="date" placeholder="04/18/2018" readonly="readonly" /><br />
					<a href="#" class="button submit">Continue</a>
				</form>

			</div>
		</div>
	</section>

	<section class="rental-form-section add-ons background-solid" data-section-index="3">
		<div class="section-inner-wrap">
			<hgroup class="form-section-header">
				<h2>3. Choose Your Add-Ons</h2>
				<h3 id="preview-addons"></h3>
			</hgroup>
			<div class="rental-form-section-content">

				<form>
					<label>Insurance Coverage:</label>
					<label class="radio"><input type="radio" id="rental-form-insurancenone"
						name="insurance"
						value="No"
						data-preview-text="No Insurance"
						data-insuranceprice="0" checked />No Insurance</label><br />
					<label class="radio"><input type="radio" id="rental-form-insurancecar"
						name="insurance"
						value="Yes"
						data-preview-text="Car Insurance"
						data-insuranceprice="10" />Car Insurance - us$10 per Day</label><br />
					<label class="radio"><input type="radio" id="rental-form-insurancejeep"
						name="insurance"
						value="Yes"
						data-preview-text="Jeep Insurance"
						data-insuranceprice="15" />Jeep Insurance - us$15 per Day</label><br />
					<label class="radio"><input type="radio" id="rental-form-insurancevan"
						name="insurance" value="Yes"
						data-preview-text="Van Insurance"
						data-insuranceprice="20" />Truck / Van Insurance - us$20 per Day</label><br />
					<label class="radio"><input type="radio" id="rental-form-insuranceluxury"
						name="insurance"
						value="Yes"
						data-preview-text="Luxury Insurance"
						data-insuranceprice="20" />Luxury Insurance - us$20 per Day</label>
					<label>Add-Ons:</label>
					<label class="radio"><input type="checkbox" id="rental-form-childseat" data-preview-text="a Child Seat" name="childseat" value="Yes" />Child Seat - us$5 per Day</label><br />
					<label class="radio"><input type="checkbox" id="rental-form-gps" data-preview-text="a GPS" name="gps" value="Yes" />GPS - us$5 per Day</label><br />
					<a href="#" class="button submit">Continue</a>
				</form>

			</div>
		</div>
	</section>

	<section class="rental-form-section submit background-solid" data-section-index="4">
		<div class="section-inner-wrap">
			<hgroup class="form-section-header">
				<h2>4. Submit Your Request</h2>
				<!-- <h3>us$<span id="rental-form-overview-total">400</span>.00 Total</h3> -->
				<h3></h3>
			</hgroup>
			<div class="rental-form-section-content">
				<br />
				<img id="rental-form-overview-image" src="images/vehicles/kia_picanto.jpg" width="250" height="125" />
				<h3><span id="rental-form-overview-vehicle">Vehicle Name</span> - <span id="rental-form-overview-vehicleprice">us$50 per Day</span></h3>
				<h4 id="rental-form-overview-insurance">With No Insurance</h4>
				<h4 id="rental-form-overview-childseat">With a Child Seat - us$5 per Day</h4>
				<h4 id="rental-form-overview-gps">With a GPS - us$5 per Day</h4>
				<h5>=</h5>
				<h3>us$<span id="rental-form-overview-dayprice">60</span> per Day</h3>
				<h4>For <span id="rental-form-overview-daycount">5 Days</span></h4>
				<h5>=</h5>
				<h3>us$<span id="rental-form-overview-total">400</span> Total</h3>
				<p>The required driving permit cost of US$20 (US$22 by card) is not reflected in the above total.<br />Bigs provides this for all customers.</p>
				<form>
					<a href="#" class="button submit">Submit Rental Request</a>
					<input type="hidden" id="rental-form-vehicle-selected" name="v" value="None" />
					<input type="hidden" id="rental-form-quote-total" name="quote" value="0" />
				</form>
				<p class="smallprint"><br />The vehicle models pictured may vary from those available.<br />This request is not a final booking, we'll email you to complete your reservation.</p>
			</div>
		</div>
	</section>

<? include_once 'includes/footer.php'; ?>
