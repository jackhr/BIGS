<?php
/* Page footer. $page is set by the page (see header.php). */
$footerNav = ['/' => ['rentals', 'Rentals'], '/taxi' => ['taxi', 'Taxi'], '/vip' => ['vip', 'V.I.P.'],
    '/antigua' => ['antigua', 'Antigua'], '/faq' => ['faq', 'F.A.Q.'], '/contact' => ['contact', 'Contact']];
?>
    <footer>
        <div class="section-inner-wrap">

            <p><a class="button invert" href="mailto:info@bigscarrental.com">info@bigscarrental.com</a></p>
            <p class="tel"><a href="tel:+12685624901">+1 (268) 562-4901</a> &nbsp; | &nbsp; VHF #68 &nbsp; | &nbsp; <a href="tel:+12687729900">+1 (268) 772-9900</a></p>

            <nav>
<?php foreach ($footerNav as $href => [$key, $label]) { ?>
                <a class="<?= ($page ?? '') === $key ? 'current' : '' ?>" href="<?= e($href) ?>"><span><?= e($label) ?></span></a>
<?php } ?>
            </nav>
            <p class="smallprint copyright">&copy; <?= e(date('Y')) ?> Bigs Car Rental</p>
        </div>
    </footer>

</body>
</html>
