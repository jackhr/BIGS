<?php
/** VIP escort: the request form and the VIP fleet (managed in the admin under Vehicles). @var list<array> $vehicles */
$page = 'vip';
$path = '/vip';
$title = 'Bigs VIP Services Antigua - Private Jet / Yacht Transfer - Book Online';
$description = 'Reserve a VIP Escort in Antigua online here with Bigs. Call us on +1 (268) 773-9900 to book for today.';
$scripts = captcha_script();
include __DIR__ . '/../partials/header.php';
?>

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
            <p class="center">Bigs offers high-quality low-key transfers for VIPs, from yacht to jet, or villa to club.<br>Submit the form below and we'll get back to you ASAP.</p>
<?php $kind = 'vip'; $label = 'VIP Escort'; $detailsHint = 'Yacht, client name, etc.'; include __DIR__ . '/../partials/transfer-form.php'; ?>
        </div>
    </section>

    <section class="testimonials background-img">
        <div class="section-inner-wrap">
            <p class="testimonial-box">"Professional and efficient service. I use Bigs whenever any of my clients are in Antigua."</p>
        </div>
    </section>

<?php $heading = 'Our VIP Fleet'; include __DIR__ . '/../partials/fleet.php'; ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>
