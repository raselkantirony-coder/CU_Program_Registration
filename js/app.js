/**
 * ============================================================================
 * Department of History, University of Chittagong
 * 60th Diamond Jubilee & Reunion (1966 - 2026) — Final Lean & Secure JS v8
 * - Zero SMS API Hassle | Maximum Financial Anti-Claim Protection
 * - 1 Mobile = 1 Form (+880 fixed, paste-safe) | Unique TrxID
 * - Official A4 Admit Card Unlocked ONLY after Admin Approval
 * - Dual Compatible: GitHub Pages Preview & Live cPanel/XAMPP PHP+MySQL
 * Developed by: Rasel Kanti Rony (https://raselkantirony-coder.github.io/my-portfolio/)
 * ============================================================================
 */

(function () {
  "use strict";

  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  const DEADLINE_ISO = "2027-01-22T23:59:59+06:00";
  const EVENT_ISO    = "2027-01-29T09:00:00+06:00";

  const FEES = {
    alumni:  { label: "প্রাক্তন শিক্ষার্থী (Alumni)", amount: 1000 },
    student: { label: "বর্তমান শিক্ষার্থী (Current Students)", amount: 500 },
    faculty: { label: "শিক্ষক ও কর্মকর্তা (Faculty)", amount: 1000 },
    spouseFee: 1000,
    childFee: 500
  };

  let PAYMENT_ACCOUNTS = {
    bKash: {
      title: "বিকাশ মার্চেন্ট পেমেন্ট (bKash Make Payment)",
      number: "01711-000060",
      type: "অফিশিয়াল bKash Merchant — অ্যাপের Make Payment অপশন ব্যবহার করুন",
      note: "বিকাশ Make Payment করার সময় Reference ঘরে আপনার রেজিস্ট্রেশন মোবাইল নাম্বারটি লিখুন। পরিবারের একাধিক সদস্য একই বিকাশ (Sender) নাম্বার থেকে আলাদা পেমেন্ট করতে পারবেন, তবে প্রত্যেকের রেজিস্ট্রেশন মোবাইল ও TrxID আলাদা হতে হবে।"
    },
    Bank: {
      title: "United Commercial Bank PLC — OR Nizam Road Branch, Chattogram",
      number: "0582112000047257",
      type: "Account Name: CU HISTORY ALUMNI ASSOCIATION | Routing: 245155802 | SWIFT: UCBLBDDH",
      note: "যেকোনো শাখা বা ব্যাংক অ্যাপ (BEFTN / NPSB / RTGS) থেকে উপরের অ্যাকাউন্টে ফি জমা দিয়ে ডিপোজিট স্লিপ বা অনলাইন রিসিটের ছবি/PDF এবং রেফারেন্স নম্বর দিন।"
    }
  };

  const HERITAGE_SLIDES = [
    { cat: "archive", era: "৭ নভেম্বর ১৯৭০ • দুর্লভ আর্কাইভ", title: "১৯৭০ সালের চট্টগ্রাম বিশ্ববিদ্যালয় প্রাঙ্গণ", desc: "যুক্তরাজ্যের National Archives (CO 1069-511-38)-এ সংরক্ষিত চবির প্রতিষ্ঠাকালীন দুর্লভ আলোকচিত্র।", src: "assets/images/carousel/01-cu-archival-1970.jpg" },
    { cat: "archive", era: "১৯৬৬ • মাস্টারপ্ল্যান", title: "চট্টগ্রাম বিশ্ববিদ্যালয়ের ১৯৬৬ সালের মূল মাস্টারপ্ল্যান", desc: "স্থপতি মাজহারুল ইসলাম প্রণীত ঐতিহাসিক Physical Master Plan।", src: "assets/images/carousel/02-cu-master-plan-1966.jpg", contain: true },
    { cat: "arts-museum", era: "১৯৬৬ প্রতিষ্ঠাতা অনুষদ", title: "কলা ও মানববিদ্যা অনুষদ (ইতিহাস বিভাগের সূচনাপ্রাঙ্গণ)", desc: "১৮ নভেম্বর ১৯৬৬ যে চারটি প্রতিষ্ঠাতা বিভাগ নিয়ে চবির যাত্রা শুরু, তার প্রাণকেন্দ্র।", src: "assets/images/carousel/03-arts-faculty-front.jpg" },
    { cat: "arts-museum", era: "কলা অনুষদ ভবন", title: "কলা ও মানববিদ্যা অনুষদ — ইতিহাস বিভাগের ৬ দশকের স্মৃতি", desc: "৬০ বছর ধরে ইতিহাস বিভাগের ক্লাসরুম, সেমিনার লাইব্রেরি, গবেষণা ও হাজারো শিক্ষার্থীর মিলনস্থল।", src: "assets/images/carousel/04-arts-faculty-wide.jpg" },
    { cat: "arts-museum", era: "১৪ জুন ১৯৭৩ • জাদুঘর", title: "চট্টগ্রাম বিশ্ববিদ্যালয় জাদুঘর — ইতিহাস বিভাগের অবদান", desc: "১৯৬৬ সালে ইতিহাস বিভাগের ২৪টি প্রত্নবস্তু প্রদর্শনী থেকে সূচনা হয়ে ড. আবদুল করিম ও অধ্যাপক আবুল ফজলের উদ্যোগে প্রতিষ্ঠিত।", src: "assets/images/carousel/05-cu-museum-facade.jpg" },
    { cat: "arts-museum", era: "প্রত্নতত্ত্ব গ্যালারি", title: "চবি জাদুঘরের ঐতিহাসিক প্রত্নবস্তু গ্যালারি", desc: "মধ্যযুগীয় বাংলার ইতিহাস, শিলালিপি, মুদ্রাতত্ত্ব ও ঐতিহাসিক নিদর্শন সংরক্ষণের অন্যতম সমৃদ্ধ জাদুঘর।", src: "assets/images/carousel/06-cu-museum-gallery.jpg" },
    { cat: "arts-museum", era: "দুর্লভ সংগ্রহ", title: "চবি জাদুঘরে সংরক্ষিত ঐতিহ্যবাহী নিদর্শন", desc: "বাংলার ইতিহাস ও সংস্কৃতির দুর্লভ প্রত্নতাত্ত্বিক নিদর্শনসমূহ।", src: "assets/images/carousel/07-cu-museum-artifacts.jpg" },
    { cat: "campus", era: "ক্যাম্পাস ঐতিহ্য", title: "চট্টগ্রাম বিশ্ববিদ্যালয়ের ঐতিহ্যবাহী শাটল ট্রেন", desc: "১ম থেকে ৬৩তম ব্যাচের শিক্ষার্থীদের প্রাণ ও ৬০ বছরের ক্যাম্পাস জীবনের অবিচ্ছেদ্য সঙ্গী।", src: "assets/images/carousel/08-cu-shuttle-train.jpg" },
    { cat: "campus", era: "স্থাপত্য ঐতিহ্য", title: "মাজহারুল ইসলামের লাল ইটের আইকনিক স্থাপত্য", desc: "চট্টগ্রাম বিশ্ববিদ্যালয়ের স্বতন্ত্র লাল ইটের আধুনিক স্থাপত্যশৈলী।", src: "assets/images/carousel/09-cu-red-brick-heritage.jpg" },
    { cat: "campus", era: "মহান মুক্তিযুদ্ধ ১৯৭১", title: "বুদ্ধিজীবী স্মৃতিস্তম্ভ — বীর শহীদদের প্রতি শ্রদ্ধাঞ্জলি", desc: "শিল্পী রশিদ চৌধুরীর নকশাকৃত লাল ইটের স্মৃতিস্তম্ভ — ১৯৭১-এর বীর শহীদদের অমর স্মৃতি।", src: "assets/images/carousel/10-cu-buddhijibi-monument.jpg" },
    { cat: "arts-museum", era: "পাহাড় ও বিদ্যাপীঠ", title: "সবুজ পাহাড়ের পাদদেশে কলা ও মানববিদ্যা অনুষদ", desc: "প্রকৃতি আর জ্ঞানের অপূর্ব মেলবন্ধনে দাঁড়িয়ে থাকা চট্টগ্রাম বিশ্ববিদ্যালয়ের কলা ভবন।", src: "assets/images/carousel/11-arts-building-hills.jpg" },
    { cat: "campus", era: "২,১০০ একর ক্যাম্পাস", title: "হাটহাজারীর সবুজ পাহাড় ও উপত্যকায় চবি ক্যাম্পাস", desc: "দেশের অন্যতম বৃহৎ ও প্রাকৃতিক সৌন্দর্যে ভরপুর চট্টগ্রাম বিশ্ববিদ্যালয়ের প্রাঙ্গণ।", src: "assets/images/carousel/12-cu-green-valley.jpg" },
    { cat: "campus", era: "শরতের ক্যাম্পাস", title: "কাশফুল ও সবুজ টিলায় মোড়া আবাসিক প্রাঙ্গণ", desc: "পাহাড়ি টিলা, কাশফুল আর হল জীবনের নস্টালজিক স্মৃতিতে ভরা ক্যাম্পাস।", src: "assets/images/carousel/13-cu-kashful-campus.jpg" },
    { cat: "campus", era: "আবাসিক হল", title: "আলাওল হল ও সবুজ খেলার মাঠ (আকাশদৃশ্য)", desc: "ইতিহাস বিভাগের বহু প্রাক্তন শিক্ষার্থীর স্মৃতিবিজড়িত ঐতিহ্যবাহী আলাওল হল প্রাঙ্গণ।", src: "assets/images/carousel/14-cu-alaol-hall.jpg" }
  ];

  const state = {
    liveBackend: false,
    csrfToken: "",
    selectedMethod: "bKash",
    photoSelected: false,
    photoPreviewUrl: "",
    receiptSelected: false,
    isOpen: Date.now() <= new Date(DEADLINE_ISO).getTime(),
    serverClockOffsetMs: 0,
    deadlineMs: new Date(DEADLINE_ISO).getTime(),
    eventMs: new Date(EVENT_ISO).getTime(),
    totalRegistrations: 0,
    activeRecord: null,
    localUsedPhones: new Set(),
    localUsedTrxIds: new Set(),
    carouselFilter: "all",
    carouselMode: "cinema",
    swiperInstance: null
  };

  function toBnDigits(val) {
    return String(val).replace(/\d/g, (d) => "০১২৩৪৫৬৭৮৯"[d]);
  }

  function getBnOrdinalBatch(n) {
    const bn = toBnDigits(n);
    if (n === 1) return `${bn}ম ব্যাচ`;
    if (n === 2 || n === 3) return `${bn}য় ব্যাচ`;
    if (n === 4) return `${bn}র্থ ব্যাচ`;
    if (n === 5 || (n >= 7 && n <= 10)) return `${bn}ম ব্যাচ`;
    if (n === 6) return `${bn}ষ্ঠ ব্যাচ`;
    return `${bn}তম ব্যাচ`;
  }

  function formatBDT(amount) {
    return `৳ ${Number(amount || 0).toLocaleString("en-US")}`;
  }

  function escapeHtml(str) {
    return String(str || "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  function showAlert(message, type = "info") {
    const stack = $("#globalAlertStack");
    if (!stack) return;
    const id = "al_" + Date.now() + Math.floor(Math.random() * 100);
    const icons = {
      success: "bi-check-circle-fill",
      danger: "bi-exclamation-triangle-fill",
      warning: "bi-info-circle-fill",
      info: "bi-bell-fill"
    };
    stack.insertAdjacentHTML("beforeend", `
      <div id="${id}" class="alert alert-${type} alert-dismissible fade show shadow-lg border-0 d-flex align-items-center gap-2 mb-2" role="alert" style="border-radius:14px;">
        <i class="bi ${icons[type] || "bi-bell-fill"} fs-5"></i>
        <div class="fw-semibold">${escapeHtml(message)}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>`);
    setTimeout(() => { const el = document.getElementById(id); if (el) el.remove(); }, 6000);
  }

  function safeScrollTo(el) {
    if (!el) return;
    const top = el.getBoundingClientRect().top + window.pageYOffset - 84;
    window.scrollTo({ top: Math.max(0, top), behavior: "smooth" });
  }

  function sanitize10DigitInput(raw) {
    let d = String(raw || "").replace(/\D/g, "");
    if (d.startsWith("880")) d = d.slice(3);
    if (d.startsWith("0")) d = d.slice(1);
    return d.slice(0, 10);
  }

  function getCanonical11DigitPhone() {
    const raw10 = sanitize10DigitInput($("#regMobile")?.value || "");
    return raw10.length === 10 && /^1[3-9]\d{8}$/.test(raw10) ? ("0" + raw10) : "";
  }

  function updateLiveBkashReferenceBadge() {
    const canonical = getCanonical11DigitPhone();
    const refEl = $("#liveBkashRefNumber");
    const last9El = $("#liveBkashRefLast9");
    const copyBtn = $("#copyMyRefPhoneBtn");
    if (!refEl) return;
    if (canonical) {
      refEl.textContent = canonical;
      if (last9El) last9El.textContent = canonical.slice(-9);
      if (copyBtn) { copyBtn.dataset.copyText = canonical; copyBtn.classList.remove("d-none"); }
    } else {
      refEl.textContent = "আগে উপরের ঘরে আপনার মোবাইল নাম্বার লিখুন";
      if (last9El) last9El.textContent = "---------";
      copyBtn?.classList.add("d-none");
    }
  }

  function populateAcademicDropdowns() {
    const batchSel = $("#regBatch");
    if (batchSel) {
      const bOpts = [`<option value="">ব্যাচ নির্বাচন করুন (১ম — ৬৩তম)...</option>`];
      for (let i = 1; i <= 63; i++) {
        const lbl = getBnOrdinalBatch(i);
        bOpts.push(`<option value="${lbl}">${lbl}</option>`);
      }
      batchSel.innerHTML = bOpts.join("");
    }
    const sessionSel = $("#regSession");
    if (sessionSel) {
      const sOpts = [`<option value="">শিক্ষাবর্ষ / সেশন নির্বাচন করুন...</option>`];
      for (let yr = 2025; yr >= 1966; yr--) {
        const val = `${yr}-${yr + 1}`;
        sOpts.push(`<option value="${val}">${val}</option>`);
      }
      sessionSel.innerHTML = sOpts.join("");
    }
  }

  // ---------- Cinematic & 3D Coverflow Carousel ----------
  function buildHeritageCarousel() {
    const list = state.carouselFilter === "all"
      ? HERITAGE_SLIDES
      : HERITAGE_SLIDES.filter((s) => s.cat === state.carouselFilter);

    const wrapper = $("#heritageSwiperWrapper");
    const thumbs  = $("#heritageThumbsStrip");
    const swiperEl = $("#heritageMainSwiper");
    if (!wrapper || !swiperEl) return;

    if (state.swiperInstance) {
      try { state.swiperInstance.destroy(true, true); } catch {}
      state.swiperInstance = null;
    }

    swiperEl.classList.toggle("mode-coverflow", state.carouselMode === "coverflow");

    wrapper.innerHTML = list.map((s, idx) => `
      <div class="swiper-slide">
        <div class="heritage-slide-card ${s.contain ? "contain-photo" : ""}"
             data-gallery-src="${escapeHtml(s.src)}"
             data-gallery-title="${escapeHtml(s.title)}"
             data-gallery-desc="${escapeHtml(s.desc)}">
          <img src="${escapeHtml(s.src)}" alt="${escapeHtml(s.title)}" loading="${idx < 2 ? "eager" : "lazy"}">
          <div class="heritage-slide-overlay">
            <div class="d-flex align-items-center justify-content-between gap-2">
              <span class="slide-era-pill"><i class="bi bi-gem"></i> ${escapeHtml(s.era)}</span>
              <span class="slide-counter-pill font-en">${toBnDigits(String(idx + 1).padStart(2, "0"))} / ${toBnDigits(String(list.length).padStart(2, "0"))}</span>
            </div>
            <div>
              <h3 class="fw-bold text-white mb-1" style="font-size:clamp(1.2rem,2.3vw,1.9rem); text-shadow:0 3px 12px rgba(0,0,0,0.8);">${escapeHtml(s.title)}</h3>
              <p class="small text-white-50 mb-0" style="max-width:740px;">${escapeHtml(s.desc)} <span class="text-warning fw-semibold ms-1"><i class="bi bi-arrows-fullscreen"></i> বড় করে দেখুন</span></p>
            </div>
          </div>
        </div>
      </div>`).join("");

    if (thumbs) {
      thumbs.innerHTML = list.map((s, idx) => `
        <button type="button" class="heritage-thumb-btn ${idx === 0 ? "active" : ""}" data-thumb-index="${idx}" title="${escapeHtml(s.title)}">
          <img src="${escapeHtml(s.src)}" alt="${escapeHtml(s.title)}" loading="lazy">
        </button>`).join("");
    }

    if (typeof window.Swiper === "undefined") return;
    const isCoverflow = state.carouselMode === "coverflow";
    state.swiperInstance = new window.Swiper("#heritageMainSwiper", {
      loop: list.length > 2,
      speed: 760,
      grabCursor: true,
      centeredSlides: true,
      effect: isCoverflow ? "coverflow" : "fade",
      fadeEffect: { crossFade: true },
      slidesPerView: isCoverflow ? "auto" : 1,
      coverflowEffect: { rotate: 22, stretch: 0, depth: 180, modifier: 1.15, slideShadows: true },
      breakpoints: isCoverflow ? {
        0: { slidesPerView: 1.08, spaceBetween: 14 },
        768: { slidesPerView: 1.55, spaceBetween: 24 },
        1200: { slidesPerView: 1.85, spaceBetween: 30 }
      } : {},
      autoplay: { delay: 4400, disableOnInteraction: false, pauseOnMouseEnter: true },
      navigation: { nextEl: "#heritageMainSwiper .swiper-button-next", prevEl: "#heritageMainSwiper .swiper-button-prev" },
      on: {
        slideChange: function () {
          const realIdx = this.realIndex || 0;
          $$(".heritage-thumb-btn").forEach((tb, i) => tb.classList.toggle("active", i === realIdx));
          $(`.heritage-thumb-btn[data-thumb-index="${realIdx}"]`)?.scrollIntoView({ behavior: "smooth", inline: "center", block: "nearest" });
        }
      }
    });
  }

  // ---------- Live PHP/MySQL Backend Auto-Sync ----------
  async function syncWithLiveBackend() {
    try {
      const res = await fetch("api/stats.php", { cache: "no-store" });
      if (!res.ok) return;
      const ct = (res.headers.get("content-type") || "").toLowerCase();
      if (!ct.includes("application/json")) return;
      const data = await res.json();
      if (!data || !data.success) return;

      state.liveBackend = true;
      if (data.csrf_token) {
        state.csrfToken = data.csrf_token;
        if ($("#csrfTokenInput")) $("#csrfTokenInput").value = data.csrf_token;
      }
      state.serverClockOffsetMs = Number(data.server_now_ms || Date.now()) - Date.now();
      if (data.deadline_ms) state.deadlineMs = Number(data.deadline_ms);
      if (data.event_ms) state.eventMs = Number(data.event_ms);
      if (data.payment_accounts) {
        PAYMENT_ACCOUNTS = data.payment_accounts;
        renderManualPaymentDetails(state.selectedMethod);
      }
      animateCounter(Number(data.total_registrations || 0));
      if (!data.is_open && state.isOpen) enforceRegistrationClosedUI();
    } catch {
      state.liveBackend = false;
    }
  }

  function animateCounter(targetVal) {
    const el = $("#liveTotalRegistrations");
    if (!el) return;
    const startVal = Number(el.dataset.currentVal || 0);
    const endVal = Math.max(0, Number(targetVal || 0));
    el.dataset.currentVal = String(endVal);
    if (startVal === endVal) { el.textContent = toBnDigits(endVal.toLocaleString("en-US")); return; }
    const duration = 850, startTime = performance.now();
    function step(now) {
      const p = Math.min(1, (now - startTime) / duration);
      el.textContent = toBnDigits(Math.round(startVal + (endVal - startVal) * (1 - Math.pow(1 - p, 3))).toLocaleString("en-US"));
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  function enforceRegistrationClosedUI() {
    state.isOpen = false;
    $("#regOpenContainer")?.classList.add("d-none");
    $("#regClosedContainer")?.classList.remove("d-none");
    const badge = $("#heroRegStatusBadge");
    if (badge) { badge.className = "badge bg-danger rounded-pill px-3 py-2 ms-1"; badge.innerHTML = `<i class="bi bi-lock-fill me-1"></i>Registration Closed`; }
    if ($("#countdownTitleText")) $("#countdownTitleText").textContent = "Registration Closed — নিবন্ধন বন্ধ";
  }

  function initCountdown() {
    let lastSec = -1;
    function tick() {
      const nowMs = Date.now() + state.serverClockOffsetMs;
      let remaining = state.deadlineMs - nowMs;
      if (remaining <= 0) {
        if (state.isOpen) enforceRegistrationClosedUI();
        remaining = Math.max(0, state.eventMs - nowMs);
      }
      const d = Math.floor(remaining / 86400000);
      const h = Math.floor((remaining % 86400000) / 3600000);
      const m = Math.floor((remaining % 3600000) / 60000);
      const s = Math.floor((remaining % 60000) / 1000);
      if ($("#cdDays")) $("#cdDays").textContent = toBnDigits(String(d).padStart(2, "0"));
      if ($("#cdHours")) $("#cdHours").textContent = toBnDigits(String(h).padStart(2, "0"));
      if ($("#cdMinutes")) $("#cdMinutes").textContent = toBnDigits(String(m).padStart(2, "0"));
      if ($("#cdSeconds")) {
        $("#cdSeconds").textContent = toBnDigits(String(s).padStart(2, "0"));
        if (s !== lastSec) {
          lastSec = s;
          const box = $("#cdSeconds").closest(".countdown-box");
          if (box) { box.classList.remove("tick-pop"); void box.offsetWidth; box.classList.add("tick-pop"); }
        }
      }
    }
    tick();
    setInterval(tick, 1000);
  }

  function initDiamondCanvas() {
    const canvas = $("#diamondCanvas");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    let w, h;
    function resize() { w = canvas.width = canvas.offsetWidth; h = canvas.height = canvas.offsetHeight; }
    resize();
    window.addEventListener("resize", resize);
    const colors = ["rgba(242,210,114,0.58)", "rgba(56,189,248,0.48)", "rgba(255,255,255,0.4)", "rgba(200,150,46,0.5)"];
    const particles = Array.from({ length: Math.min(44, Math.floor(window.innerWidth / 30)) }, (_, i) => ({
      x: Math.random() * w, y: Math.random() * h, r: 2 + Math.random() * 4,
      vx: (Math.random() - 0.5) * 0.4, vy: -0.22 - Math.random() * 0.4,
      color: colors[i % colors.length], rot: Math.random() * Math.PI
    }));
    function draw() {
      ctx.clearRect(0, 0, w, h);
      particles.forEach((p) => {
        p.x += p.vx; p.y += p.vy; p.rot += 0.008;
        if (p.y < -15) { p.y = h + 15; p.x = Math.random() * w; }
        if (p.x < -15) p.x = w + 15; if (p.x > w + 15) p.x = -15;
        ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.rot); ctx.fillStyle = p.color;
        ctx.beginPath(); ctx.moveTo(0, -p.r); ctx.lineTo(p.r * 0.85, 0); ctx.lineTo(0, p.r); ctx.lineTo(-p.r * 0.85, 0); ctx.closePath(); ctx.fill();
        ctx.restore();
      });
      requestAnimationFrame(draw);
    }
    draw();
  }

  function launchConfetti() {
    const canvas = $("#confettiCanvas");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    canvas.width = window.innerWidth; canvas.height = window.innerHeight;
    const colors = ["#c8962e", "#f2d272", "#003974", "#38bdf8", "#8b1822", "#ffffff"];
    const pieces = Array.from({ length: 110 }, () => ({
      x: Math.random() * canvas.width, y: -20 - Math.random() * 200,
      w: 7 + Math.random() * 6, h: 10 + Math.random() * 7,
      vy: 2.5 + Math.random() * 4, vx: (Math.random() - 0.5) * 3.5,
      rot: Math.random() * 360, vr: (Math.random() - 0.5) * 9,
      color: colors[Math.floor(Math.random() * colors.length)]
    }));
    let frames = 0;
    function tick() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      pieces.forEach((p) => {
        p.x += p.vx; p.y += p.vy; p.rot += p.vr;
        ctx.save(); ctx.translate(p.x, p.y); ctx.rotate((p.rot * Math.PI) / 180);
        ctx.fillStyle = p.color; ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
        ctx.restore();
      });
      if (++frames < 155) requestAnimationFrame(tick);
      else ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
    tick();
  }

  function calculateFees() {
    const cat = $("#regCategory")?.value || "alumni";
    const hasSpouse = $("#regSpouseSelect")?.value === "1";
    const childrenCount = parseInt($("#regChildrenCount")?.value || "0", 10);

    const baseFee = FEES[cat]?.amount || 1000;
    const spouseFee = hasSpouse ? FEES.spouseFee : 0;
    const childrenFee = childrenCount * FEES.childFee;
    const total = baseFee + spouseFee + childrenFee;

    if ($("#feeSummaryBase")) $("#feeSummaryBase").textContent = formatBDT(baseFee);
    if ($("#feeSummarySpouse")) $("#feeSummarySpouse").textContent = formatBDT(spouseFee);
    if ($("#feeSummaryChildren")) $("#feeSummaryChildren").textContent = `${childrenCount} জন × ${formatBDT(FEES.childFee)} = ${formatBDT(childrenFee)}`;
    if ($("#feeSummaryTotal")) $("#feeSummaryTotal").textContent = formatBDT(total);
    if ($("#manualPayAmountHint")) $("#manualPayAmountHint").textContent = formatBDT(total);

    return { baseFee, spouseFee, childrenFee, total, hasSpouse, childrenCount, categoryLabel: FEES[cat]?.label || "" };
  }

  function syncFacultyFieldRequirements() {
    const isFaculty = ($("#regCategory")?.value || "alumni") === "faculty";
    [
      { sel: "#regSession", star: "#sessionReqStar" },
      { sel: "#regBatch", star: "#batchReqStar" },
      { sel: "#regHall", star: "#hallReqStar" }
    ].forEach(({ sel, star }) => {
      const el = $(sel), st = $(star);
      if (el) el.required = !isFaculty;
      if (st) {
        if (isFaculty) { st.className = "badge bg-light text-secondary border fw-normal"; st.textContent = "ঐচ্ছিক"; }
        else { st.className = "text-danger"; st.textContent = "*"; }
      }
    });
  }

  function renderFamilyInputs() {
    const hasSpouse = $("#regSpouseSelect")?.value === "1";
    const spouseWrap = $("#spouseNameWrapper"), spouseInp = $("#regSpouseName");
    if (spouseWrap && spouseInp) {
      spouseWrap.classList.toggle("d-none", !hasSpouse);
      spouseInp.required = hasSpouse;
      if (!hasSpouse) spouseInp.value = "";
    }
    const count = parseInt($("#regChildrenCount")?.value || "0", 10);
    const wrap = $("#childrenNamesContainer");
    if (!wrap) return;
    if (count === 0) { wrap.innerHTML = ""; return; }
    let html = `<div class="p-3 bg-light rounded-4 border mt-2"><div class="fw-bold small text-primary mb-2"><i class="bi bi-people-fill me-1"></i>সন্তানদের নাম লিখুন (${toBnDigits(count)} জন):</div><div class="row g-2">`;
    for (let i = 1; i <= count; i++) {
      html += `<div class="col-md-6"><input type="text" name="children_names[]" class="form-control form-control-sm" placeholder="সন্তান ${toBnDigits(i)} এর পূর্ণ নাম" required></div>`;
    }
    html += `</div></div>`;
    wrap.innerHTML = html;
  }

  function selectPlanAndScroll(planId) {
    const catSelect = $("#regCategory");
    if (catSelect && FEES[planId]) {
      catSelect.value = planId;
      catSelect.classList.remove("category-flash");
      void catSelect.offsetWidth;
      catSelect.classList.add("category-flash");
      syncFacultyFieldRequirements();
      calculateFees();
    }
    safeScrollTo($("#registerSection"));
    if (FEES[planId]) {
      showAlert(`${FEES[planId].label} (${formatBDT(FEES[planId].amount)}) নির্বাচিত হয়েছে — নিচের নিবন্ধন ফর্মটি পূরণ করুন।`, "success");
    }
    setTimeout(() => $("#regFullName")?.focus({ preventScroll: true }), 650);
  }

  function renderManualPaymentDetails(method) {
    state.selectedMethod = method;
    if ($("#paymentMethodInput")) $("#paymentMethodInput").value = method;
    $$(".manual-pay-card").forEach((c) => c.classList.toggle("active", c.dataset.method === method));

    const info = PAYMENT_ACCOUNTS[method];
    const box = $("#manualAccountDetailsBox");
    if (!box || !info) return;

    $("#bkashReferenceBox")?.classList.toggle("d-none", method !== "bKash");

    const senderLbl = $("#senderNumberLabel");
    if (senderLbl) {
      senderLbl.innerHTML = method === "Bank"
        ? `প্রেরকের ব্যাংক অ্যাকাউন্ট / জমাকারীর নাম ও ফোন <span class="text-danger">*</span>`
        : `যে bKash নাম্বার থেকে পেমেন্ট করেছেন (Sender Number — পরিবারের একই নাম্বার থেকে একাধিক পেমেন্ট করা যাবে) <span class="text-danger">*</span>`;
    }
    const trxLbl = $("#trxIdLabel");
    if (trxLbl) {
      trxLbl.innerHTML = method === "Bank"
        ? `ব্যাংক ডিপোজিট স্লিপ / রেফারেন্স নম্বর (Unique) <span class="text-danger">*</span>`
        : `বিকাশ ট্রানজেকশন আইডি — bKash TrxID (একবারই ব্যবহারযোগ্য) <span class="text-danger">*</span>`;
    }

    box.innerHTML = `
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
          <div class="small fw-bold text-danger"><i class="bi bi-bank2 me-1"></i>${escapeHtml(info.title)}</div>
          <div class="fs-5 fw-bold font-en text-dark my-1">${escapeHtml(info.number)}</div>
          <div class="small text-primary fw-semibold">${escapeHtml(info.type)}</div>
        </div>
        <button type="button" class="btn btn-sm btn-his-royal rounded-3 px-3" data-copy-text="${escapeHtml(info.number)}">
          <i class="bi bi-clipboard-check me-1"></i>নম্বর কপি করুন
        </button>
      </div>
      <div class="small text-secondary mt-2 pt-2 border-top">${escapeHtml(info.note)}</div>`;

    updateLiveBkashReferenceBadge();
  }

  function initPhoneNormalizer() {
    const phoneInput = $("#regMobile");
    if (!phoneInput) return;
    const handleNormalize = () => {
      const cleaned10 = sanitize10DigitInput(phoneInput.value);
      if (phoneInput.value !== cleaned10) phoneInput.value = cleaned10;
      updateLiveBkashReferenceBadge();
    };
    phoneInput.addEventListener("input", handleNormalize);
    phoneInput.addEventListener("paste", (ev) => {
      const pasted = (ev.clipboardData || window.clipboardData)?.getData("text");
      if (pasted) {
        ev.preventDefault();
        phoneInput.value = sanitize10DigitInput(pasted);
        handleNormalize();
      }
    });
  }

  function initUploadPreviews() {
    const photoZone = $("#regPhotoDropzone"), photoInput = $("#regPhotoInput");
    photoZone?.addEventListener("click", () => photoInput?.click());
    photoInput?.addEventListener("change", (e) => {
      const f = e.target.files[0];
      if (!f) return;
      if (f.size > 5 * 1024 * 1024) { showAlert("ছবির সাইজ সর্বোচ্চ ৫ MB হতে পারবে।", "danger"); photoInput.value = ""; return; }
      state.photoPreviewUrl = URL.createObjectURL(f);
      $("#regPhotoPreview").src = state.photoPreviewUrl;
      $("#regPhotoPreview").classList.remove("d-none");
      $("#regPhotoPlaceholder")?.classList.add("d-none");
      photoZone.classList.remove("is-invalid-photo");
      $("#regPhotoError")?.classList.add("d-none");
      state.photoSelected = true;
    });

    const rcptZone = $("#regReceiptDropzone"), rcptInput = $("#regReceiptInput");
    rcptZone?.addEventListener("click", () => rcptInput?.click());
    rcptInput?.addEventListener("change", (e) => {
      const f = e.target.files[0];
      if (!f) return;
      if (f.size > 5 * 1024 * 1024) { showAlert("রিসিট সর্বোচ্চ ৫ MB হতে পারবে।", "danger"); rcptInput.value = ""; return; }
      state.receiptSelected = true;
      rcptZone.classList.remove("is-invalid-photo");
      $("#regReceiptError")?.classList.add("d-none");
      const preview = $("#regReceiptPreviewWrap");
      if (preview) {
        preview.classList.remove("d-none");
        preview.innerHTML = f.type.startsWith("image/")
          ? `<div class="d-flex align-items-center gap-2 p-2 bg-success-subtle rounded-3 border border-success"><img src="${URL.createObjectURL(f)}" style="width:46px;height:46px;object-fit:cover;border-radius:6px;"><div class="small fw-bold text-success text-truncate"><i class="bi bi-check-circle-fill me-1"></i>${escapeHtml(f.name)}</div></div>`
          : `<div class="p-2 bg-success-subtle rounded-3 border border-success small fw-bold text-success"><i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>${escapeHtml(f.name)}</div>`;
      }
    });
  }

  async function handleRegistrationSubmit(e) {
    e.preventDefault();
    if (!state.isOpen) { enforceRegistrationClosedUI(); showAlert("Registration Closed — নিবন্ধনের সময় শেষ হয়ে গেছে।", "danger"); return; }

    const form = e.target;
    const canonicalPhone = getCanonical11DigitPhone();
    if (!canonicalPhone) {
      showAlert("০ বাদ দিয়ে সঠিক ১০ ডিজিট বাংলাদেশি মোবাইল নাম্বার দিন (যেমন: 1712345678)।", "danger");
      safeScrollTo($("#regMobile"));
      $("#regMobile")?.focus();
      return;
    }
    if (!state.photoSelected || !$("#regPhotoInput")?.files?.length) {
      $("#regPhotoDropzone")?.classList.add("is-invalid-photo");
      $("#regPhotoError")?.classList.remove("d-none");
      showAlert("আপনার পাসপোর্ট ছবি আপলোড করা বাধ্যতামূলক।", "danger");
      safeScrollTo($("#regPhotoDropzone"));
      return;
    }
    if (!state.receiptSelected || !$("#regReceiptInput")?.files?.length) {
      $("#regReceiptDropzone")?.classList.add("is-invalid-photo");
      $("#regReceiptError")?.classList.remove("d-none");
      showAlert("পেমেন্ট রিসিট আপলোড করা বাধ্যতামূলক।", "danger");
      safeScrollTo($("#regReceiptDropzone"));
      return;
    }
    if (!form.checkValidity()) {
      form.classList.add("was-validated");
      showAlert("অনুগ্রহ করে সকল আবশ্যক তথ্য সঠিকভাবে পূরণ করুন।", "warning");
      return;
    }

    const trxVal = ($("#regTrxId")?.value || "").trim().toUpperCase();
    const submitBtn = $("#regSubmitBtn");
    submitBtn.disabled = true;
    submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>সংরক্ষণ হচ্ছে...`;

    try {
      if (state.liveBackend) {
        const fd = new FormData(form);
        fd.set("phone", canonicalPhone);
        const res = await fetch("api/register.php", { method: "POST", body: fd });
        const data = await res.json();
        if (data.closed) { enforceRegistrationClosedUI(); showAlert(data.message, "danger"); return; }
        if (!res.ok || !data.success) { showAlert(data.message || "নিবন্ধন ব্যর্থ হয়েছে।", "danger"); return; }

        animateCounter(data.total_registrations);
        launchConfetti();
        showAlert(data.message, "success");
        renderParticipantPortal(data.registration);
      } else {
        if (state.localUsedPhones.has(canonicalPhone)) {
          showAlert(`এই মোবাইল নাম্বার (+88${canonicalPhone}) দিয়ে ইতিমধ্যে নিবন্ধন করা হয়েছে! একটি মোবাইল নাম্বার দিয়ে দুইটি ফর্ম পূরণ করা যাবে না।`, "danger");
          return;
        }
        if (state.localUsedTrxIds.has(trxVal)) {
          showAlert(`এই TrxID (${trxVal}) ইতিমধ্যে ব্যবহৃত হয়েছে! প্রতিটি নিবন্ধনের জন্য ইউনিক TrxID দিতে হবে।`, "danger");
          return;
        }
        state.localUsedPhones.add(canonicalPhone);
        state.localUsedTrxIds.add(trxVal);

        const fees = calculateFees();
        const childrenNames = $$("input[name='children_names[]']").map((i) => i.value.trim()).filter(Boolean);
        const rec = {
          reg_id: "HIS60-2027-" + Math.floor(10000 + Math.random() * 90000),
          full_name: $("#regFullName").value.trim(),
          phone: canonicalPhone,
          email: $("#regEmail").value.trim(),
          category_label: fees.categoryLabel,
          department: "ইতিহাস বিভাগ, চট্টগ্রাম বিশ্ববিদ্যালয়",
          session_year: $("#regSession").value,
          batch: $("#regBatch").value || (fees.categoryLabel),
          roll_number: $("#regRoll").value.trim(),
          hall: $("#regHall").value || "প্রযোজ্য নয়",
          blood_group: $("#regBlood").value,
          tshirt_size: $("#regTshirt").value,
          occupation: $("#regOccupation").value.trim(),
          has_spouse: fees.hasSpouse,
          spouse_name: fees.hasSpouse ? $("#regSpouseName").value.trim() : "",
          children_count: fees.childrenCount,
          children_names: childrenNames,
          base_fee: fees.baseFee,
          spouse_fee: fees.spouseFee,
          children_fee: fees.childrenFee,
          total_amount: fees.total,
          payment_method: state.selectedMethod,
          sender_number: $("#regSenderNumber").value.trim(),
          trx_id: trxVal,
          photo_path: state.photoPreviewUrl,
          status: "pending",
          created_at: new Date().toLocaleString("en-GB", { day: "2-digit", month: "short", year: "numeric", hour: "2-digit", minute: "2-digit", second: "2-digit", hour12: true })
        };
        state.totalRegistrations += 1;
        animateCounter(state.totalRegistrations);
        launchConfetti();
        showAlert("আপনার নিবন্ধন তথ্য গৃহীত হয়েছে! পেমেন্ট যাচাই হওয়ার পর এই নাম্বার ও TrxID দিয়ে লগইন করে অফিশিয়াল অ্যাডমিট কার্ড ডাউনলোড করতে পারবেন।", "success");
        renderParticipantPortal(rec);
      }

      form.reset();
      form.classList.remove("was-validated");
      state.photoSelected = false;
      state.receiptSelected = false;
      $("#regPhotoPreview")?.classList.add("d-none");
      $("#regPhotoPlaceholder")?.classList.remove("d-none");
      $("#regReceiptPreviewWrap")?.classList.add("d-none");
      renderFamilyInputs();
      syncFacultyFieldRequirements();
      calculateFees();
      renderManualPaymentDetails("bKash");
      updateLiveBkashReferenceBadge();
      safeScrollTo($("#alumniDashboardSection"));
    } catch {
      showAlert("সার্ভারে যোগাযোগে সমস্যা হয়েছে। আবার চেষ্টা করুন।", "danger");
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>নিবন্ধন ও পেমেন্ট তথ্য জমা দিন`;
    }
  }

  // ---------- Participant Portal: LOCKS Official Admit Card until Admin Approved! ----------
  function renderQrCode(containerId, text, size = 84) {
    const el = document.getElementById(containerId);
    if (!el) return;
    el.innerHTML = "";
    if (typeof window.QRCode !== "undefined") {
      new window.QRCode(el, { text, width: size, height: size, colorDark: "#001848", colorLight: "#ffffff", correctLevel: window.QRCode.CorrectLevel.M });
    }
  }

  function renderParticipantPortal(r) {
    if (!r) return;
    state.activeRecord = r;
    $("#alumniDashboardSection")?.classList.remove("d-none");

    const isApproved = r.status === "approved";
    const isRejected = r.status === "rejected";

    const statusBadgeHtml = isApproved
      ? `<span class="badge bg-success rounded-pill px-3 py-1"><i class="bi bi-patch-check-fill me-1"></i>APPROVED &amp; VERIFIED</span>`
      : isRejected
        ? `<span class="badge bg-danger rounded-pill px-3 py-1"><i class="bi bi-x-circle-fill me-1"></i>REJECTED</span>`
        : `<span class="badge bg-warning text-dark rounded-pill px-3 py-1"><i class="bi bi-hourglass-split me-1"></i>PENDING PAYMENT VERIFICATION</span>`;

    const a4StampStyle = isApproved ? "background:#15803d;color:#fff;" : (isRejected ? "background:#dc2626;color:#fff;" : "background:#d97706;color:#fff;");
    const a4StampText  = isApproved ? "PAID & VERIFIED" : (isRejected ? "REJECTED" : "PENDING VERIFICATION");

    $("#dashUserAvatar").src = r.photo_path || "assets/images/history-jubilee-logo.png";
    $("#dashUserName").textContent = r.full_name;
    $("#dashUserSub").textContent = `${r.session_year ? "সেশন: " + r.session_year + " • " : ""}${r.batch} • ${r.reg_id}`;
    $("#dashStatusBadgeWrap").innerHTML = statusBadgeHtml;
    $("#dashTrxBadge").textContent = `${r.payment_method} • TrxID: ${r.trx_id}`;

    // Security Gate: Lock Official Admit Card download/print until Admin approves payment!
    $("#admitLockedNotice")?.classList.toggle("d-none", isApproved);
    $("#admitUnlockedWrap")?.classList.toggle("d-none", !isApproved);

    if (!isApproved && $("#admitLockedText")) {
      $("#admitLockedText").innerHTML = isRejected
        ? `দুঃখিত, আপনার পেমেন্ট যাচাইয়ে গৃহীত হয়নি। ${r.admin_note ? "কারণ: <strong>" + escapeHtml(r.admin_note) + "</strong>।" : ""} অনুগ্রহ করে কমিটির সাথে যোগাযোগ করুন।`
        : `আপনার নিবন্ধন (<strong>${escapeHtml(r.reg_id)}</strong>) ও পেমেন্ট তথ্য (<strong>${escapeHtml(r.payment_method)} • TrxID: ${escapeHtml(r.trx_id)}</strong>) নিরাপদে জমা হয়েছে। অ্যাডমিন পেমেন্ট যাচাই করে <strong>Approve</strong> করার সাথে সাথে আপনার অফিশিয়াল A4 অ্যাডমিট কার্ড এখানে আনলক হয়ে যাবে। নিচের <strong>মানি রিসিপ্ট / জমার প্রমাণ</strong> ট্যাব থেকে আপনার জমার রিসিট সংরক্ষণ করতে পারেন।`;
    }

    const totalPersons = 1 + (r.has_spouse ? 1 : 0) + Number(r.children_count || 0);
    const familyParts = [];
    if (r.has_spouse) familyParts.push(`স্পাউস: ${r.spouse_name || "১ জন"}`);
    if (r.children_count > 0) familyParts.push(`সন্তান (${toBnDigits(r.children_count)} জন): ${(r.children_names || []).join(", ")}`);
    const familySummary = familyParts.length ? familyParts.join(" | ") : "শুধু অংশগ্রহণকারী";
    const academicLine = `${r.session_year ? "সেশন: <strong>" + escapeHtml(r.session_year) + "</strong> | " : ""}${escapeHtml(r.batch || r.category_label)}` + (r.roll_number ? ` | রোল: <strong>${escapeHtml(r.roll_number)}</strong>` : "");

    const qrPayload = JSON.stringify({ id: r.reg_id, phone: r.phone, trx: r.trx_id, status: r.status });

    if (isApproved) {
      $("#a4AdmitSheet").innerHTML = `
        <div class="a4-outer-frame">
          <div class="a4-inner-frame">
            <img src="assets/images/history-jubilee-logo.png" alt="" class="a4-watermark">
            <div class="a4-layer">
              <div class="a4-header">
                <img src="assets/images/history-jubilee-logo.png" alt="Logo" class="a4-header-logo">
                <div class="a4-header-center">
                  <div class="a4-dept-bn">ইতিহাস বিভাগ, চট্টগ্রাম বিশ্ববিদ্যালয়</div>
                  <div class="a4-univ-bn">৬০তম হীরক জয়ন্তী ও পুনর্মিলনী (১৯৬৬ — ২০২৬)</div>
                  <div class="a4-univ-en font-en">DEPARTMENT OF HISTORY • UNIVERSITY OF CHITTAGONG</div>
                  <div class="a4-event-ribbon">হীরক জয়ন্তী ও পুনর্মিলনী — ২৯ জানুয়ারি ২০২৭</div>
                </div>
                <img src="assets/images/history-jubilee-logo.png" alt="Logo" class="a4-header-logo">
              </div>
              <div class="a4-doc-banner">
                <div><div class="a4-doc-title">অফিশিয়াল অ্যাডমিট কার্ড (OFFICIAL ADMIT CARD)</div><div style="font-size:11.2px; color:#475569;">অনুষ্ঠান: ২৯ জানুয়ারি ২০২৭ • কেন্দ্রীয় খেলার মাঠ, চট্টগ্রাম বিশ্ববিদ্যালয়</div></div>
                <div class="a4-status-stamp" style="${a4StampStyle}">${a4StampText}</div>
              </div>
              <div class="a4-profile-grid">
                <table class="a4-info-table">
                  <tr><td class="lbl">রেজিস্ট্রেশন আইডি</td><td class="val font-en" style="font-size:14px; color:#8b1822; font-weight:800;">${escapeHtml(r.reg_id)}</td></tr>
                  <tr><td class="lbl">অংশগ্রহণকারীর নাম</td><td class="val">${escapeHtml(r.full_name)}</td></tr>
                  <tr><td class="lbl">সেশন, ব্যাচ ও রোল</td><td class="val">${academicLine}</td></tr>
                  <tr><td class="lbl">ক্যাটাগরি ও হল</td><td class="val">${escapeHtml(r.category_label)} | ${escapeHtml(r.hall || "প্রযোজ্য নয়")}</td></tr>
                  <tr><td class="lbl">পেশা / কর্মস্থল</td><td class="val">${escapeHtml(r.occupation || "সদস্য")}</td></tr>
                  <tr><td class="lbl">রেজিস্ট্রেশন ফোন</td><td class="val font-en">+88${escapeHtml(r.phone)}${r.email ? " | " + escapeHtml(r.email) : ""}</td></tr>
                  <tr><td class="lbl">রক্ত ও টি-শার্ট</td><td class="val"><span class="badge bg-danger me-2">${escapeHtml(r.blood_group)}</span> টি-শার্ট: <strong>${escapeHtml(r.tshirt_size)}</strong></td></tr>
                  <tr><td class="lbl">পরিবার (স্পাউস/সন্তান)</td><td class="val">${escapeHtml(familySummary)}</td></tr>
                </table>
                <div class="a4-media-col">
                  <div class="a4-photo-frame"><img src="${escapeHtml(r.photo_path)}" alt="Photo"><span class="a4-verified-seal">VERIFIED</span></div>
                  <div class="a4-qr-box"><div id="admitQrCodeMount"></div><div style="font-size:9px; font-weight:700; color:#001848; margin-top:3px;">SCAN TO VERIFY</div></div>
                </div>
              </div>
              <div class="a4-box-section">
                <div class="a4-box-title"><span>পেমেন্ট বিবরণ (${escapeHtml(r.payment_method)})</span><span class="font-en">${a4StampText}</span></div>
                <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:8px; font-size:11.6px;">
                  <div><span class="text-muted d-block" style="font-size:10px;">পেমেন্ট মেথড</span><strong>${escapeHtml(r.payment_method)}</strong></div>
                  <div><span class="text-muted d-block" style="font-size:10px;">Sender / Account</span><strong class="font-en">${escapeHtml(r.sender_number)}</strong></div>
                  <div><span class="text-muted d-block" style="font-size:10px;">TrxID / Ref</span><strong class="font-en text-primary">${escapeHtml(r.trx_id)}</strong></div>
                  <div><span class="text-muted d-block" style="font-size:10px;">মোট পরিশোধিত</span><strong class="font-en">${formatBDT(r.total_amount)}</strong></div>
                </div>
              </div>
              <div class="a4-box-section">
                <div class="a4-box-title"><span>অনুষ্ঠানক্রম — ২৯ জানুয়ারি ২০২৭</span><span>সময়: ${escapeHtml(r.created_at)}</span></div>
                <div class="a4-schedule-mini">
                  <div class="a4-sch-cell"><strong>০১. শুভ উদ্বোধন</strong><br>সকাল ৯:০০টা</div>
                  <div class="a4-sch-cell"><strong>০২. আনন্দ র‍্যালি</strong><br>শহীদ মিনার – জারুলতলা – আর্টস ফ্যাকাল্টি</div>
                  <div class="a4-sch-cell"><strong>০৩. কেক কাটা</strong><br>সকাল ১০:০০টা</div>
                  <div class="a4-sch-cell"><strong>০৪. আলোচনা সভা</strong><br>সকাল ১১:০০টা – ১২:৩০টা</div>
                  <div class="a4-sch-cell"><strong>০৫. স্মৃতিচারণ</strong><br>দুপুর ১২:৩০টা – ২:০০টা</div>
                  <div class="a4-sch-cell"><strong>০৬. সাংস্কৃতিক অনুষ্ঠান</strong><br>বিকাল ৪:০০টা</div>
                </div>
              </div>
            </div>
            <div class="a4-layer">
              <div class="a4-signatures">
                <div class="a4-sig-block"><div class="a4-sig-script">Secretary, History 60</div><div class="a4-sig-line">সদস্য সচিব, হীরক জয়ন্তী ও পুনর্মিলনী কমিটি<br><span class="fw-normal text-muted">ইতিহাস বিভাগ, চট্টগ্রাম বিশ্ববিদ্যালয়</span></div></div>
                <div class="a4-sig-block"><div class="a4-sig-script">Convener, History 60</div><div class="a4-sig-line">আহ্বায়ক, হীরক জয়ন্তী ও পুনর্মিলনী কমিটি<br><span class="fw-normal text-muted">ইতিহাস বিভাগ, চট্টগ্রাম বিশ্ববিদ্যালয়</span></div></div>
              </div>
              <div class="a4-tear-divider"><span>✂ বুথে প্রদর্শনের কুপন অংশ (EVENT TOKENS) ✂</span></div>
              <div class="a4-coupons">
                <div class="a4-coupon"><div class="a4-coupon-head">সুভ্যেনিয়র ব্যাগ কুপন</div><div class="a4-coupon-meta font-en">${escapeHtml(r.reg_id)} | Size: ${escapeHtml(r.tshirt_size)}</div></div>
                <div class="a4-coupon"><div class="a4-coupon-head">নাস্তা ও লাঞ্চ কুপন</div><div class="a4-coupon-meta font-en">${escapeHtml(r.reg_id)} | মোট: ${toBnDigits(totalPersons)} জন</div></div>
                <div class="a4-coupon"><div class="a4-coupon-head">সাংস্কৃতিক সন্ধ্যা পাস</div><div class="a4-coupon-meta font-en">${escapeHtml(r.reg_id)} | বিকাল ৪:০০টা</div></div>
              </div>
              <div class="a4-footer-credit"><span>Department of History, University of Chittagong (1966–2026)</span><span>Developed by Rasel Kanti Rony</span></div>
            </div>
          </div>
        </div>`;
      renderQrCode("admitQrCodeMount", qrPayload, 84);
    } else {
      $("#a4AdmitSheet").innerHTML = "";
    }

    $("#a4ReceiptSheet").innerHTML = `
      <div class="a4-outer-frame">
        <div class="a4-inner-frame">
          <img src="assets/images/history-jubilee-logo.png" alt="" class="a4-watermark">
          <div class="a4-layer">
            <div class="a4-header">
              <img src="assets/images/history-jubilee-logo.png" alt="Logo" class="a4-header-logo">
              <div class="a4-header-center"><div class="a4-dept-bn">ইতিহাস বিভাগ, চট্টগ্রাম বিশ্ববিদ্যালয়</div><div class="a4-univ-en font-en">60TH DIAMOND JUBILEE &amp; REUNION (1966-2026)</div><div class="a4-event-ribbon">নিবন্ধন ও পেমেন্ট রিসিপ্ট</div></div>
              <img src="assets/images/history-jubilee-logo.png" alt="Logo" class="a4-header-logo">
            </div>
            <div class="a4-doc-banner"><div class="a4-doc-title font-en">INVOICE: INV-${escapeHtml(r.trx_id)}</div><div class="a4-status-stamp" style="${a4StampStyle}">${a4StampText}</div></div>
            <div class="row g-3 mb-4 mt-1" style="font-size:13px;">
              <div class="col-7"><div class="p-3 border rounded-3 bg-light"><div class="fw-bold text-primary mb-1">প্রদানকারীর তথ্য:</div><div class="fw-bold fs-6">${escapeHtml(r.full_name)}</div><div>আইডি: <strong class="font-en">${escapeHtml(r.reg_id)}</strong>${r.session_year ? ' | সেশন: <strong class="font-en">' + escapeHtml(r.session_year) + '</strong>' : ''}</div><div>রেজিস্ট্রেশন ফোন: <strong class="font-en">+88${escapeHtml(r.phone)}</strong></div></div></div>
              <div class="col-5"><div class="p-3 border rounded-3 bg-light h-100"><div class="fw-bold text-primary mb-1">পেমেন্ট বিবরণ:</div><div>মেথড: <strong>${escapeHtml(r.payment_method)}</strong></div><div>Sender: <strong class="font-en">${escapeHtml(r.sender_number)}</strong></div><div>TrxID: <strong class="font-en text-danger">${escapeHtml(r.trx_id)}</strong></div></div></div>
            </div>
            <table class="a4-info-table mb-4" style="font-size:13.4px;">
              <tr><td style="background:#001848;color:#fff;font-weight:700;">ক্রমিক</td><td style="background:#001848;color:#fff;font-weight:700;">বিবরণ</td><td style="background:#001848;color:#fff;font-weight:700;text-align:center;">সংখ্যা</td><td style="background:#001848;color:#fff;font-weight:700;text-align:right;">পরিমাণ</td></tr>
              <tr><td>০১</td><td>মূল নিবন্ধন ফি — ${escapeHtml(r.category_label)}</td><td style="text-align:center;">১</td><td class="font-en" style="text-align:right;font-weight:700;">${formatBDT(r.base_fee)}</td></tr>
              <tr><td>০২</td><td>স্পাউস ফি (${r.has_spouse ? escapeHtml(r.spouse_name) : "প্রযোজ্য নয়"})</td><td style="text-align:center;">${r.has_spouse ? "১" : "০"}</td><td class="font-en" style="text-align:right;font-weight:700;">${formatBDT(r.spouse_fee)}</td></tr>
              <tr><td>০৩</td><td>সন্তান ফি (${r.children_count > 0 ? escapeHtml((r.children_names || []).join(", ")) : "প্রযোজ্য নয়"})</td><td style="text-align:center;">${toBnDigits(r.children_count)}</td><td class="font-en" style="text-align:right;font-weight:700;">${formatBDT(r.children_fee)}</td></tr>
              <tr><td colspan="3" style="text-align:right;font-weight:800;background:#fef9c3;">সর্বমোট (Total)</td><td class="font-en" style="text-align:right;font-weight:800;font-size:16px;color:#15803d;background:#fef9c3;">${formatBDT(r.total_amount)}</td></tr>
            </table>
            <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light">
              <div style="font-size:12px;"><div class="fw-bold text-primary mb-1">জমার সময়: <span class="font-en">${escapeHtml(r.created_at)}</span></div><div>${isApproved ? "পেমেন্ট ভেরিফায়েড — আপনার অফিশিয়াল অ্যাডমিট কার্ড প্রস্তুত।" : "অ্যাডমিন পেমেন্ট যাচাই শেষে আপনার অফিশিয়াল অ্যাডমিট কার্ড আনলক হবে।"}</div></div>
              <div id="receiptQrCodeMount" class="p-1 bg-white border rounded"></div>
            </div>
          </div>
          <div class="a4-layer"><div class="a4-footer-credit"><span>Department of History, University of Chittagong</span><span>Developed by Rasel Kanti Rony</span></div></div>
        </div>
      </div>`;
    renderQrCode("receiptQrCodeMount", qrPayload, 76);
  }

  async function exportA4Pdf(sheetSelector, filename) {
    const sourceEl = $(sheetSelector);
    if (!sourceEl || !sourceEl.innerHTML.trim()) return;
    showAlert("A4 PDF তৈরি হচ্ছে...", "info");
    const wrapper = document.createElement("div");
    wrapper.style.cssText = "position:fixed;left:-9999px;top:0;width:794px;background:#fff;";
    const clone = sourceEl.cloneNode(true);
    clone.style.cssText = "width:794px;min-height:1123px;box-shadow:none;";
    const srcC = $$("canvas", sourceEl), dstC = $$("canvas", clone);
    srcC.forEach((sc, i) => { if (dstC[i]) { dstC[i].width = sc.width; dstC[i].height = sc.height; dstC[i].getContext("2d").drawImage(sc, 0, 0); } });
    wrapper.appendChild(clone);
    document.body.appendChild(wrapper);
    try {
      const canvas = await window.html2canvas(clone, { scale: 2, useCORS: true, backgroundColor: "#ffffff", width: 794, windowWidth: 794 });
      const { jsPDF } = window.jspdf;
      const pdf = new jsPDF({ orientation: "portrait", unit: "mm", format: "a4" });
      pdf.addImage(canvas.toDataURL("image/png", 1.0), "PNG", 0, 0, 210, Math.min(297, (canvas.height * 210) / canvas.width), undefined, "FAST");
      pdf.save(filename);
      showAlert("A4 PDF ডাউনলোড হয়েছে!", "success");
    } catch { printA4Sheet(sheetSelector); } finally { wrapper.remove(); }
  }

  function printA4Sheet(sheetSelector) {
    const sourceEl = $(sheetSelector);
    const mount = $("#printPortalMount");
    if (!sourceEl || !mount || !sourceEl.innerHTML.trim()) return;
    mount.innerHTML = "";
    const clone = sourceEl.cloneNode(true);
    const srcC = $$("canvas", sourceEl), dstC = $$("canvas", clone);
    srcC.forEach((sc, i) => { if (dstC[i]) { dstC[i].width = sc.width; dstC[i].height = sc.height; dstC[i].getContext("2d").drawImage(sc, 0, 0); } });
    mount.appendChild(clone);
    document.body.classList.add("print-admit-mode");
    setTimeout(() => { window.print(); setTimeout(() => { document.body.classList.remove("print-admit-mode"); mount.innerHTML = ""; }, 400); }, 150);
  }

  function initLookupModal() {
    $("#statusLookupForm")?.addEventListener("submit", async (e) => {
      e.preventDefault();
      if (!state.liveBackend) {
        showAlert("লাইভ PHP ও MySQL সার্ভারে আপলোড করার পর এখান থেকে নিবন্ধিত সদস্য লগইন করে অ্যাডমিট কার্ড ডাউনলোড করতে পারবেন।", "info");
        return;
      }
      try {
        const res = await fetch("api/lookup.php", { method: "POST", body: new FormData(e.target) });
        const data = await res.json();
        if (!res.ok || !data.success) { showAlert(data.message || "কোনো তথ্য পাওয়া যায়নি।", "danger"); return; }
        bootstrap.Modal.getInstance($("#statusLookupModal"))?.hide();
        renderParticipantPortal(data.registration);
        showAlert("আপনার নিবন্ধন তথ্য পাওয়া গেছে!", "success");
        safeScrollTo($("#alumniDashboardSection"));
      } catch { showAlert("সার্ভারে সংযোগ করা যায়নি।", "danger"); }
    });
  }

  document.addEventListener("click", (e) => {
    const planBtn = e.target.closest("[data-select-plan]");
    if (planBtn) { e.preventDefault(); selectPlanAndScroll(planBtn.dataset.selectPlan); return; }

    const payCard = e.target.closest(".manual-pay-card");
    if (payCard && payCard.dataset.method) { renderManualPaymentDetails(payCard.dataset.method); return; }

    const copyBtn = e.target.closest("[data-copy-text]");
    if (copyBtn) {
      const txt = copyBtn.dataset.copyText;
      navigator.clipboard.writeText(txt).then(() => showAlert(`নম্বর (${txt}) কপি হয়েছে!`, "success"))
        .catch(() => prompt("নম্বরটি কপি করুন:", txt));
      return;
    }

    const filterBtn = e.target.closest("[data-carousel-filter]");
    if (filterBtn) {
      state.carouselFilter = filterBtn.dataset.carouselFilter;
      $$("[data-carousel-filter]").forEach((b) => b.classList.toggle("active", b === filterBtn));
      buildHeritageCarousel();
      return;
    }

    const modeBtn = e.target.closest("[data-carousel-mode]");
    if (modeBtn) {
      state.carouselMode = modeBtn.dataset.carouselMode;
      $$("[data-carousel-mode]").forEach((b) => b.classList.toggle("active", b === modeBtn));
      buildHeritageCarousel();
      return;
    }

    const thumbBtn = e.target.closest("[data-thumb-index]");
    if (thumbBtn && state.swiperInstance) {
      const idx = Number(thumbBtn.dataset.thumbIndex);
      if (state.swiperInstance.params.loop) state.swiperInstance.slideToLoop(idx);
      else state.swiperInstance.slideTo(idx);
      return;
    }

    const galleryCard = e.target.closest("[data-gallery-src]");
    if (galleryCard) {
      $("#lightboxImg").src = galleryCard.dataset.gallerySrc;
      $("#lightboxTitle").textContent = galleryCard.dataset.galleryTitle || "";
      $("#lightboxDesc").textContent = galleryCard.dataset.galleryDesc || "";
      bootstrap.Modal.getOrCreateInstance($("#galleryLightboxModal")).show();
    }
  });

  document.addEventListener("DOMContentLoaded", () => {
    const safeRun = (name, fn) => { try { fn(); } catch (err) { console.error(`[CUHIS:${name}]`, err); } };

    safeRun("AOS", () => { if (window.AOS) window.AOS.init({ duration: 700, once: true, offset: 45 }); });
    safeRun("Dropdowns", populateAcademicDropdowns);
    safeRun("Carousel", buildHeritageCarousel);
    safeRun("Canvas", initDiamondCanvas);
    safeRun("Countdown", initCountdown);
    safeRun("FacultyFields", syncFacultyFieldRequirements);
    safeRun("Fees", calculateFees);
    safeRun("Family", renderFamilyInputs);
    safeRun("PaymentBox", () => renderManualPaymentDetails("bKash"));
    safeRun("Phone", initPhoneNormalizer);
    safeRun("Uploads", initUploadPreviews);
    safeRun("Lookup", initLookupModal);
    safeRun("LiveSync", () => { syncWithLiveBackend(); setInterval(syncWithLiveBackend, 30000); });

    window.addEventListener("scroll", () => $("#mainNavbar")?.classList.toggle("scrolled", window.scrollY > 30));
    $("#regCategory")?.addEventListener("change", () => { syncFacultyFieldRequirements(); calculateFees(); });
    $("#regSpouseSelect")?.addEventListener("change", () => { renderFamilyInputs(); calculateFees(); });
    $("#regChildrenCount")?.addEventListener("change", () => { renderFamilyInputs(); calculateFees(); });
    $("#manualRegForm")?.addEventListener("submit", handleRegistrationSubmit);

    $("#btnDownloadAdmitPdf")?.addEventListener("click", () => exportA4Pdf("#a4AdmitSheet", `History60-AdmitCard-A4-${state.activeRecord?.reg_id || "CU"}.pdf`));
    $("#btnPrintAdmitA4")?.addEventListener("click", () => printA4Sheet("#a4AdmitSheet"));
    $("#btnDownloadReceiptPdf")?.addEventListener("click", () => exportA4Pdf("#a4ReceiptSheet", `History60-Receipt-A4-${state.activeRecord?.reg_id || "CU"}.pdf`));
    $("#btnPrintReceiptA4")?.addEventListener("click", () => printA4Sheet("#a4ReceiptSheet"));
  });
})();
