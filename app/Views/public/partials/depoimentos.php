<?php /** @var array $testimonials */ ?>
<?php if ($testimonials): ?>
<section class="site-section alt" id="depoimentos">
  <div class="container">
    <div class="text-center mb-5"><div class="section-kicker mb-2">Depoimentos</div><h2 class="section-title">O que dizem nossos clientes</h2></div>
    <div class="row g-3">
      <?php foreach ($testimonials as $t): ?>
        <div class="col-md-6 col-lg-4">
          <div class="testimonial-card">
            <div class="stars mb-2"><?= str_repeat('★', max(1, min(5, (int)$t['rating']))) ?></div>
            <p class="small mb-3">“<?= e($t['message']) ?>”</p>
            <div class="d-flex align-items-center gap-2">
              <?php if (!empty($t['photo_path'])): ?>
                <img class="avatar" style="width:32px;height:32px" src="<?= e(medias($t['photo_path'])) ?>" alt="<?= e($t['name']) ?>" loading="lazy">
              <?php else: ?>
                <span class="avatar" style="width:32px;height:32px;font-size:.7rem"><?= e(initials($t['name'])) ?></span>
              <?php endif; ?>
              <div class="small"><strong><?= e($t['name']) ?></strong><div class="text-secondary"><?= e($t['vehicle'] ?: 'Cliente') ?></div></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
