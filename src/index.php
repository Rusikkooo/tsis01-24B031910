<?php
$page = 'index';
require __DIR__ . '/includes/header.php';
$skills = ['cplusplus' => 'C++', 'python' => 'Python', 'javascript' => 'JavaScript', 'html5' => 'HTML', 'css' => 'CSS',
           'sql' => 'SQL', 'dart' => 'Dart', 'flutter' => 'Flutter', 'git' => 'Git', 'github' => 'GitHub'];
?>
<section class="hero" data-section="intro" aria-labelledby="h-intro">
  <div class="hero-text">
    <h1 id="h-intro"><?= t('hero.title') ?></h1>
    <div class="intro-card">
      <p class="who"><?= t('name') ?></p>
      <p class="meta"><?= t('hero.meta') ?></p>
      <ul class="tags">
        <li><?= t('tag1') ?></li><li><?= t('tag2') ?></li><li><?= t('tag3') ?></li>
      </ul>
    </div>
    <p><a class="btn btn-solid" href="<?= url('projects.php') ?>"><?= t('btn.projects') ?></a></p>
  </div>
  <img class="hero-photo" src="assets/img/ruslan.jpg" width="720" height="880" alt="<?= t('hero.alt') ?>">
</section>

<section class="skills" aria-labelledby="h-skills">
  <div class="skills-bg" aria-hidden="true">
    <?php foreach ([1, 2] as $row): ?>
      <div class="skills-line<?= $row === 2 ? ' rev' : '' ?>">
        <?php for ($i = 0; $i < 2; $i++): ?><span><?= implode('</span><span>', $skills) ?></span><?php endfor; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <h2 id="h-skills"><?= t('h.skills') ?></h2>
  <p class="muted"><?= t('skills.text') ?></p>
  <ul class="skill-list">
    <?php foreach ($skills as $icon => $name): ?>
      <li><span class="icon" aria-hidden="true"><?= file_get_contents(__DIR__ . "/assets/img/skills/$icon.svg") ?></span><?= $name ?></li>
    <?php endforeach; ?>
  </ul>
</section>

<section data-section="plans" aria-labelledby="h-plans">
  <h2 id="h-plans"><?= t('h.plans') ?></h2>
  <ul class="rows">
    <?php foreach (['pl1', 'pl2', 'pl3'] as $k): ?>
      <li><h3><?= t("$k.t") ?></h3><p><?= t("$k.d") ?></p></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
