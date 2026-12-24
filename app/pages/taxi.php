<?php
/** Taxi: the request form and the taxi fleet (managed in the admin under Vehicles). @var list<array> $vehicles */
$page = 'taxi';
$path = '/taxi';
$title = 'Bigs Taxi Services Antigua - Book Online, Reliable and Efficient';
$description = 'Book your Antigua Taxi online with Bigs. Call us on +1 (268) 773-9900 to book for today.';
$scripts = captcha_script();
include __DIR__ . '/../partials/header.php';
?>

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
            <p class="center">Whether you need a taxi from the airport to your hotel, or just a lift to St John's, Bigs has got you covered.<br>Submit the form below and we'll get back to you ASAP.</p>
<?php $kind = 'taxi'; $label = 'Taxi'; $detailsHint = 'Location details, instructions, etc.'; include __DIR__ . '/../partials/transfer-form.php'; ?>
        </div>
    </section>

    <section class="testimonials background-img">
        <div class="section-inner-wrap">
            <p class="testimonial-box">"Bigs sent someone within minutes, I can always depend on them when I need a taxi."</p>
        </div>
    </section>

<?php $heading = 'Our Taxi Fleet'; include __DIR__ . '/../partials/fleet.php'; ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>
