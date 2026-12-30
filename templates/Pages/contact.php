<?php
/**
 * Contact Us page template.
 *
 * @var \App\View\AppView $this
 * @var array<int, array<string, string>> $contactStores
 */
$this->assign('title', $pageTitle);
$this->start('pageHead');
?>
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/maps.css') ?>">
  <script defer src="<?= $this->Url->build('/assets/maps.js') ?>"></script>
<?php
$this->end();
?>
    <picture class="page-banner">
      <source media="(max-width:650px)" srcset="<?= $this->Url->build('/assets/images/banners/contact-banner-mobile.jpg') ?>" width="960"
        height="720">
      <source media="(max-width:1024px)" srcset="<?= $this->Url->build('/assets/images/banners/contact-banner-tablet.jpg') ?>" width="1200"
        height="540">
      <img class="inner-image" src="<?= $this->Url->build('/assets/images/banners/contact-banner.jpg') ?>" width="1920" height="500"
        alt="Contact Us">
    </picture>
    <section class="reach-us">
      <div class="container inbox">
        <div class="hello"><small><span class="bangla" lang="bn">যোগাযোগ করুন</span> Personal assistance</small>
          <h1>Let’s find your <em>Panjabi</em></h1>
          <p>Have a colour in mind or a wedding coming up? Tell us the occasion and when you need your outfit.</p>
          <address>
            <a href="tel:+919836116907"><svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                  d="M4 3h4l2 5-2.6 2.4a16 16 0 0 0 6.2 6.2L16 14l5 2v4a2 2 0 0 1-2.2 2A19 19 0 0 1 2 5.2 2 2 0 0 1 4 3Z" />
              </svg><span><b>Call us</b>+91 98361 16907</span></a>
            <a href="mailto:info@panjabigharana.in"><svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="2" y="4" width="20" height="16" rx="3" />
                <path d="m3 6 9 7 9-7" />
              </svg><span><b>Email us</b>info@panjabigharana.in</span></a>
            <a href="#stores"><svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                <circle cx="12" cy="10" r="3" />
              </svg><span><b>Visit our stores</b>Singur, Aarambag &amp; Tamluk<br>West Bengal, India</span></a>
          </address>
        </div>
        <?php $contactChallenge = \App\Utility\AntiBot::createChallenge(); ?>
        <form id="contact-request" method="post" action="<?= $this->Url->build('/enquiry') ?>">
          <h2>Send a message</h2><label>Your name<input name="name" autocomplete="name" required minlength="2" maxlength="70"
              pattern=".*\S.*" placeholder="Full name"></label>
          <label>Phone number<input name="phone" autocomplete="tel" required type="tel" maxlength="15"
              pattern="[+]?[0-9]{10,15}" title="Enter a valid 10 to 15 digit phone number, optionally preceded by +"
              placeholder="10-digit mobile number"></label>
          <label>Email address<input type="email" autocomplete="email" name="email" required maxlength="100"
              placeholder="you@example.com"></label>
          <label>Preferred store<select name="store">
              <option>Any store</option>
              <option>Punjabi Gharana – Singur</option>
              <option>Punjabi Gharana – Aarambag</option>
              <option>Panjabi Museum – Tamluk</option>
            </select></label>
          <label class="wide">Message<textarea required rows="4" name="message" minlength="10" maxlength="500"
              placeholder="Tell us about the design, size or occasion (min 10 characters)…"></textarea></label>
          <label class="wide"><?= h($contactChallenge['question']) ?><input type="text" name="bot_answer" inputmode="numeric" required pattern="[0-9]+" maxlength="3" placeholder="Enter answer"></label>
          <input type="hidden" name="kind" value="contact"><input type="hidden" name="_pg_ts" value="<?= h((string)$contactChallenge['timestamp']) ?>"><input type="hidden" name="_pg_token" value="<?= h($contactChallenge['token']) ?>"><input type="hidden" name="_pg_js" value=""><input type="text" name="website" hidden autocomplete="off"
            tabindex="-1">
          <div class="delivery" role="status" aria-live="polite"></div>
          <button type="submit">Submit <svg viewBox="0 0 24 24">
              <path d="M3 12h18m-7-7 7 7-7 7" />
            </svg></button>
        </form>
      </div>
    </section>
    <section id="stores" class="boutiques">
      <div class="container"><small><span class="bangla" lang="bn">আমাদের বিপণি</span> Our stores</small>
        <h2>Visit us in West Bengal</h2>
        <p>Maps show each locality. Call us for directions to the storefront.</p>
        <div class="visit-list">
          <?php foreach ($contactStores as $store) : ?>
          <article class="visit-card">
            <section class="map-frame" aria-label="<?= h($store['aria']) ?>"
              data-map="<?= h($store['embed']) ?>">
              <iframe title="<?= h($store['aria']) ?>"
                  src="<?= h($store['embed']) ?>"
                  loading="lazy" allowfullscreen></iframe>
            </section>
            <div><small><?= h($store['brand']) ?></small>
              <h3><?= h($store['city']) ?></h3><?= h($store['region']) ?> <a target="_blank" rel="noopener"
                href="<?= h($store['maps_url']) ?>">Find
                on Google Maps <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M5 19 19 5M6 5h13v13" />
                </svg></a><button type="button">Enquire here</button>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
