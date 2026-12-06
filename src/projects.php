<?php
$page = 'projects';
require __DIR__ . '/includes/header.php';
?>
<section data-section="projects" aria-labelledby="h-projects">
  <h1 id="h-projects"><?= t('h.projects') ?></h1>
  <p class="muted"><?= t('projects.intro') ?></p>
  <ol class="rows numbered">
    <?php foreach (['p1', 'p2', 'p3', 'p4'] as $i => $k): ?>
      <li>
        <h2 class="h3"><span class="num"><?= sprintf('%02d', $i + 1) ?></span><?= t("$k.t") ?></h2>
        <p><?= t("$k.d") ?></p>
      </li>
    <?php endforeach; ?>
  </ol>
</section>

<section data-section="activities" aria-labelledby="h-activities">
  <h2 id="h-activities"><?= t('h.activities') ?></h2>
  <ul class="rows">
    <li><h3><?= t('a1.t') ?></h3><p><?= t('a1.d') ?></p></li>
  </ul>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
