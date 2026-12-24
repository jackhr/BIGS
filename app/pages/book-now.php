<?php
// Book Now: the HQ Rentals booking steps (the booking box on the home page sends customers here).
$page = 'book-now';
$path = '/book-now';
$title = 'Bigs Car Rental Antigua - Book Vehicle Online Here';
$description = 'Get a quote and book your rental car online easily with Bigs. Call us on +1 (268) 773-9900 to book for today.';
include __DIR__ . '/../partials/header.php';
?>

    <section class="masthead background-img">
        <div class="background"></div>
        <div class="section-inner-wrap">
            <hgroup>
                <h1>Rent Your Vehicle</h1>
                <h3>Complete the steps below to book your rental.</h3>
            </hgroup>
        </div>
    </section>

    <section class="booking background-solid">
        <div class="section-inner-wrap">
            <hgroup>
                <h2>Reservation Form</h2>
            </hgroup>
            <script src="https://bigs-car-rental-2.bigscarrental.com/public/car-rental/integrations/assets/integrator"></script>
            <div
                class="hq-rental-software-integration"
                data-integrator_link="https://bigs-car-rental-2.bigscarrental.com/public/car-rental/integrations"
                data-brand="xpoaimmo-ug8h-escv-ywvj-9s2vctvhv49l"
                data-snippet="reservations"
                data-skip_language=""
                data-rate_type_uuid=""
                data-referral=""
            ></div>
        </div>
    </section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
