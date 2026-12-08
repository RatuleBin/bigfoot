<?php
/** Front page template for Bigfoot BDS. */
get_header();
?>
  <main id="main">
    <section class="hero" aria-labelledby="hero-title">
      <video class="hero-video" id="hero-video" muted playsinline loop preload="none" poster="<?php echo esc_url( bigfoot_asset('assets/media/forest-aerial.jpg') ); ?>" aria-hidden="true">
        <source src="<?php echo esc_url( bigfoot_asset('assets/media/forest-aerial.mp4') ); ?>" type="video/mp4">
      </video>
      <div class="hero-shade" aria-hidden="true"></div>
      <div class="hero-inner">
        <div class="hero-copy">
          <p class="hero-kicker">Business development for</p>
          <h1 id="hero-title">Contractors, Indigenous partners, and industrial businesses in <span>Western Canada.</span></h1>
          <p class="hero-lede">We help good companies get in front of the right buyers, on the right projects, at the right time.</p>
          <div class="hero-actions">
            <a class="button button-gold" href="<?php echo esc_url( bigfoot_booking_url() ); ?>" target="_blank" rel="noopener noreferrer">Book an introductory call</a>
            <a class="hero-call" href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', bigfoot_phone() ) ); ?>">Or call <?php echo esc_html( bigfoot_phone() ); ?></a>
          </div>
        </div>
        <aside class="hero-aside" aria-label="How Bigfoot BDS helps">
          <p class="hero-aside-eyebrow"><span aria-hidden="true"></span>Access is the advantage</p>
          <p class="hero-aside-title">From first conversation to <em>real opportunity.</em></p>
          <ul>
            <li><span>01</span>Market intelligence</li>
            <li><span>02</span>Right-fit introductions</li>
            <li><span>03</span>Project-ready support</li>
          </ul>
        </aside>
        <div class="hero-foot">
          <p><span class="small-rule" aria-hidden="true"></span>Hope, BC <span class="foot-divider">/</span> Serving Western Canada</p>
          <p class="hero-media-note">Illustrative landscape footage · Mixkit Free License</p>
          <button class="motion-toggle" id="hero-motion-toggle" type="button" aria-pressed="false" aria-label="Play background video">
            <svg class="icon-play" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4.4 2.9c0-.58.66-.93 1.16-.6l7.25 4.6a.72.72 0 0 1 0 1.22l-7.25 4.6c-.5.33-1.16-.02-1.16-.6V2.9Z"/></svg>
            <svg class="icon-pause" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M3.5 2.5h3v11h-3zm6 0h3v11h-3z"/></svg>
            <span>Play background video</span>
          </button>
        </div>
      </div>
      <a class="hero-scroll" href="#sectors"><span>Scroll to explore</span><i aria-hidden="true"></i></a>
    </section>

    <section class="sector-strip" id="sectors" aria-label="Sectors Bigfoot BDS works in">
      <p class="sr-only">Sectors: energy, mining, infrastructure, construction, and industrial services.</p>
      <div class="sector-label">Sectors</div>
      <div class="ticker-window" aria-hidden="true">
        <div class="ticker-track">
          <ul class="ticker-group"><li>Energy</li><li>Mining</li><li>Infrastructure</li><li>Construction</li><li>Industrial services</li></ul>
          <ul class="ticker-group"><li>Energy</li><li>Mining</li><li>Infrastructure</li><li>Construction</li><li>Industrial services</li></ul>
        </div>
      </div>
    </section>

    <section class="intro-section section-pad" id="what-we-do" aria-labelledby="what-title">
      <div class="container intro-grid">
        <div class="intro-heading">
          <p class="eyebrow">What we do</p>
          <h2 id="what-title">We handle the market work.</h2>
          <p class="intro-location">Headquartered in Hope, British Columbia, serving Western Canada.</p>
        </div>
        <div class="intro-detail">
          <p class="intro-lede">Most of our clients are busy running operations. We handle the market work: finding the opportunities, making the introductions, and building the pipeline.</p>
          <p>Bigfoot BDS serves contractors, Indigenous partners, and industrial businesses throughout Western Canada, drawing on established regional experience and relationships.</p>
          <ul class="capability-list">
            <li>Strategic business development and market entry</li>
            <li>Indigenous partnerships and joint venture development</li>
            <li>Opportunity identification and project pipeline development</li>
            <li>Contractor introductions and relationship development</li>
            <li>Project, safety, QA/QC and estimating support for smaller companies</li>
            <li>Sales strategy, competitive intelligence, and market research</li>
          </ul>
          <a class="text-link" href="#services">See the business services <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 4 8 8m-7 0h7V5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>
      </div>
    </section>

    <section class="services-section section-pad" id="services" aria-labelledby="services-title">
      <div class="container">
        <div class="section-heading services-heading">
          <div>
            <p class="eyebrow">Business services</p>
            <h2 id="services-title">Practical support.<br><span>Real opportunities.</span></h2>
          </div>
          <div class="heading-aside">
            <p>Practical business development for industrial and heavy civil contractors, Indigenous partners, and industrial service companies across Western Canada. We build pipeline and open doors.</p>
            <a class="text-link" href="<?php echo esc_url( bigfoot_booking_url() ); ?>" target="_blank" rel="noopener noreferrer">Book an introductory call <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
          </div>
        </div>
        <ol class="service-list">
          <li class="service-row">
            <span class="service-number">01</span>
            <h3>Strategic business development and market entry</h3>
            <p>A plan for where to compete, who to meet, and how to get in front of them, built on real project intelligence.</p>
          </li>
          <li class="service-row">
            <span class="service-number">02</span>
            <h3>Industrial and heavy civil contractor growth</h3>
            <p>Positioning, prequalification support, and pursuit planning for contractors going after bigger work.</p>
          </li>
          <li class="service-row">
            <span class="service-number">03</span>
            <h3>Indigenous partnerships and joint venture development</h3>
            <p>Relationship-first partnership building between Indigenous Nations, their development corporations, and industry.</p>
          </li>
          <li class="service-row">
            <span class="service-number">04</span>
            <h3>Opportunity identification and project pipeline development</h3>
            <p>We track projects across energy, mining, infrastructure, construction, and industrial services, and match clients to the ones that fit.</p>
          </li>
          <li class="service-row">
            <span class="service-number">05</span>
            <h3>Contractor introductions and relationship development</h3>
            <p>Warm introductions to owners, primes, and procurement teams, made the right way and followed up properly.</p>
          </li>
          <li class="service-row">
            <span class="service-number">06</span>
            <h3>Project and technical support for smaller companies</h3>
            <p>Project management, safety, QA/QC and estimating support for smaller companies taking on work that stretches their bench. We often step in until you have the right person hired, working inside your team and under your direction.</p>
          </li>
          <li class="service-row">
            <span class="service-number">07</span>
            <h3>Sales strategy, competitive intelligence, and market research</h3>
            <p>Who is winning, who is buying, and what it takes to be in the conversation.</p>
          </li>
        </ol>
      </div>
    </section>

    <section class="quote-band" aria-labelledby="quote-title">
      <div class="container quote-layout">
        <div class="quote-copy">
          <p class="eyebrow eyebrow-light">A note from Bigfoot</p>
          <h2 id="quote-title">“Great companies don’t always have a sales problem. Sometimes they have an <em>access problem.</em>”</h2>
          <p class="quote-source">Steven Williams · Bigfoot BDS</p>
          <a class="quote-link" href="https://www.youtube.com/watch?v=It437ed47M0" target="_blank" rel="noopener noreferrer">Hear the full conversation <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>
        <figure class="local-film" data-local-media>
          <div class="local-film-frame">
            <video class="local-video" muted playsinline preload="none" poster="<?php echo esc_url( bigfoot_asset('assets/media/site-walk.jpg') ); ?>" aria-label="Illustrative footage of a construction crew reviewing plans at a worksite">
              <source src="<?php echo esc_url( bigfoot_asset('assets/media/site-walk.mp4') ); ?>" type="video/mp4">
            </video>
            <button class="local-play" type="button" data-local-play aria-label="Play illustrative construction-site footage">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
            </button>
            <span class="film-stamp">Illustrative footage</span>
          </div>
          <figcaption>Construction crew reviewing plans at a worksite. Stock footage under Mixkit’s Free License.</figcaption>
        </figure>
      </div>
    </section>

    <section class="indigenous-section section-pad" id="indigenous" aria-labelledby="indigenous-title">
      <div class="container indigenous-grid">
        <div class="indigenous-copy">
          <p class="eyebrow">Indigenous partnerships</p>
          <h2 id="indigenous-title">Strong projects in Western Canada are built on strong partnerships.</h2>
          <p class="indigenous-lede">Bigfoot BDS helps Indigenous Nations, their development corporations, and industry partners build working relationships that hold up over the life of a project, not just the signing day.</p>
          <p>Our team includes Leanne Enns, based in Prince Rupert, with deep roots in the Northwest. Bigfoot is headquartered in Hope, BC and works throughout Western Canada.</p>
          <a class="button button-dark" href="<?php echo esc_url( bigfoot_booking_url() ); ?>" target="_blank" rel="noopener noreferrer">Book an introductory call</a>
        </div>
        <div class="indigenous-detail">
          <p class="eyebrow">What we do</p>
          <ul class="indigenous-list">
            <li>Partnership and joint venture development between Nations and contractors</li>
            <li>Opportunity matching: bringing the right industrial partners to Nation-led projects</li>
            <li>Support for Nation-owned businesses entering industrial supply chains</li>
            <li>Long-term relationship development, built on showing up and listening first</li>
          </ul>
          <div class="partnership-video">
            <div class="partnership-thumb" data-youtube-frame data-youtube-id="pahDFShA_jk" data-youtube-title="AF Echo Bay: Local Capability, Shared Opportunity">
              <img src="<?php echo esc_url( bigfoot_asset('assets/videos/pahDFShA_jk.jpg') ); ?>" alt="" loading="lazy">
              <a class="thumb-play" href="https://www.youtube.com/watch?v=pahDFShA_jk" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="pahDFShA_jk" data-youtube-title="AF Echo Bay: Local Capability, Shared Opportunity" aria-label="Play video: AF Echo Bay: Local Capability, Shared Opportunity"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg></a>
            </div>
            <span class="partnership-caption"><strong>A partnership in action</strong><small>AF Echo Bay: Local Capability, Shared Opportunity · 1:21</small><a href="https://www.youtube.com/watch?v=pahDFShA_jk" target="_blank" rel="noopener noreferrer">Watch the Bigfoot video</a></span>
          </div>
        </div>
      </div>
    </section>

    <section class="partner-section section-pad" id="partner-with-bigfoot" aria-labelledby="partner-title">
      <div class="container">
        <div class="partner-intro-grid">
          <div class="partner-intro">
            <p class="eyebrow">Partner with Bigfoot</p>
            <h2 id="partner-title">Some of the best work in Western Canada never gets advertised. It moves through relationships.</h2>
            <p>Partner With Bigfoot is how organizations plug into ours.</p>
            <p>We work with First Nations and other Indigenous organizations, consulting firms, independent business development professionals, specialized contractors, and technology companies exploring strategic relationships, referrals, joint ventures, and collaboration.</p>
            <p class="partner-emphasis">This is partnership development. We are opening a door.</p>
          </div>
          <div class="partner-models">
            <p class="eyebrow">Partnering can look like</p>
            <ul>
              <li><span>01</span><p>Referrals both ways, with clear terms agreed up front.</p></li>
              <li><span>02</span><p>Joint ventures and teaming on specific projects.</p></li>
              <li><span>03</span><p>Collaboration where their specialty and our market access fit.</p></li>
            </ul>
            <div class="partner-contact-line">
              <a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', bigfoot_phone() ) ); ?>">Call <?php echo esc_html( bigfoot_phone() ); ?></a>
              <a href="https://www.linkedin.com/in/steven-williams-9ba51076" target="_blank" rel="noopener noreferrer">Connect with Steven Williams on LinkedIn</a>
            </div>
          </div>
        </div>

        <div class="partner-form-panel">
          <div class="form-intro">
            <p class="eyebrow">Partner intake form</p>
            <h3>Tell us what you offer—and what you are looking for.</h3>
            <p>Partner inquiries are a separate category from client inquiries. Our team will review every inquiry.</p>
            <a class="text-link" href="<?php echo esc_url( bigfoot_booking_url() ); ?>" target="_blank" rel="noopener noreferrer">Prefer to talk? Book an introductory call <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
          </div>
          <form class="partner-form mail-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" >
            <input type="hidden" name="action" value="bigfoot_contact">
            <input type="hidden" name="bigfoot_form_type" value="partner">
            <?php wp_nonce_field( 'bigfoot_contact_partner', 'bigfoot_partner_nonce', false ); ?>
            <label class="form-trap" aria-hidden="true">Leave this field empty<input type="text" name="website_confirm" tabindex="-1" autocomplete="off"></label>
            <?php if ( isset( $_GET['bigfoot_form'] ) && in_array( sanitize_key( wp_unslash( $_GET['bigfoot_form'] ) ), array( 'sent', 'error' ), true ) && isset( $_GET['form_type'] ) && 'partner' === sanitize_key( wp_unslash( $_GET['form_type'] ) ) ) : ?>
              <?php if ( 'sent' === sanitize_key( wp_unslash( $_GET['bigfoot_form'] ) ) ) : ?>
              <p class="form-success" role="status">Thanks — your message has been sent. We’ll be in touch soon.</p>
            <?php else : ?>
              <p class="form-error" role="alert">We couldn’t send your message. Please check the required fields and try again.</p>
            <?php endif; ?>
            <?php endif; ?>
            <label class="form-field"><span>Organization</span><input type="text" name="organization" autocomplete="organization"></label>
            <label class="form-field"><span>Contact name</span><input type="text" name="contact_name" autocomplete="name"></label>
            <label class="form-field"><span>Email</span><input type="email" name="email" autocomplete="email"></label>
            <label class="form-field form-field-wide"><span>What you offer <b>*</b></span><textarea name="offer" rows="3" required></textarea></label>
            <label class="form-field form-field-wide"><span>What you are seeking <b>*</b></span><textarea name="seeking" rows="3" required></textarea></label>
            <label class="form-field form-field-wide"><span>Your website (optional)</span><input type="url" name="website" autocomplete="url"></label>
            <div class="form-submit-row">
              <button class="button button-dark" type="submit">Send Message</button>
              <p class="form-note">Your information is sent securely to the Bigfoot BDS team.</p>
            </div>
          </form>
        </div>
      </div>
    </section>

    <section class="experience-section section-pad" id="experience" aria-labelledby="experience-title">
      <div class="container experience-grid">
        <div class="experience-copy">
          <p class="eyebrow">Our experience</p>
          <h2 id="experience-title">About Bigfoot BDS</h2>
          <p>Bigfoot Business Development Strategies is a business development firm headquartered in Hope, British Columbia. We serve contractors, Indigenous partners, and industrial businesses throughout Western Canada.</p>
          <p>Our base moved to Hope in 2026 after a decade based in British Columbia’s Northwest, in Prince Rupert and Kitimat. That decade built the relationships this business runs on, and Leanne is still on the ground in Prince Rupert.</p>
          <h3>The team</h3>
          <ul class="team-list">
            <li><strong>Steven Williams</strong><span>Hope, BC · Founder · Business development, market entry, and partnerships.</span></li>
            <li><strong>Leanne Enns</strong><span>Prince Rupert, BC · Northwest presence, Indigenous partnerships, and regional relationships.</span></li>
          </ul>
          <p class="credibility"><strong>How we work:</strong> credibility over size. We would rather introduce you to five right people than fifty wrong ones, and we will tell you when a pursuit is not worth your money.</p>
          <a class="text-link" href="<?php echo esc_url( bigfoot_booking_url() ); ?>" target="_blank" rel="noopener noreferrer">Book an introductory call <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>
        <div class="experience-media">
          <figure class="local-film experience-film" data-local-media>
            <div class="local-film-frame">
              <video class="local-video" muted playsinline preload="none" poster="<?php echo esc_url( bigfoot_asset('assets/media/excavator.jpg') ); ?>" aria-label="Illustrative footage of an excavation crane moving rock at a worksite">
                <source src="<?php echo esc_url( bigfoot_asset('assets/media/excavator.mp4') ); ?>" type="video/mp4">
              </video>
              <button class="local-play" type="button" data-local-play aria-label="Play illustrative excavation footage">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
              </button>
              <span class="film-stamp">Illustrative footage</span>
            </div>
            <figcaption>Excavation crane at work. Stock footage under Mixkit’s Free License.</figcaption>
          </figure>
          <div class="experience-note"><span>Hope, BC</span><span class="note-rule" aria-hidden="true"></span><span>Prince Rupert and Kitimat</span></div>
        </div>
      </div>
    </section>

    <section class="steps-section section-pad" id="how-we-work" aria-labelledby="steps-title">
      <div class="container">
        <div class="section-heading steps-heading">
          <div><p class="eyebrow">How we work</p><h2 id="steps-title">Start with a conversation.<br><span>Build from there.</span></h2></div>
          <p>We will talk through your market, your capacity, and where the real opportunities are, and tell you honestly whether we can help.</p>
        </div>
        <ol class="steps-list">
          <li><span class="step-no">01</span><h3>Talk through the work</h3><p>Start with your market, your capacity, and what the next stage of growth looks like.</p></li>
          <li><span class="step-no">02</span><h3>Find the right fit</h3><p>Identify projects and buyers that match what you do, where you work, and what you can deliver.</p></li>
          <li><span class="step-no">03</span><h3>Make the introductions</h3><p>Build relationships with owners, primes, and procurement teams before the room gets crowded.</p></li>
          <li><span class="step-no">04</span><h3>Keep the work moving</h3><p>Support the pursuit and the relationships as the opportunity develops.</p></li>
        </ol>
      </div>
    </section>

    <section class="videos-section section-pad" id="videos" aria-labelledby="videos-title">
      <div class="container">
        <div class="section-heading videos-heading">
          <div><p class="eyebrow">From the Bigfoot BDS channel</p><h2 id="videos-title">Ideas, people, and<br><span>work in motion.</span></h2></div>
          <div class="heading-aside"><p>Want to stay in the loop? Subscribe to Bigfoot on YouTube for new videos, industry insights and opportunities across Western Canada.</p><a class="text-link" href="https://www.youtube.com/@BigfootBDS" target="_blank" rel="noopener noreferrer">Subscribe to Bigfoot on YouTube <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
        </div>
        <article class="featured-video">
          <div class="youtube-frame-wrap featured-poster" data-youtube-frame data-youtube-id="It437ed47M0" data-youtube-title="What Does Bigfoot Business Development Strategies Actually Do?">
            <img src="<?php echo esc_url( bigfoot_asset('assets/videos/It437ed47M0.jpg') ); ?>" alt="" loading="lazy">
            <a class="youtube-play" href="https://www.youtube.com/watch?v=It437ed47M0" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="It437ed47M0" data-youtube-title="What Does Bigfoot Business Development Strategies Actually Do?" aria-label="Play video: What Does Bigfoot Business Development Strategies Actually Do?">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
            </a>
            <span class="youtube-duration">01:08</span>
          </div>
          <div class="featured-video-copy">
            <p class="eyebrow">Featured video · 01:08</p>
            <h3>What does Bigfoot BDS actually do?</h3>
            <p>“Great companies don’t always have a sales problem. Sometimes they have an access problem.” Bigfoot helps contractors, manufacturers and service companies identify opportunities, build relationships, navigate procurement systems and position themselves before tenders get crowded.</p>
            <a class="text-link" href="https://www.youtube.com/watch?v=It437ed47M0" target="_blank" rel="noopener noreferrer">Watch on YouTube <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
          </div>
        </article>
        <div class="video-library-heading"><h3>Selected videos</h3><a href="https://www.youtube.com/@BigfootBDS" target="_blank" rel="noopener noreferrer">More from the channel <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
        <div class="video-grid" id="video-grid-visible">
          <article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="OWs-ZmuUCDw" data-youtube-title="Why Good Companies Keep Missing Great Opportunities">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/OWs-ZmuUCDw.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=OWs-ZmuUCDw" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="OWs-ZmuUCDw" data-youtube-title="Why Good Companies Keep Missing Great Opportunities" aria-label="Play video: Why Good Companies Keep Missing Great Opportunities">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">1:04</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Business development · Bigfoot BDS</span>
    <h4><a href="https://www.youtube.com/watch?v=OWs-ZmuUCDw" target="_blank" rel="noopener noreferrer">Why Good Companies Keep Missing Great Opportunities</a></h4>
    <p>Winning work often starts before the tender: find the right project, meet decision-makers and get positioned early.</p>
    <div class="video-card-meta"><span>1:04</span><a href="https://www.youtube.com/watch?v=OWs-ZmuUCDw" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="DaiufPQTqlU" data-youtube-title="Partner With Bigfoot">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/DaiufPQTqlU.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=DaiufPQTqlU" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="DaiufPQTqlU" data-youtube-title="Partner With Bigfoot" aria-label="Play video: Partner With Bigfoot">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">1:00</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Partnerships · Bigfoot BDS</span>
    <h4><a href="https://www.youtube.com/watch?v=DaiufPQTqlU" target="_blank" rel="noopener noreferrer">Partner With Bigfoot</a></h4>
    <p>A short introduction to referrals, teaming and joint ventures between organizations with the right fit.</p>
    <div class="video-card-meta"><span>1:00</span><a href="https://www.youtube.com/watch?v=DaiufPQTqlU" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="pahDFShA_jk" data-youtube-title="AF Echo Bay: Local Capability, Shared Opportunity">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/pahDFShA_jk.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=pahDFShA_jk" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="pahDFShA_jk" data-youtube-title="AF Echo Bay: Local Capability, Shared Opportunity" aria-label="Play video: AF Echo Bay: Local Capability, Shared Opportunity">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">1:21</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Project story · Bigfoot BDS</span>
    <h4><a href="https://www.youtube.com/watch?v=pahDFShA_jk" target="_blank" rel="noopener noreferrer">AF Echo Bay: Local Capability, Shared Opportunity</a></h4>
    <p>A partnership construction company from Gingolx, Nisga’a Territory, presented through its local capability and shared opportunity.</p>
    <div class="video-card-meta"><span>1:21</span><a href="https://www.youtube.com/watch?v=pahDFShA_jk" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
        </div>
        <details class="archive-disclosure">
          <summary>Open the full video archive <span>8 more videos</span></summary>
          <div class="video-grid video-grid-archive">
            <article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="ndAiyhodpqo" data-youtube-title="North Coast Transmission Line: Who’s Building It and Where’s the Work?">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/ndAiyhodpqo.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=ndAiyhodpqo" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="ndAiyhodpqo" data-youtube-title="North Coast Transmission Line: Who’s Building It and Where’s the Work?" aria-label="Play video: North Coast Transmission Line: Who’s Building It and Where’s the Work?">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">3:54</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Project brief · British Columbia</span>
    <h4><a href="https://www.youtube.com/watch?v=ndAiyhodpqo" target="_blank" rel="noopener noreferrer">North Coast Transmission Line: Who’s Building It and Where’s the Work?</a></h4>
    <p>As described in the video, the project is a roughly 440-km, 500-kV route between the Prince George area and Terrace. The brief also covers work packages and where contractors, suppliers and Indigenous businesses may want to pay attention.</p>
    <div class="video-card-meta"><span>3:54</span><a href="https://www.youtube.com/watch?v=ndAiyhodpqo" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="qwmUomT8Yso" data-youtube-title="Ksi Lisims LNG — How Did This Happen?">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/qwmUomT8Yso.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=qwmUomT8Yso" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="qwmUomT8Yso" data-youtube-title="Ksi Lisims LNG — How Did This Happen?" aria-label="Play video: Ksi Lisims LNG — How Did This Happen?">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">3:26</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Project story · Northwest B.C.</span>
    <h4><a href="https://www.youtube.com/watch?v=qwmUomT8Yso" target="_blank" rel="noopener noreferrer">Ksi Lisims LNG — How Did This Happen?</a></h4>
    <p>Part one of a series on the Nisga’a Nation, the PRGT pipeline and the story behind the proposed Ksi Lisims LNG project.</p>
    <div class="video-card-meta"><span>3:26</span><a href="https://www.youtube.com/watch?v=qwmUomT8Yso" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="MXGw5egsAcc" data-youtube-title="Precision Promo with captions">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/MXGw5egsAcc.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=MXGw5egsAcc" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="MXGw5egsAcc" data-youtube-title="Precision Promo with captions" aria-label="Play video: Precision Promo with captions">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">0:55</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Partner profile · McIntyre Crane &amp; Rigging</span>
    <h4><a href="https://www.youtube.com/watch?v=MXGw5egsAcc" target="_blank" rel="noopener noreferrer">Precision Promo with captions</a></h4>
    <p>A profile of crane, rigging and heavy-lift support for industrial, energy, infrastructure and construction work.</p>
    <div class="video-card-meta"><span>0:55</span><a href="https://www.youtube.com/watch?v=MXGw5egsAcc" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="_Q3seKPPGfo" data-youtube-title="NextGen Wastewater Treatment: Compact Technology, Big Impact">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/_Q3seKPPGfo.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=_Q3seKPPGfo" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="_Q3seKPPGfo" data-youtube-title="NextGen Wastewater Treatment: Compact Technology, Big Impact" aria-label="Play video: NextGen Wastewater Treatment: Compact Technology, Big Impact">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">1:34</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Technology profile · NextGen</span>
    <h4><a href="https://www.youtube.com/watch?v=_Q3seKPPGfo" target="_blank" rel="noopener noreferrer">NextGen Wastewater Treatment: Compact Technology, Big Impact</a></h4>
    <p>A containerized treatment approach discussed for remote communities, work camps and industrial sites, with site requirements to be assessed.</p>
    <div class="video-card-meta"><span>1:34</span><a href="https://www.youtube.com/watch?v=_Q3seKPPGfo" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="4raZMKiTkEA" data-youtube-title="The Power of Connection">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/4raZMKiTkEA.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=4raZMKiTkEA" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="4raZMKiTkEA" data-youtube-title="The Power of Connection" aria-label="Play video: The Power of Connection">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">1:27</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Company introduction · Bigfoot BDS</span>
    <h4><a href="https://www.youtube.com/watch?v=4raZMKiTkEA" target="_blank" rel="noopener noreferrer">The Power of Connection</a></h4>
    <p>A short introduction to Bigfoot’s work across infrastructure, construction, energy, Indigenous partnerships and emerging technologies.</p>
    <div class="video-card-meta"><span>1:27</span><a href="https://www.youtube.com/watch?v=4raZMKiTkEA" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="dOLFpUw2Bk0" data-youtube-title="Connecting People &amp; Opportunities">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/dOLFpUw2Bk0.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=dOLFpUw2Bk0" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="dOLFpUw2Bk0" data-youtube-title="Connecting People &amp; Opportunities" aria-label="Play video: Connecting People &amp; Opportunities">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">1:03</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Company introduction · Bigfoot BDS</span>
    <h4><a href="https://www.youtube.com/watch?v=dOLFpUw2Bk0" target="_blank" rel="noopener noreferrer">Connecting People &amp; Opportunities</a></h4>
    <p>Bigfoot’s introduction to its work connecting businesses, Indigenous partners and opportunities across Western Canada.</p>
    <div class="video-card-meta"><span>1:03</span><a href="https://www.youtube.com/watch?v=dOLFpUw2Bk0" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="hYWYnqwcsw0" data-youtube-title="Safety Talk (Full Version)">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/hYWYnqwcsw0.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=hYWYnqwcsw0" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="hYWYnqwcsw0" data-youtube-title="Safety Talk (Full Version)" aria-label="Play video: Safety Talk (Full Version)">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">2:47</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Safety culture · Swilly</span>
    <h4><a href="https://www.youtube.com/watch?v=hYWYnqwcsw0" target="_blank" rel="noopener noreferrer">Safety Talk (Full Version)</a></h4>
    <p>A full-length crew safety song, with a call for workers to share safe, funny toolbox-talk clips for a community video.</p>
    <div class="video-card-meta"><span>2:47</span><a href="https://www.youtube.com/watch?v=hYWYnqwcsw0" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
<article class="video-card">
  <div class="video-card-poster" data-youtube-frame data-youtube-id="3objFi_F11k" data-youtube-title="I Wrote About This Before the Trade War">
    <img src="<?php echo esc_url( bigfoot_asset('assets/videos/3objFi_F11k.jpg') ); ?>" alt="" loading="lazy" decoding="async">
    <a class="youtube-play" href="https://www.youtube.com/watch?v=3objFi_F11k" target="_blank" rel="noopener noreferrer" data-youtube-play data-youtube-id="3objFi_F11k" data-youtube-title="I Wrote About This Before the Trade War" aria-label="Play video: I Wrote About This Before the Trade War">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.8c0-.8.9-1.3 1.6-.9l9 6.2a1.1 1.1 0 0 1 0 1.8l-9 6.2c-.7.5-1.6 0-1.6-.9V5.8Z"/></svg>
    </a>
    <span class="youtube-duration">6:21</span>
  </div>
  <div class="video-card-copy">
    <span class="video-card-category">Bigfoot perspective · Steven Williams</span>
    <h4><a href="https://www.youtube.com/watch?v=3objFi_F11k" target="_blank" rel="noopener noreferrer">I Wrote About This Before the Trade War</a></h4>
    <p>A broader reflection on Canadian competition, trade dependence and infrastructure, alongside Steven Williams’ book, Monopoly Nation .</p>
    <div class="video-card-meta"><span>6:21</span><a href="https://www.youtube.com/watch?v=3objFi_F11k" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></div>
  </div>
</article>
          </div>
        </details>
        <details class="archive-disclosure shorts-disclosure">
          <summary>Shorts and quick updates <span>14 recent clips</span></summary>
          <ul class="shorts-list">
            <li><a href="https://www.youtube.com/shorts/Grqqx5Rd6fw" target="_blank" rel="noopener noreferrer">Don’t Do That — Ep 8: The Lockout</a><time>Nov 7</time></li>
            <li><a href="https://www.youtube.com/shorts/WMDTJTbRcBM" target="_blank" rel="noopener noreferrer">Don’t Do That — Ep 7: The Deck</a><time>Nov 5</time></li>
            <li><a href="https://www.youtube.com/shorts/IjpuZ5hW_VE" target="_blank" rel="noopener noreferrer">Don’t Do That — Ep 6: The Top Step</a><time>Nov 3</time></li>
            <li><a href="https://www.youtube.com/shorts/DxcE_HVkHig" target="_blank" rel="noopener noreferrer">Another Damn Meeting</a><time>Oct 29</time></li>
            <li><a href="https://www.youtube.com/shorts/G0H4z7M6OXQ" target="_blank" rel="noopener noreferrer">Don’t Do That — Ep 5: The Promise</a><time>Oct 28</time></li>
            <li><a href="https://www.youtube.com/shorts/wF-1oOASNyw" target="_blank" rel="noopener noreferrer">Don’t Do That — Ep 4: Smile, Darlin’</a><time>Oct 26</time></li>
            <li><a href="https://www.youtube.com/shorts/XbA2kgOz8bI" target="_blank" rel="noopener noreferrer">Don’t Do That — Ep 3: Sexual Harassment</a><time>Oct 23</time></li>
            <li><a href="https://www.youtube.com/shorts/IkLuFxC8snk" target="_blank" rel="noopener noreferrer">The Safety Meeting</a><time>Oct 22</time></li>
            <li><a href="https://www.youtube.com/shorts/7W4KYSV2EHQ" target="_blank" rel="noopener noreferrer">Don’t Do That — Ep 2: The Load</a><time>Oct 21</time></li>
            <li><a href="https://www.youtube.com/shorts/lfrCcDTf3VM" target="_blank" rel="noopener noreferrer">Don’t Do That — Ep 1: The Forklift Express</a><time>Oct 20</time></li>
            <li><a href="https://www.youtube.com/shorts/buDTa-o_pw8" target="_blank" rel="noopener noreferrer">Not Losing Bids? Get in the Room.</a><time>Oct 20</time></li>
            <li><a href="https://www.youtube.com/shorts/TbpphHB-2_U" target="_blank" rel="noopener noreferrer">The “I Know” Guy</a><time>Oct 19</time></li>
            <li><a href="https://www.youtube.com/shorts/p9hscCXg7Hs" target="_blank" rel="noopener noreferrer">Genuine Partnership, Lasting Value · AF Echo Bay</a><time>Oct 19</time></li>
            <li><a href="https://www.youtube.com/shorts/Br7dqmbITI4" target="_blank" rel="noopener noreferrer">Local Capability, Shared Opportunity · AF Echo Bay</a><time>Oct 19</time></li>
          </ul>
        </details>
      </div>
    </section>

    <section class="faq-section section-pad" id="faq" aria-labelledby="faq-title">
      <div class="container faq-grid">
        <div class="faq-intro">
          <p class="eyebrow">Business services</p>
          <h2 id="faq-title">Straight answers.</h2>
          <p>Questions about where we work, what we do, or how to get started?</p>
          <a class="text-link" href="<?php echo esc_url( bigfoot_booking_url() ); ?>" target="_blank" rel="noopener noreferrer">Book an introductory call <svg class="link-arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4 12 12 4M5 4h7v7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        </div>
        <div class="faq-list">
          <details class="faq-item">
            <summary><span>Where is Bigfoot BDS based?</span><span class="faq-plus" aria-hidden="true"></span></summary>
            <div class="faq-answer"><p>Bigfoot Business Development Strategies is headquartered in Hope, British Columbia, with team presence in Prince Rupert, BC, serving clients throughout Western Canada.</p></div>
          </details>
          <details class="faq-item">
            <summary><span>What does Bigfoot BDS do?</span><span class="faq-plus" aria-hidden="true"></span></summary>
            <div class="faq-answer"><p>Bigfoot BDS provides business development services for contractors, Indigenous partners, and industrial businesses: market entry, partnership and joint venture development, opportunity identification, contractor introductions, project management, safety, QA/QC and estimating support for smaller companies, and sales strategy and market research.</p></div>
          </details>
          <details class="faq-item">
            <summary><span>Which sectors does Bigfoot BDS work in?</span><span class="faq-plus" aria-hidden="true"></span></summary>
            <div class="faq-answer"><p>Energy, mining, infrastructure, construction, and industrial services.</p></div>
          </details>
          <details class="faq-item">
            <summary><span>How do we start?</span><span class="faq-plus" aria-hidden="true"></span></summary>
            <div class="faq-answer"><p>Book an introductory call. We will talk through your market, your capacity, and where the real opportunities are, and tell you honestly whether we can help.</p></div>
          </details>
        </div>
      </div>
    </section>

    <section class="contact-section section-pad" id="contact" aria-labelledby="contact-title">
      <div class="container">
        <div class="contact-top">
          <div class="contact-message">
            <p class="eyebrow eyebrow-light">Contact Bigfoot BDS</p>
            <h2 id="contact-title">Let’s talk about the work ahead.</h2>
            <p>Headquartered in Hope, British Columbia. Serving Western Canada.</p>
            <p>Send us your website and we will send you a quick look at what we see available for your business. Free, no strings.</p>
            <div class="contact-actions">
              <a class="button button-gold" href="<?php echo esc_url( bigfoot_booking_url() ); ?>" target="_blank" rel="noopener noreferrer">Book an introductory call</a>
              <a class="contact-phone" href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', bigfoot_phone() ) ); ?>">Or call <?php echo esc_html( bigfoot_phone() ); ?></a>
            </div>
          </div>
          <div class="contact-direct">
            <p class="eyebrow eyebrow-light">Reach out directly</p>
            <a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', bigfoot_phone() ) ); ?>"><span>Phone</span><strong><?php echo esc_html( bigfoot_phone() ); ?></strong></a>
            <a href="mailto:<?php echo esc_attr( bigfoot_email() ); ?>"><span>Email Steven</span><?php echo esc_html( bigfoot_email() ); ?></a>
            <a href="mailto:leanne@bigfootbds.com"><span>Email Leanne</span><strong>leanne@bigfootbds.com</strong></a>
            <a href="https://maps.google.com/?q=Hope,+British+Columbia,+Canada" target="_blank" rel="noopener noreferrer"><span>Location</span><strong>Hope, BC · Open map</strong></a>
          </div>
        </div>
        <div class="contact-form-wrap">
          <div class="contact-form-intro">
            <p class="eyebrow">Free website review</p>
            <h3>Tell us what you are working on.</h3>
            <p>Send us your website and we will share a quick look at what we see available for your business. Free, no strings.</p>
          </div>
          <form class="contact-form mail-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" >
            <input type="hidden" name="action" value="bigfoot_contact">
            <input type="hidden" name="bigfoot_form_type" value="contact">
            <?php wp_nonce_field( 'bigfoot_contact_contact', 'bigfoot_contact_nonce', false ); ?>
            <label class="form-trap" aria-hidden="true">Leave this field empty<input type="text" name="website_confirm" tabindex="-1" autocomplete="off"></label>
            <?php if ( isset( $_GET['bigfoot_form'] ) && in_array( sanitize_key( wp_unslash( $_GET['bigfoot_form'] ) ), array( 'sent', 'error' ), true ) && isset( $_GET['form_type'] ) && 'contact' === sanitize_key( wp_unslash( $_GET['form_type'] ) ) ) : ?>
              <?php if ( 'sent' === sanitize_key( wp_unslash( $_GET['bigfoot_form'] ) ) ) : ?>
              <p class="form-success" role="status">Thanks — your message has been sent. We’ll be in touch soon.</p>
            <?php else : ?>
              <p class="form-error" role="alert">We couldn’t send your message. Please check the required fields and try again.</p>
            <?php endif; ?>
            <?php endif; ?>
            <label class="form-field"><span>Name <b>*</b></span><input type="text" name="name" autocomplete="name" required></label>
            <label class="form-field"><span>Company <b>*</b></span><input type="text" name="company" autocomplete="organization" required></label>
            <label class="form-field"><span>Email <b>*</b></span><input type="email" name="email" autocomplete="email" required></label>
            <label class="form-field"><span>Phone (optional)</span><input type="tel" name="phone" autocomplete="tel"></label>
            <label class="form-field form-field-wide"><span>Your website (optional)</span><input type="url" name="website" autocomplete="url"></label>
            <label class="form-field form-field-wide"><span>What are you working on? <b>*</b></span><textarea name="project" rows="3" required></textarea></label>
            <div class="form-submit-row">
              <button class="button button-gold" type="submit">Send Message</button>
              <p class="form-note">Your information is sent securely to the Bigfoot BDS team.</p>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
