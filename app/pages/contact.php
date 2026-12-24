<?php
$page = 'contact';
$path = '/contact';
$title = 'Contact Bigs Car Rental & Taxi Service';
$description = 'Send us an email, call our office, or radio us on VHF #68.';
include __DIR__ . '/../partials/header.php';
?>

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
            <h3>Office Phone: <a href="tel:+12685624901">+1 (268) 562-4901</a></h3>
            <h3>Cel Phone: <a href="tel:+12687729900">+1 (268) 772-9900</a></h3>
            <h3>VHF Channel: #68</h3>
            <h3 class="offices-heading">Bigs has 2 offices on the island located at:</h3>
            <h4>English Harbour</h4>
            <h4>Pineapple Resort</h4>
            <img id="contact-map" src="<?= e(asset('img/antigua-map-bigs-offices.gif')) ?>" width="600" height="400" alt="Map of Antigua showing the Bigs offices at English Harbour and Pineapple Resort">
        </div>
    </section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
