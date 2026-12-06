<?php
$page = 'education';
require __DIR__ . '/includes/header.php';
?>
<section data-section="education" aria-labelledby="h-education">
  <h1 id="h-education"><?= t('h.education') ?></h1>
  <dl class="rows facts">
    <?php foreach (['uni', 'school', 'major', 'year', 'prev', 'lang'] as $k): ?>
      <div><dt><?= t("ed.$k.k") ?></dt><dd><?= t("ed.$k.v") ?></dd></div>
    <?php endforeach; ?>
  </dl>
</section>

<section data-section="subjects" aria-labelledby="h-subjects">
  <h2 id="h-subjects"><?= t('h.subjects') ?></h2>
  <p class="muted"><?= t('subjects.intro') ?></p>
  <ul class="rows">
    <?php foreach (['s1', 's2', 's3', 's4', 's5'] as $k): ?>
      <li><h3><?= t("$k.t") ?></h3><p><?= t("$k.d") ?></p></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
