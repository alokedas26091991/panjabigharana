<?php
/**
 * Site footer.
 *
 * @var \App\View\AppView $this
 * @var array<string, array<string, mixed>> $collections
 * @var array<int, array<string, string>> $storeLinks
 */
?>
  <footer class="foot">
    <div class="salute" lang="bn">বাংলার বুনন, বাংলার ঘরানা</div>
    <div class="foot-grid">
      <div>
        <a class="foot-logo" href="<?= $this->Url->build('/') ?>"><img src="<?= $this->Url->build('/assets/images/logo.svg') ?>" alt="Punjabi Gharana"></a>
        <p>Discover traditional Bengali menswear, from everyday cotton Panjabis to festive and wedding styles.</p>
        <div class="network"><a href="https://www.facebook.com/share/19rnasR3it/" target="_blank" rel="noopener"
            aria-label="Facebook">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path fill="currentColor" stroke="none"
                d="M14 23V13h3.4l.6-4h-4V6.5C14 5.4 14.6 5 16 5h2V1.4C17 1.2 16 1 14.6 1 11.2 1 9.5 3 9.5 6v3H6v4h3.5v10Z">
              </path>
            </svg>
          </a><a href="https://www.instagram.com/explore/search/keyword/?q=Punjabi%20Gharana" target="_blank"
            rel="noopener" aria-label="Search Instagram for Punjabi Gharana" title="Search Instagram">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="6"></rect>
              <circle cx="12" cy="12" r="4.6"></circle>
              <circle cx="18" cy="6" r=".6"></circle>
            </svg>
          </a></div>
      </div>
      <div>
        <h2>Explore</h2><a href="<?= $this->Url->build('/') ?>">Home</a><a href="<?= $this->Url->build('/about-us') ?>">About Us</a><a
          href="<?= $this->Url->build('/contact-us') ?>">Contact Us</a>
      </div>
      <div>
        <h2>Collections</h2><?php foreach ($collections as $slug => $col) : ?><a href="<?= $this->Url->build('/' . $slug) ?>"><?= h($col['title']) ?></a>
        <?php endforeach; ?>
      </div>
      <div class="reach">
        <h2>Get in touch</h2>
        <a href="tel:+919836116907" aria-label="Call Punjabi Gharana at +91 98361 16907">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path
              d="M4 3h4l2 5-2.6 2.4a16 16 0 0 0 6.2 6.2L16 14l5 2v4a2 2 0 0 1-2.2 2A19 19 0 0 1 2 5.2 2 2 0 0 1 4 3Z">
            </path>
          </svg>
          +91 98361 16907
        </a><a href="mailto:info@panjabigharana.in">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="2" y="4" width="20" height="16" rx="3"></rect>
            <path d="m3 6 9 7 9-7"></path>
          </svg>
          info@panjabigharana.in
        </a><button type="button" aria-haspopup="dialog">Quick Enquiry <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 20 20 4M5 4h15v15"></path>
          </svg></button>
      </div>
    </div>
    <section class="foot-stores" id="footer-stores" aria-label="Our stores" tabindex="-1">
      <?php foreach ($storeLinks as $store) : ?>
      <a href="<?= h($store['url']) ?>" target="_blank"
        rel="noopener" aria-label="<?= h($store['aria']) ?>"><svg viewBox="0 0 24 24"
          aria-hidden="true">
          <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
          <circle cx="12" cy="10" r="3" />
        </svg><span><b><?= h($store['city']) ?></b><?= h($store['name']) ?></span><svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M4 20 20 4M5 4h15v15" />
        </svg></a>
      <?php endforeach; ?>
    </section>
    <div class="foot-end"><span>© 2026 Punjabi Gharana</span><a href="#top">Back to top <svg viewBox="0 0 24 24"
          aria-hidden="true">
          <path d="M12 21V3M4 11l8-8 8 8"></path>
        </svg></a></div>
  </footer>
