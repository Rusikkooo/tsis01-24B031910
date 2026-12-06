<?php
$page = 'contact';
require __DIR__ . '/includes/header.php';
?>
<section data-section="contact" aria-labelledby="h-contact">
  <h1 id="h-contact"><?= t('h.contact') ?></h1>
  <p class="lead-plain"><?= t('contact.text') ?></p>
  <p><a class="btn btn-solid" href="https://github.com/Rusikkooo" target="_blank" rel="noopener noreferrer"><?= t('contact.btn') ?></a></p>
</section>

<section data-section="privacy" aria-labelledby="h-privacy">
  <h2 id="h-privacy"><?= t('h.privacy') ?></h2>
  <div class="prose">
    <p><?= t('privacy.p1') ?></p>
    <p><?= t('privacy.p2') ?></p>
    <p><?= t('privacy.p3') ?></p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
