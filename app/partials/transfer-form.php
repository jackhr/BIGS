<?php
/*
 * The taxi / VIP escort request form (sent as JSON to /api/<kind> by public/assets/js/site.js; checked and emailed
 * by transfer_request_send() in app/data/forms.php).
 * @var string $kind taxi|vip @var string $label "Taxi" or "VIP Escort" @var string $detailsHint placeholder of Details
 */
$id = static fn (string $field): string => $kind . '-form-' . $field;
$tomorrow = new DateTimeImmutable('tomorrow');
?>
<form id="<?= e($kind) ?>-form" class="request-form" action="/api/<?= e($kind) ?>" method="post" data-request-form data-label="<?= e($label) ?>" novalidate>
    <div class="form-grid">
        <div class="field field-wide">
            <label for="<?= e($id('name')) ?>">Contact name</label>
            <input type="text" id="<?= e($id('name')) ?>" name="name" placeholder="John Green" maxlength="120" autocomplete="name" required>
        </div>
        <div class="field">
            <label for="<?= e($id('email')) ?>">Email</label>
            <input type="email" id="<?= e($id('email')) ?>" name="email" placeholder="john@gmail.com" maxlength="190" autocomplete="email" required>
        </div>
        <div class="field">
            <label for="<?= e($id('phone')) ?>">Phone <span class="optional">(optional)</span></label>
            <input type="tel" id="<?= e($id('phone')) ?>" name="phone" placeholder="+1 268 762 1234" maxlength="30" autocomplete="tel">
        </div>
        <div class="field">
            <label for="<?= e($id('pickup')) ?>">Pick up from</label>
            <input type="text" id="<?= e($id('pickup')) ?>" name="from" placeholder="Airport, hotel, marina…" maxlength="200" required>
        </div>
        <div class="field">
            <label for="<?= e($id('destination')) ?>">Going to</label>
            <input type="text" id="<?= e($id('destination')) ?>" name="to" placeholder="Destination" maxlength="200" required>
        </div>
        <div class="field">
            <label for="<?= e($id('date')) ?>">Date</label>
            <input type="date" id="<?= e($id('date')) ?>" name="date" min="<?= e($tomorrow->format('Y-m-d')) ?>" max="<?= e($tomorrow->modify('+1 year -1 day')->format('Y-m-d')) ?>" required>
        </div>
        <div class="field field-pair">
            <div class="field">
                <label for="<?= e($id('time')) ?>">Time</label>
                <input type="time" id="<?= e($id('time')) ?>" name="time" step="900" required>
            </div>
            <div class="field">
                <label for="<?= e($id('passengers')) ?>">Passengers</label>
                <input type="number" id="<?= e($id('passengers')) ?>" name="passengers" value="2" min="1" max="99" required>
            </div>
        </div>
        <div class="field field-wide">
            <label for="<?= e($id('details')) ?>">Details <span class="optional">(optional)</span></label>
            <textarea id="<?= e($id('details')) ?>" name="details" rows="4" placeholder="<?= e($detailsHint) ?>" maxlength="2000"></textarea>
        </div>
    </div>
    <div class="form-hp" aria-hidden="true"><input type="text" name="<?= e(FORM_HONEYPOT) ?>" value="" tabindex="-1" autocomplete="off"></div>
    <div class="form-foot">
        <?php include __DIR__ . '/captcha.php'; ?>
        <div class="form-status" role="status" aria-live="polite"></div>
        <button type="submit" class="button submit"<?= captcha_enabled() ? ' disabled' : '' ?>>Send request</button>
        <p class="form-note">The earliest online booking is tomorrow. To book for today, call <a href="tel:+12687729900">+1 (268) 772-9900</a>.</p>
    </div>
</form>
