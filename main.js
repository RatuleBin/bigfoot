(() => {
  const menuButton = document.querySelector(".menu-toggle");
  const nav = document.querySelector("#primary-nav");

  if (menuButton && nav) {
    const mobileMenuQuery = window.matchMedia("(max-width: 850px)");
    const closeMenu = ({ returnFocus = false } = {}) => {
      nav.classList.remove("is-open");
      menuButton.setAttribute("aria-expanded", "false");
      menuButton.setAttribute("aria-label", "Open navigation");
      if (returnFocus) menuButton.focus();
    };

    menuButton.addEventListener("click", () => {
      const open = menuButton.getAttribute("aria-expanded") === "true";
      menuButton.setAttribute("aria-expanded", String(!open));
      menuButton.setAttribute("aria-label", open ? "Open navigation" : "Close navigation");
      nav.classList.toggle("is-open", !open);
    });

    nav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => closeMenu());
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && menuButton.getAttribute("aria-expanded") === "true") {
        closeMenu({ returnFocus: true });
      }
    });

    document.addEventListener("click", (event) => {
      if (menuButton.getAttribute("aria-expanded") !== "true") return;
      if (!nav.contains(event.target) && !menuButton.contains(event.target)) closeMenu();
    });

    const resetMenuOnViewportChange = () => closeMenu();
    if (typeof mobileMenuQuery.addEventListener === "function") mobileMenuQuery.addEventListener("change", resetMenuOnViewportChange);
    else mobileMenuQuery.addListener(resetMenuOnViewportChange);

    const navLinks = [...nav.querySelectorAll('a[href^="#"]')]
      .filter((link) => link.getAttribute("href").length > 1);
    const observedSections = navLinks
      .map((link) => document.getElementById(link.getAttribute("href").slice(1)))
      .filter((section) => section && section.id);

    if ("IntersectionObserver" in window) {
      const navObserver = new IntersectionObserver((entries) => {
        const current = entries
          .filter((entry) => entry.isIntersecting)
          .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
        if (!current) return;
        navLinks.forEach((link) => {
          const active = link.getAttribute("href") === `#${current.target.id}`;
          if (active) link.setAttribute("aria-current", "location");
          else link.removeAttribute("aria-current");
        });
      }, { rootMargin: "-32% 0px -58% 0px", threshold: [0, 0.08, 0.25] });
      observedSections.forEach((section) => navObserver.observe(section));
    }
  }

  // The hero video is atmospheric, silent and intentionally opt-in on
  // small screens or for visitors who prefer reduced motion.
  const heroVideo = document.querySelector("#hero-video");
  const motionToggle = document.querySelector("#hero-motion-toggle");
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const narrowViewport = window.matchMedia("(max-width: 850px)");
  let heroManuallyControlled = false;

  const updateMotionToggle = (playing) => {
    if (!motionToggle) return;
    motionToggle.setAttribute("aria-pressed", String(playing));
    motionToggle.setAttribute("aria-label", playing ? "Pause background video" : "Play background video");
    const label = motionToggle.querySelector("span");
    if (label) label.textContent = playing ? "Pause background video" : "Play background video";
  };

  const playHero = async () => {
    if (!heroVideo) return false;
    heroVideo.muted = true;
    try {
      await heroVideo.play();
      const playing = !heroVideo.paused;
      updateMotionToggle(playing);
      return playing;
    } catch {
      updateMotionToggle(false);
      return false;
    }
  };

  if (heroVideo && motionToggle) {
    heroVideo.addEventListener("play", () => updateMotionToggle(!heroVideo.paused));
    heroVideo.addEventListener("pause", () => updateMotionToggle(!heroVideo.paused));

    motionToggle.addEventListener("click", async () => {
      heroManuallyControlled = true;
      if (heroVideo.paused) await playHero();
      else heroVideo.pause();
    });

    if (!reduceMotion.matches && !narrowViewport.matches) {
      playHero();
    }

    const handleMotionPreference = () => {
      if (reduceMotion.matches) {
        heroVideo.pause();
        heroVideo.currentTime = 0;
        updateMotionToggle(false);
      } else if (!narrowViewport.matches && !heroManuallyControlled) {
        playHero();
      }
    };
    const handleViewport = () => {
      if (narrowViewport.matches && !heroVideo.paused) {
        heroVideo.pause();
        heroVideo.currentTime = 0;
        updateMotionToggle(false);
      } else if (!narrowViewport.matches && !reduceMotion.matches && !heroManuallyControlled) {
        playHero();
      }
    };

    if (typeof reduceMotion.addEventListener === "function") reduceMotion.addEventListener("change", handleMotionPreference);
    else reduceMotion.addListener(handleMotionPreference);
    if (typeof narrowViewport.addEventListener === "function") narrowViewport.addEventListener("change", handleViewport);
    else narrowViewport.addListener(handleViewport);
  }

  // Local video clips do not fetch or play until the visitor asks for them.
  document.querySelectorAll("[data-local-media]").forEach((media) => {
    const frame = media.querySelector(".local-film-frame");
    const video = media.querySelector("video.local-video");
    const button = media.querySelector("[data-local-play]");
    if (!frame || !video || !button) return;

    button.addEventListener("click", async () => {
      video.controls = true;
      video.muted = true;
      frame.classList.add("is-playing");
      try {
        await video.play();
      } catch {
        frame.classList.remove("is-playing");
        video.controls = false;
      }
    });

    video.addEventListener("ended", () => {
      video.pause();
      video.currentTime = 0;
      video.controls = false;
      frame.classList.remove("is-playing");
      button.focus({ preventScroll: true });
    });
  });

  // Load privacy-enhanced YouTube embeds only on explicit activation.
  document.querySelectorAll("[data-youtube-play]").forEach((playLink) => {
    playLink.addEventListener("click", (event) => {
      const videoId = playLink.dataset.youtubeId;
      if (!videoId) return;
      const frame = playLink.closest("[data-youtube-frame]") || playLink.closest(".partnership-thumb");
      if (!frame) return;
      event.preventDefault();

      const title = playLink.dataset.youtubeTitle || frame.dataset.youtubeTitle || "Bigfoot BDS video";
      const iframe = document.createElement("iframe");
      iframe.className = "youtube-embed";
      iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(videoId)}?autoplay=1&rel=0&playsinline=1`;
      iframe.title = title;
      iframe.loading = "eager";
      iframe.referrerPolicy = "strict-origin-when-cross-origin";
      iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
      iframe.allowFullscreen = true;
      iframe.setAttribute("allowfullscreen", "");
      iframe.setAttribute("tabindex", "0");
      frame.classList.add("is-playing");
      frame.replaceChildren(iframe);
      iframe.focus({ preventScroll: true });
    });
  });

  // Contact/partner forms open a prepared email draft; no form data is sent
  // to this static concept or stored in the browser.
  document.querySelectorAll("[data-mail-form]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      const recipient = "steve@bigfootbds.com";
      const subject = encodeURIComponent(form.dataset.subject || "Message from Bigfoot BDS website");
      const body = [...new FormData(form)]
        .map(([label, value]) => `${label}: ${String(value).trim()}`)
        .join("\n");
      window.location.href = `mailto:${recipient}?subject=${subject}&body=${encodeURIComponent(body)}`;
    });
  });

  // Reveal content in a calm, intentional rhythm as each section enters view.
  // Nothing is hidden unless the observer is available and motion is allowed.
  if (!reduceMotion.matches && "IntersectionObserver" in window) {
    const revealGroups = [
      [".intro-heading, .intro-detail, .section-heading, .quote-copy, .local-film, .indigenous-copy, .indigenous-detail, .partner-intro, .partner-models, .partner-form-panel, .experience-copy, .region-card, .featured-video, .faq-intro, .contact-message, .contact-direct, .contact-form-wrap", 0],
      [".service-row, .steps-list li, .video-card, .faq-item", 90],
    ];
    const revealNodes = new Map();
    revealGroups.forEach(([selector, stagger]) => {
      document.querySelectorAll(selector).forEach((node, index) => {
        if (revealNodes.has(node)) return;
        revealNodes.set(node, Math.min(index % 4, 3) * stagger);
      });
    });

    if (revealNodes.size) {
      revealNodes.forEach((delay, node) => {
        node.classList.add("reveal-item");
        node.style.setProperty("--reveal-delay", `${delay}ms`);
      });
      document.querySelectorAll(".steps-list").forEach((list) => list.classList.add("reveal-item"));
      document.documentElement.classList.add("scroll-reveal-ready");

      const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        });
      }, { rootMargin: "0px 0px -7% 0px", threshold: 0.12 });

      document.querySelectorAll(".reveal-item").forEach((node) => revealObserver.observe(node));
    }
  }

  // A restrained pointer parallax adds depth to the landscape without
  // affecting touch screens or visitors who prefer reduced motion.
  const hero = document.querySelector(".hero");
  const finePointer = window.matchMedia("(pointer: fine)");
  if (hero && !reduceMotion.matches && finePointer.matches) {
    let framePending = false;
    let driftX = 0;
    let driftY = 0;
    const paintHeroDrift = () => {
      hero.style.setProperty("--hero-drift-x", `${driftX}px`);
      hero.style.setProperty("--hero-drift-y", `${driftY}px`);
      framePending = false;
    };
    hero.addEventListener("pointermove", (event) => {
      const bounds = hero.getBoundingClientRect();
      driftX = ((event.clientX - bounds.left) / bounds.width - 0.5) * -10;
      driftY = ((event.clientY - bounds.top) / bounds.height - 0.5) * -7;
      if (!framePending) {
        framePending = true;
        window.requestAnimationFrame(paintHeroDrift);
      }
    }, { passive: true });
    hero.addEventListener("pointerleave", () => {
      driftX = 0;
      driftY = 0;
      if (!framePending) {
        framePending = true;
        window.requestAnimationFrame(paintHeroDrift);
      }
    }, { passive: true });
  }

  const year = document.querySelector("#current-year");
  if (year) year.textContent = String(new Date().getFullYear());
})();
