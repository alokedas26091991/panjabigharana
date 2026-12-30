<?php
/**
 * Home page template.
 *
 * @var \App\View\AppView $this
 * @var array<int, array<string, string>> $heroSlides
 * @var array<string, array<string, mixed>> $collections
 * @var array<int, array<string, string>> $galleryTiles
 */
$this->assign('title', $pageTitle);
$this->start('heroCss');
?>
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/vendor/bootstrap-carousel.css') ?>">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/hero.css') ?>">
<?php
$this->end();
$this->start('storyCss');
?>
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/story.css') ?>">
<?php
$this->end();
$this->start('welcomeDialog');
?>
  <dialog id="welcome" aria-label="Welcome to Punjabi Gharana">
    <img src="<?= $this->Url->build('/assets/images/opens-on-loads.jpeg') ?>" alt="Punjabi Gharana, Singur, Hooghly. Call 9836116907.">
    <button class="close" aria-label="Close welcome image" autofocus>×</button>
  </dialog>
<?php
$this->end();
$this->start('pageScripts');
?>
  <script src="<?= $this->Url->build('/assets/vendor/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= $this->Url->build('/assets/hero.js') ?>"></script>
  <script src="<?= $this->Url->build('/assets/gallery.js') ?>"></script>
  <script src="<?= $this->Url->build('/assets/catalogue.js') ?>"></script>
  <script src="<?= $this->Url->build('/assets/editorial.js') ?>"></script>
<?php
$this->end();
?>
    <section id="showcase" class="container-fluid carousel slide carousel-fade" aria-label="Featured Panjabis">
      <div class="carousel-inner">
        <?php foreach ($heroSlides as $index => $slide) :
            $slideHref = isset($slide['slug']) ? $this->Url->build('/' . $slide['slug']) : $slide['href'];
            $priority = $index === 0 ? 'high' : 'low';
        ?>
        <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>"><a class="campaign" href="<?= h($slideHref) ?>">
            <picture>
              <source media="(max-width:650px)" srcset="<?= $this->Url->build('/assets/images/banners/' . $slide['banner'] . '-mobile.jpg') ?>" width="800"
                height="1000">
              <source media="(max-width:1024px)" srcset="<?= $this->Url->build('/assets/images/banners/' . $slide['banner'] . '-tablet.jpg') ?>"
                width="1024" height="512">
              <img class="hero-photo" src="<?= $this->Url->build('/assets/images/banners/' . $slide['banner'] . '.jpg') ?>"
                alt="<?= h($slide['alt']) ?>" width="1920" height="600" fetchpriority="<?= $priority ?>">
            </picture>
          </a></div>
        <?php endforeach; ?>
      </div>
      <button type="button" class="prev" data-bs-target="#showcase" data-bs-slide="prev"
        aria-label="Previous slide"><svg viewBox="0 0 24 24">
          <path d="M15 4 7 12l8 8" />
        </svg></button>
      <button type="button" class="next" data-bs-target="#showcase" data-bs-slide="next" aria-label="Next slide"><svg
          viewBox="0 0 24 24">
          <path d="M9 4l8 8-8 8" />
        </svg></button>
      <button class="play" type="button" aria-label="Pause carousel">Ⅱ</button>
    </section>

    <div class="slide-picker" role="group" aria-label="Choose featured collection"><?php foreach ($heroSlides as $index => $slide) : ?><button type="button"
        aria-label="<?= h($slide['label']) ?>" title="<?= h($slide['label']) ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></button><?php endforeach; ?></div>
    <section class="container-fluid story" aria-labelledby="story-title">
      <div class="container story-layout">
        <figure>
          <img src="<?= $this->Url->build('/assets/images/enhanced/interior.webp') ?>"
            alt="Panjabis stacked along the counter inside Punjabi Gharana">
          <img src="<?= $this->Url->build('/assets/images/enhanced/product-1.webp') ?>" alt="Embroidered collars on two pastel Panjabis">
          <figcaption><span>Since</span>2004</figcaption>
        </figure>
        <div class="story-copy">
          <small><span class="bangla" lang="bn">আমাদের গল্প</span> About Punjabi Gharana</small>
          <h2 id="story-title">A Panjabi for every <em>celebration</em></h2>
          <p>Since 2004, we’ve helped families choose what to wear for the moments that bring Bengal together, from a
            morning of Puja pandal hopping to a winter wedding.</p>
          <p>Start with a light cotton Panjabi for everyday wear, or try a richer colour with an embroidered collar for
            the evening. Visit us to feel the fabric, see the threadwork up close and find a fit that feels like you.
          </p>
          <div class="actions">
            <a href="#stores">Visit our stores <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 12h18m-7-7 7 7-7 7" />
              </svg></a>
            <button type="button" aria-haspopup="dialog" onclick="document.getElementById('enquiry').showModal()">Quick
              Enquiry</button>
          </div>
        </div>
      </div>
    </section>
    <?= $this->element('craft_aside') ?>
    <section class="container range" id="products-section"><small><span class="bangla" lang="bn">আমাদের সংগ্রহ</span>
        Punjabi Gharana</small>
      <h2>Our Products</h2>
      <div class="pieces">
        <?php foreach ($featuredProducts as $product) : ?>
        <article class="design" data-description="<?= h($product->description ?: 'Ask us about colours, sizing and custom details for this design.') ?>">
          <button class="preview" aria-label="View <?= h($product->name) ?>"><img loading="lazy"
              src="<?= $this->Url->build('/' . $product->image) ?>"
              alt="<?= h($product->name) ?>"></button>
          <h3><?= h($product->name) ?></h3>
          <div><button class="view" aria-haspopup="dialog"><svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M1 12Q12 -4 23 12Q12 28 1 12Z" />
                <circle cx="12" cy="12" r="3" />
              </svg>View</button>
            <button class="ask" aria-haspopup="dialog">Quick Enquiry</button>
          </div>
          <a class="browse-range" href="<?= $this->Url->build('/' . $product->category->slug) ?>">Explore collection →</a>
        </article>
        <?php endforeach; ?>
      </div>
    </section>
    <?= $this->element('lookbook_dialog') ?>
    <section class="tailor" id="custom">
      <div class="container fitting">
        <div class="swatches"><img loading="lazy" src="<?= $this->Url->build('/assets/images/enhanced/product-3.webp') ?>"
            alt="Three embroidered collar designs"><img loading="lazy" src="<?= $this->Url->build('/assets/images/enhanced/product-4.webp') ?>"
            alt="Green Panjabis with gold detailing"></div>
        <div><small><span class="bangla" lang="bn">আপনার মাপে</span> Custom orders</small>
          <h2>Make it your own</h2>
          <p>Choose a starting point for your Panjabi. We’ll include it in your enquiry.</p>
          <div class="choices"><button aria-pressed="true">Match a colour</button><button aria-pressed="false">Choose
              embroidery</button><button aria-pressed="false">Custom fit</button></div>
          <p class="prompt" aria-live="polite">Tell us the shade you’re looking for. Bring a fabric sample when you
            visit.</p>
          <button class="start-custom">Start a custom enquiry <span aria-hidden="true">→</span></button>
        </div>
      </div>
    </section>
    <section class="pg-edit why" id="why">
      <div class="container split">
        <figure><img loading="lazy" src="<?= $this->Url->build('/assets/images/products/cotton-soild-colour/3.jpeg') ?>"
            alt="Plum Panjabi with contrasting embroidery"></figure>
        <div><small><span class="bangla" lang="bn">আমাদের বিশেষত্ব</span> Why choose us</small>
          <h2>The details are yours to choose</h2>
          <ol>
            <li>
              <h3>Made to your preferences</h3>
              <p>Choose the colour, collar and embroidery to suit your occasion.</p>
            </li>
            <li>
              <h3>See the work up close</h3>
              <p>Compare delicate stitching and bold patterns in person, from the neckline to the cuffs.</p>
            </li>
            <li>
              <h3>Three places to try a fit</h3>
              <p>Visit Punjabi Gharana in Singur or Aarambag, or Panjabi Museum in Tamluk.</p>
            </li>
          </ol>
          <a href="#stores">Find a store</a>
        </div>
      </div>
    </section>
    <section class="pg-edit album" id="collection-gallery">
      <div class="container"><small><span class="bangla" lang="bn">ছবির ঝলক</span> Our gallery</small>
        <h2>Explore the collection</h2>
        <div class="filters" role="group" aria-label="Gallery filters"><button data-group="All"
            aria-pressed="true">All</button><?php foreach ($collections as $col) : ?><button data-group="<?= h($col['title']) ?>" aria-pressed="false"><?= h($col['title']) ?></button><?php endforeach; ?><button data-group="Our Stores"
            aria-pressed="false">Our Stores</button></div>
        <div class="tiles"><?php foreach ($galleryTiles as $tile) : ?><button data-group="<?= h($tile['group']) ?>" aria-haspopup="dialog"><img loading="lazy"
              src="<?= $this->Url->build('/' . $tile['image']) ?>" alt=""><span><?= h($tile['label']) ?></span></button><?php endforeach; ?></div>
      </div>
    </section>
    <dialog id="album-view" aria-label="Photo viewer"><button class="close" aria-label="Close photo">×</button><img
        alt="">
      <div><button class="earlier" aria-label="Previous photo">‹</button><output></output><button class="later"
          aria-label="Next photo">›</button></div>
    </dialog>
    <section class="pg-edit voices" id="testimonials">
      <div class="container"><small>Demo testimonials</small>
        <h2>Where did you wear yours?</h2>
        <p>Tell us about the Panjabi you chose, how it fit and the occasion you wore it for. We’d love to hear your
          story.</p>
        <blockquote aria-live="polite"></blockquote><cite></cite>
        <div class="quote-nav" hidden><button>Previous</button><button>Next</button></div>
        <a href="mailto:info@panjabigharana.in?subject=My%20Punjabi%20Gharana%20review">Share your experience</a>
      </div>
    </section>
    <?= $this->element('stores_section') ?>
