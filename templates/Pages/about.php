<?php
/**
 * About Us page template.
 *
 * @var \App\View\AppView $this
 */
$this->assign('title', $pageTitle);
$this->start('storyCss');
?>
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/story.css') ?>">
<?php
$this->end();
$this->start('pageScripts');
?>
  <script src="<?= $this->Url->build('/assets/gallery.js') ?>"></script>
<?php
$this->end();
?>
    <picture class="page-banner">
      <source media="(max-width:650px)" srcset="<?= $this->Url->build('/assets/images/banners/about-banner-mobile.jpg') ?>" width="960" height="720">
      <source media="(max-width:1024px)" srcset="<?= $this->Url->build('/assets/images/banners/about-banner-tablet.jpg') ?>" width="1200"
        height="540">
      <img class="inner-image" src="<?= $this->Url->build('/assets/images/banners/about-banner.jpg') ?>" width="1920" height="500" alt="About Us">
    </picture>
    <section class="pg-edit history">
      <div class="container split">
        <figure><img src="<?= $this->Url->build('/assets/images/enhanced/front-8.webp') ?>" alt="The Bengali sign above our entrance"><img
            src="<?= $this->Url->build('/assets/images/enhanced/product-1.webp') ?>" alt="Needlework around two Panjabi collars">
          <figcaption>SINCE <b>2004</b></figcaption>
        </figure>
        <div><small><span class="bangla" lang="bn">আমাদের গল্প</span> About Punjabi Gharana</small>
          <h1>Rooted in Bengal <em>Made for you.</em></h1>
          <p>Since 2004, families have come to Punjabi Gharana to choose what they’ll wear for Puja, weddings and the
            gatherings in between.</p>
          <p>Some arrive with a swatch to match a wedding sari. Others know only that they want a light cotton Panjabi
            for a long day of visiting pandals. We start there, then work through the fabric, fit and finish together.
          </p>
          <a class="ed-link" href="<?= $this->Url->build('/#products-section') ?>">Explore our products</a><a href="#stores">Visit our
            stores</a>
        </div>
      </div>
    </section>
    <section class="pg-edit details">
      <div class="container"><small><span class="bangla" lang="bn">আপনার পছন্দে</span> Custom Panjabis</small>
        <h2>From fabric to final fit</h2>
        <div class="steps">
          <article><img loading="lazy" src="<?= $this->Url->build('/assets/images/enhanced/product-3.webp') ?>" alt="Choose the fabric">
            <h3>Choose the fabric</h3>
            <p>Compare colours side by side and feel the weight of the cloth before you choose.</p>
          </article>
          <article><img loading="lazy" src="<?= $this->Url->build('/assets/images/enhanced/product-26.webp') ?>" alt="Pick the details">
            <h3>Pick the details</h3>
            <p>Start with a simple collar or carry the embroidery down the front and across the cuffs.</p>
          </article>
          <article><img loading="lazy" src="<?= $this->Url->build('/assets/images/enhanced/front-4.webp') ?>" alt="Talk through the fit">
            <h3>Talk through the fit</h3>
            <p>Tell us how you like the sleeves, length and shoulders to sit. Bring a favourite Panjabi for reference.
            </p>
          </article>
        </div>
      </div>
    </section>
    <?= $this->element('craft_aside') ?>
    <?= $this->element('stores_section') ?>
