<?php
/**
 * Stores gallery and branch map links section.
 *
 * @var \App\View\AppView $this
 * @var array<int, array<string, string>> $storeLinks
 */
?>
    <section id="stores" class="shops container-fluid" tabindex="-1" aria-label="Our stores">
      <div class="container"><small><span class="bangla" lang="bn">আমাদের বিপণি</span> Visit us in West Bengal</small>
        <h2>Our Stores</h2>
        <div class="views"><button aria-label="Enlarge photo — Daylight storefront with marigold garlands"><img
              loading="lazy" src="<?= $this->Url->build('/assets/images/enhanced/front-8.webp') ?>"
              alt="Daylight storefront with marigold garlands"></button><button
            aria-label="Enlarge photo — Inside the shop"><img loading="lazy" src="<?= $this->Url->build('/assets/images/enhanced/front-4.webp') ?>"
              alt="Inside the shop"></button><button
            aria-label="Enlarge photo — Illuminated Bengali shop sign at night"><img loading="lazy"
              src="<?= $this->Url->build('/assets/images/enhanced/front-6.webp') ?>" alt="Illuminated Bengali shop sign at night"></button><button
            aria-label="Enlarge photo — Shop entrance"><img loading="lazy" src="<?= $this->Url->build('/assets/images/enhanced/front-10.webp') ?>"
              alt="Shop entrance decorated with marigolds"></button></div>
        <nav class="branches" aria-label="Find each shop on Google Maps">
          <?php foreach ($storeLinks as $store) : ?>
          <a href="<?= h($store['url']) ?>"
            target="_blank" rel="noopener" aria-label="<?= h($store['aria']) ?>"><svg
              viewBox="0 0 24 24" aria-hidden="true">
              <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
              <circle cx="12" cy="10" r="3" />
            </svg><span><b><?= h($store['city']) ?></b><?= h($store['name']) ?></span><svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M4 20 20 4M5 4h15v15" />
            </svg></a>
          <?php endforeach; ?>
        </nav>
      </div>
    </section>
    <dialog id="gallery" aria-label="Shop photograph"><img alt=""><button class="close"
        aria-label="Close photo">×</button></dialog>
