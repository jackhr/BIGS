<?php
/** FAQ: every question, in the order set in the admin. @var list<array> $faqs */
$page = 'faq';
$path = '/faq';
$title = 'Frequently Asked Questions - Bigs Car Rental & Taxi Service';
$description = 'Who can drive my rental car in Antigua? Can Bigs deliver my rental car to my hotel? Where may I drive my rental vehicle?';
$schema = ['nodes' => [faq_page_schema($faqs)]];
include __DIR__ . '/../partials/header.php';
?>

    <section class="masthead background-img">
        <div class="background"></div>
        <div class="section-inner-wrap">
            <hgroup>
                <h1>Frequently Asked Questions</h1>
            </hgroup>
        </div>
    </section>

    <section class="features background-solid">
        <div class="section-inner-wrap">
            <hgroup>
                <h2>Questions &amp; Answers</h2>
            </hgroup>
            <p class="faq-intro">Everything you need to know before you pick up your keys. Can't find an answer? <a href="/contact">Get in touch</a>.</p>
            <div class="faq-list">
<?php foreach ($faqs as $faq) { ?>
                <details class="faq-toggle">
                    <summary><?= e($faq['question']) ?></summary>
                    <div class="rich"><?= rich_text_clean((string) $faq['answer']) ?></div>
                </details>
<?php } ?>
            </div>
        </div>
    </section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
