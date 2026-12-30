<?php
/**
 * Site top bar, navigation header, mobile drawer, and quick enquiry modal.
 *
 * @var \App\View\AppView $this
 * @var string|null $currentPage
 * @var string|null $currentSlug
 * @var array<string, array<string, mixed>> $collections
 */
$storesHref = in_array($currentPage ?? '', ['home', 'about', 'contact'], true)
    ? '#stores'
    : $this->Url->build('/#stores');
?>
  <header class="pg-bar">
    <div class="pg-inner">
      <div class="pg-contacts">
        <a class="pg-location" href="<?= $storesHref ?>">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
            <circle cx="12" cy="10" r="3" />
          </svg>
          Our Stores
        </a>
        <a class="pg-mail" href="mailto:info@panjabigharana.in">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="2" y="4" width="20" height="16" rx="3" />
            <path d="m3 6 9 7 9-7" />
          </svg>
          info@panjabigharana.in
        </a>
      </div>
      <span class="pg-name">Punjabi Gharana</span>
      <div class="pg-links">
        <a class="pg-social" href="https://www.facebook.com/share/19rnasR3it/" target="_blank" rel="noopener"
          aria-label="Facebook">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path fill="currentColor" stroke="none"
              d="M14 23V13h3.4l.6-4h-4V6.5C14 5.4 14.6 5 16 5h2V1.4C17 1.2 16 1 14.6 1 11.2 1 9.5 3 9.5 6v3H6v4h3.5v10Z" />
          </svg>
        </a>
        <a class="pg-social" href="https://www.instagram.com/explore/search/keyword/?q=Punjabi%20Gharana"
          target="_blank" rel="noopener" aria-label="Search Instagram for Punjabi Gharana" title="Search Instagram">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="2" y="2" width="20" height="20" rx="6" />
            <circle cx="12" cy="12" r="4.6" />
            <circle cx="18" cy="6" r=".6" />
          </svg>
        </a>
        <a class="pg-call" href="tel:+919836116907" aria-label="Call Punjabi Gharana at +91 98361 16907">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path
              d="M4 3h4l2 5-2.6 2.4a16 16 0 0 0 6.2 6.2L16 14l5 2v4a2 2 0 0 1-2.2 2A19 19 0 0 1 2 5.2 2 2 0 0 1 4 3Z" />
          </svg>
          +91 98361 16907
        </a>
      </div>
    </div>
  </header>
  <div class="site-head">
    <div class="head-row" id="row">
      <a class="brand" href="<?= $this->Url->build('/') ?>" aria-label="Panjabi Gharana home"><img src="<?= $this->Url->build('/assets/images/logo.svg') ?>"
          alt="পাঞ্জাবী ঘরানা"></a>
      <button class="menu-open" id="toggle" aria-expanded="false" aria-controls="drawer">Menu <svg viewBox="0 0 24 24"
          aria-hidden="true">
          <path d="M1 5h22M6 12h17M1 19h22" />
        </svg></button>
      <nav id="nav" class="nav" aria-label="Main">
        <a href="<?= $this->Url->build('/') ?>"<?= ($currentPage ?? '') === 'home' ? ' aria-current="page"' : '' ?>>Home</a>
        <a href="<?= $this->Url->build('/about-us') ?>"<?= ($currentPage ?? '') === 'about' ? ' aria-current="page"' : '' ?>>About Panjabi Gharana</a>
        <div class="products" id="products">
          <button id="trigger" aria-controls="catalog" aria-expanded="false">Products <svg viewBox="0 0 24 24"
              aria-hidden="true">
              <path d="m5 9 7 7 7-7" />
            </svg></button>
          <div class="catalog" id="catalog" hidden><small>Collections</small><a href="<?= $this->Url->build('/#products-section') ?>">Our Products</a><?php foreach ($collections as $slug => $col) : ?><a href="<?= $this->Url->build('/' . $slug) ?>"<?= ($currentSlug ?? '') === $slug ? ' aria-current="page"' : '' ?>><?= h($col['title']) ?></a><?php endforeach; ?></div>
        </div>
        <a href="<?= $this->Url->build('/contact-us') ?>"<?= ($currentPage ?? '') === 'contact' ? ' aria-current="page"' : '' ?>>Contact Us</a>
        <button class="contact" data-box="enquiry" aria-haspopup="dialog">Quick Enquiry <svg viewBox="0 0 24 24"
            aria-hidden="true">
            <path d="M4 20 20 4M5 4h15v15" />
          </svg></button>
      </nav>
    </div>
  </div>
  <dialog id="drawer" aria-label="Main menu">
    <div class="drawer-top"><a class="brand" href="<?= $this->Url->build('/') ?>"><img src="<?= $this->Url->build('/assets/images/logo.svg') ?>"
          alt="Panjabi Gharana"></a><button class="close" aria-label="Close menu">×</button></div>
  </dialog>
  <dialog id="enquiry" aria-labelledby="enquiry-title">
    <div class="drawer-top">
      <h2 id="enquiry-title">Quick Enquiry</h2><button class="close" aria-label="Close enquiry">×</button>
    </div>
    <?php $quickChallenge = \App\Utility\AntiBot::createChallenge(); ?>
    <form id="request" method="post" action="<?= $this->Url->build('/enquiry') ?>">
      <label>Your name<input autofocus name="name" autocomplete="name" minlength="2" maxlength="70" required pattern=".*\S.*" placeholder="Full name"></label>
      <label>Phone number<input type="tel" name="phone" autocomplete="tel" required maxlength="15" pattern="[+]?[0-9]{10,15}"
          title="Enter a valid 10 to 15 digit phone number, optionally preceded by +" placeholder="10-digit mobile number"></label>
      <label>Email address<input type="email" name="email" autocomplete="email" required maxlength="100"
          placeholder="you@example.com"></label>
      <label>Interested in<select name="interest" id="interest">
          <option>General enquiry</option>
          <?php foreach ($collections as $col) : ?>
          <option><?= h($col['title']) ?></option>
          <?php endforeach; ?>
        </select></label>
      <label>Message<textarea rows="3" name="message" required minlength="10" maxlength="500"
          placeholder="Tell us about sizes, colours or availability (min 10 characters)"></textarea></label>
      <label><?= h($quickChallenge['question']) ?><input type="text" name="bot_answer" inputmode="numeric" required pattern="[0-9]+" maxlength="3" placeholder="Enter answer"></label>
      <input type="hidden" name="kind" value="quick"><input type="hidden" name="_pg_ts" value="<?= h((string)$quickChallenge['timestamp']) ?>"><input type="hidden" name="_pg_token" value="<?= h($quickChallenge['token']) ?>"><input type="hidden" name="_pg_js" value=""><input type="text" name="website" hidden autocomplete="off"
        tabindex="-1">
      <div class="delivery" role="status" aria-live="polite"></div>
      <button class="submit" type="submit">Submit</button>
    </form>
  </dialog>
