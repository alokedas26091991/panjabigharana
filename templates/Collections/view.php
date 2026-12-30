<?php
/**
 * Product collection page template (database-backed).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $category
 */
$this->assign('title', $pageTitle);
$this->start('pageScripts');
?>
  <script src="<?= $this->Url->build('/assets/catalogue.js') ?>"></script>
<?php
$this->end();
$banner = $category->banner ?: 'solid-cotton';
$isCustomBanner = str_contains($banner, '/');
?>
    <?php if ($isCustomBanner) : ?>
    <picture class="page-banner"><img class="inner-image" alt="<?= h($category->name) ?>" src="<?= $this->Url->build('/' . $banner) ?>" width="1920" height="500"></picture>
    <?php else : ?>
    <picture class="page-banner"><source media="(max-width:650px)" srcset="<?= $this->Url->build('/assets/images/banners/' . $banner . '-mobile.jpg') ?>" width="960" height="720"><source media="(max-width:1024px)" srcset="<?= $this->Url->build('/assets/images/banners/' . $banner . '-tablet.jpg') ?>" width="1200" height="540"><img class="inner-image" alt="<?= h($category->name) ?>" src="<?= $this->Url->build('/assets/images/banners/' . $banner . '.jpg') ?>" width="1920" height="500"></picture>
    <?php endif; ?>
    <section class="container range" id="products-section"><small><?php if ($category->bangla_name) : ?><span class="bangla" lang="bn"><?= h($category->bangla_name) ?></span> <?php endif; ?>Punjabi Gharana</small>
      <h1><?= h($category->name) ?></h1>
      <div class="pieces"><?php foreach ($category->products as $item) : ?><article class="design" data-description="<?= h($item->description ?: 'Ask us about colours, sizing and custom details for this design.') ?>">
          <button class="preview" aria-label="View <?= h($item->name) ?>"><img loading="lazy"
              src="<?= $this->Url->build('/' . $item->image) ?>" alt="<?= h($item->name) ?>"></button>
          <h3><?= h($item->name) ?></h3>
          <div><button class="view" aria-haspopup="dialog"><svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M1 12Q12 -4 23 12Q12 28 1 12Z" />
                <circle cx="12" cy="12" r="3" />
              </svg>View</button>
            <button class="ask" aria-haspopup="dialog">Quick Enquiry</button>
          </div>
        </article>
<?php endforeach; ?></div></section>
    <?= $this->element('lookbook_dialog') ?>
