<?php /** @var array $mechanics */ ?>
<?php if ($mechanics): ?>
<section class="site-section alt" id="equipe">
  <div class="container">
    <div class="text-center mb-5"><div class="section-kicker mb-2">Equipe técnica</div><h2 class="section-title">Profissionais qualificados</h2></div>
    <div class="row g-3 justify-content-center">
      <?php foreach ($mechanics as $m): ?>
        <div class="col-6 col-md-4 col-lg-3">
          <div class="team-card">
            <?php if (!empty($m['photo_path'])): ?>
              <img class="team-avatar" src="<?= e(medias($m['photo_path'])) ?>" alt="<?= e($m['name']) ?>" loading="lazy" style="object-fit:cover">
            <?php else: ?>
              <div class="team-avatar"><?= e(initials($m['name'])) ?></div>
            <?php endif; ?>
            <h3 class="h6 mb-1"><?= e($m['name']) ?></h3>
            <div class="small text-secondary"><?= e($m['specialty'] ?: 'Mecânica geral') ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
