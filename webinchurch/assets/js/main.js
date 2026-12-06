/* inChurch landing — interaksi */
(function () {
  "use strict";

  var CONTACT = {
    email: "cc@integrated.church"
  };

  // Endpoint pendaftaran di server Laravel (lihat paket pendaftaran_gereja_20261202).
  // Selama endpoint belum dipasang, form otomatis memakai cadangan: draf email ke tim.
  var REGISTER_URL = "../trial-register";

  var PLANS = {
    Basic: { price: "Rp99rb", jemaat: "sampai 200 jemaat aktif" },
    Plus:  { price: "Rp199rb", jemaat: "sampai 500 jemaat aktif" },
    Pro:   { price: "Rp399rb", jemaat: "sampai 1.500 jemaat aktif" },
    Max:   { price: "Rp499rb", jemaat: "sampai 5.000 jemaat aktif" }
  };

  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- Header: shadow saat scroll ---------- */
  var header = $(".site-header");
  function onScroll() { if (header) header.classList.toggle("scrolled", window.scrollY > 8); }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* ---------- Menu mobile ---------- */
  var menuBtn = $(".menu-btn");
  function setMenu(open) {
    document.body.classList.toggle("menu-open", open);
    if (menuBtn) {
      menuBtn.setAttribute("aria-expanded", open ? "true" : "false");
      menuBtn.setAttribute("aria-label", open ? "Tutup menu" : "Buka menu");
    }
  }
  if (menuBtn) {
    menuBtn.addEventListener("click", function () { setMenu(!document.body.classList.contains("menu-open")); });
    $$(".mobile-panel a, .scrim").forEach(function (el) { el.addEventListener("click", function () { setMenu(false); }); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") setMenu(false); });
    window.addEventListener("resize", function () { if (window.innerWidth > 880) setMenu(false); });
  }

  /* ---------- Penanda menu aktif saat scroll (landing) ---------- */
  var navLinks = $$('.nav-links a[href^="#"]');
  if (navLinks.length && "IntersectionObserver" in window) {
    var map = {};
    navLinks.forEach(function (a) { map[a.getAttribute("href").slice(1)] = a; });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting && map[en.target.id]) {
          navLinks.forEach(function (a) { a.classList.remove("active"); });
          map[en.target.id].classList.add("active");
        }
      });
    }, { rootMargin: "-45% 0px -50% 0px" });
    Object.keys(map).forEach(function (id) { var s = document.getElementById(id); if (s) io.observe(s); });
  }

  /* ---------- Animasi muncul ---------- */
  if ("IntersectionObserver" in window) {
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add("in"); ro.unobserve(en.target); } });
    }, { threshold: 0.12 });
    $$(".reveal").forEach(function (el) { ro.observe(el); });
  } else {
    $$(".reveal").forEach(function (el) { el.classList.add("in"); });
  }

  /* ---------- Daftar isi halaman legal ---------- */
  var tocLinks = $$(".toc a");
  if (tocLinks.length && "IntersectionObserver" in window) {
    var to = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        tocLinks.forEach(function (a) { a.classList.toggle("active", a.getAttribute("href") === "#" + en.target.id); });
      });
    }, { rootMargin: "-20% 0px -70% 0px" });
    tocLinks.forEach(function (a) { var s = document.getElementById(a.getAttribute("href").slice(1)); if (s) to.observe(s); });
  }

  /* ---------- Toast ---------- */
  var toastEl;
  function toast(msg) {
    if (!toastEl) { toastEl = document.createElement("div"); toastEl.className = "toast"; toastEl.setAttribute("role", "status"); document.body.appendChild(toastEl); }
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toast._t);
    toast._t = setTimeout(function () { toastEl.classList.remove("show"); }, 2600);
  }

  /* ---------- Tahun di footer ---------- */
  $$("[data-year]").forEach(function (el) { el.textContent = new Date().getFullYear(); });

  /* ---------- Validasi form ---------- */
  var RULES = {
    required: function (v) { return v.trim().length > 0; },
    email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()); },
    phone: function (v) { var d = v.replace(/[^\d]/g, ""); return d.length >= 9 && d.length <= 15; },
    min10: function (v) { return v.trim().length >= 10; }
  };
  function validateField(field) {
    var input = $(".control, input[type=checkbox]", field);
    if (!input) return true;
    var rules = (input.getAttribute("data-rules") || "").split(" ").filter(Boolean);
    var val = input.type === "checkbox" ? (input.checked ? "x" : "") : input.value;
    var ok = rules.every(function (r) { return RULES[r] ? RULES[r](val) : true; });
    field.classList.toggle("invalid", !ok);
    input.setAttribute("aria-invalid", ok ? "false" : "true");
    return ok;
  }
  function bindLiveValidation(form) {
    $$(".field", form).forEach(function (field) {
      var input = $(".control, input[type=checkbox]", field);
      if (!input) return;
      input.addEventListener("blur", function () { if (input.value || field.classList.contains("invalid")) validateField(field); });
      input.addEventListener("input", function () { if (field.classList.contains("invalid")) validateField(field); });
      input.addEventListener("change", function () { if (field.classList.contains("invalid")) validateField(field); });
    });
  }
  function validateForm(form) {
    var fields = $$(".field", form);
    var firstBad = null;
    fields.forEach(function (f) { if (!validateField(f) && !firstBad) firstBad = f; });
    if (firstBad) {
      var inp = $(".control, input", firstBad);
      if (inp) inp.focus({ preventScroll: true });
      firstBad.scrollIntoView({ behavior: "smooth", block: "center" });
      return false;
    }
    return true;
  }
  function val(form, name) { var el = form.elements[name]; return el ? String(el.value || "").trim() : ""; }
  function setLoading(btn, on, label) {
    if (!btn) return;
    if (on) { btn.dataset.label = btn.innerHTML; btn.classList.add("is-loading"); btn.innerHTML = '<span class="spin"></span>' + (label || "Memproses…"); }
    else { btn.classList.remove("is-loading"); if (btn.dataset.label) btn.innerHTML = btn.dataset.label; }
  }
  function mailLink(subject, body) { return "mailto:" + CONTACT.email + "?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(body); }

  /* ---------- Form Daftar ---------- */
  var signup = $("#signup-form");
  if (signup) {
    bindLiveValidation(signup);
    var params = new URLSearchParams(window.location.search);
    var p = params.get("paket");
    if (p && PLANS[p]) { var r = $('input[name="paket"][value="' + p + '"]', signup); if (r) r.checked = true; }
    var summary = $("#plan-summary");
    function updateSummary() {
      var cur = $('input[name="paket"]:checked', signup);
      var plan = cur ? cur.value : "Plus";
      if (summary) summary.textContent = "Bebas pakai 60 hari dengan semua fitur, lanjut subscribe paket " + plan + " " + PLANS[plan].price + "/bulan (" + PLANS[plan].jemaat + ").";
      var u = new URL(window.location.href); u.searchParams.set("paket", plan); window.history.replaceState(null, "", u);
    }
    $$('input[name="paket"]', signup).forEach(function (r) { r.addEventListener("change", updateSummary); });
    updateSummary();

    var errBox = $("#signup-error");
    function showSignupError(msg) { if (errBox) { errBox.textContent = msg; errBox.hidden = !msg; } }

    function showSent(plan, email, fallbackUrl, activationUrl) {
      var wrap = signup.closest("[data-sent-wrap]");
      if (wrap) wrap.classList.add("is-sent");
      $("#sent-plan") && ($("#sent-plan").textContent = plan + " · " + PLANS[plan].price + "/bulan setelah masa bebas pakai");
      $("#sent-email") && ($("#sent-email").textContent = email);
      var mailBtn = $("#sent-mail");
      if (fallbackUrl) {
        $("#sent-title").textContent = "Satu langkah lagi";
        $("#sent-text").innerHTML = "Aplikasi email Anda terbuka dengan data pendaftaran. Tekan <b>kirim</b> di email agar tim kami menerimanya. Konfirmasi akan dikirim ke <b>" + email.replace(/[<>&]/g, "") + "</b>.";
        if (mailBtn) { mailBtn.href = fallbackUrl; mailBtn.hidden = false; mailBtn.style.display = ""; }
        window.location.href = fallbackUrl;
      } else if (activationUrl && /^https:\/\/([a-z0-9-]+\.)*integrated\.church\/[^"'<>\s]*\/aktivasi\/[a-f0-9]{64}$/i.test(activationUrl)) {
        // Sementara selama SMTP belum siap: link aktivasi langsung ditampilkan
        $("#sent-title").textContent = "Satu langkah lagi: buat kata sandi";
        $("#sent-text").innerHTML = "Pendaftaran diterima. Tekan tombol di bawah untuk membuat kata sandi, lalu masuk memakai <b>" + email.replace(/[<>&]/g, "") + "</b>. Link berlaku 24 jam dan hanya bisa dipakai sekali.";
        if (mailBtn) { mailBtn.href = activationUrl; mailBtn.textContent = "Buat kata sandi sekarang"; mailBtn.hidden = false; mailBtn.style.display = ""; }
      } else {
        if (mailBtn) { mailBtn.hidden = true; mailBtn.style.display = "none"; }
        $("#sent-title").textContent = "Cek email Anda";
        $("#sent-text").innerHTML = "Kami mengirim link aktivasi ke <b>" + email.replace(/[<>&]/g, "") + "</b>. Klik link itu untuk membuat kata sandi, lalu masuk memakai email ini. Link berlaku 24 jam. Tidak ada di kotak masuk? Periksa folder Spam atau Promosi.";
      }
      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    signup.addEventListener("submit", function (e) {
      e.preventDefault();
      showSignupError("");
      if (!validateForm(signup)) { toast("Mohon lengkapi data yang ditandai merah."); return; }
      if (val(signup, "website")) return; // jebakan bot
      var plan = ($('input[name="paket"]:checked', signup) || {}).value || "Plus";
      var data = {
        nama: val(signup, "nama"), gereja: val(signup, "gereja"), alamat: val(signup, "alamat"),
        email: val(signup, "email"), wa: val(signup, "wa"), jemaat: val(signup, "jemaat"),
        paket: plan, setuju: 1, website: val(signup, "website")
      };
      var msg = "Pendaftaran masa bebas pakai 60 hari inChurch\n\n" +
        "Nama: " + data.nama + "\nGereja: " + data.gereja + "\nAlamat gereja: " + data.alamat +
        "\nEmail: " + data.email + "\nNo. WhatsApp: " + data.wa +
        "\nPaket setelah masa bebas pakai: " + plan + " (" + PLANS[plan].price + "/bulan)" +
        (data.jemaat ? "\nPerkiraan jemaat aktif: " + data.jemaat : "");
      var fallback = mailLink("Pendaftaran inChurch — " + data.gereja, msg);
      var btn = $('button[type="submit"]', signup);
      setLoading(btn, true, "Mengirim pendaftaran…");

      var done = function (ok, status, body) {
        setLoading(btn, false);
        if (ok) { showSent(plan, data.email, null, body && body.activation_url); return; }
        if (status === 409 || status === 422) {
          showSignupError((body && body.message) || "Gereja atau email ini sudah terdaftar. Silakan masuk, atau hubungi kami lewat halaman Kontak.");
          return;
        }
        if (status === 429) { showSignupError("Terlalu banyak percobaan. Coba lagi beberapa menit lagi."); return; }
        showSent(plan, data.email, fallback); // endpoint belum ada / server error: pakai email
      };

      if (!window.fetch) { done(false, 0, null); return; }
      // Ambil token CSRF dulu (GET di alamat yang sama), lalu kirim pendaftaran dengan token itu
      fetch(REGISTER_URL, { method: "GET", credentials: "same-origin", headers: { "Accept": "application/json" } })
        .then(function (r) { return r.ok ? r.json().catch(function () { return null; }) : null; })
        .catch(function () { return null; })
        .then(function (t) {
          var headers = { "Content-Type": "application/json", "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" };
          if (t && t.token) headers["X-CSRF-TOKEN"] = t.token;
          return fetch(REGISTER_URL, { method: "POST", credentials: "same-origin", headers: headers, body: JSON.stringify(data) });
        }).then(function (r) {
        return r.json().catch(function () { return null; }).then(function (b) {
          var ok = r.ok && b && b.ok === true;
          done(ok, r.status, b);
        });
      }).catch(function () { done(false, 0, null); });
    });
  }

  /* ---------- Form Kontak ---------- */
  var contact = $("#contact-form");
  if (contact) {
    bindLiveValidation(contact);
    contact.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validateForm(contact)) { toast("Mohon lengkapi data yang ditandai merah."); return; }
      var via = "email";
      var msg = "Halo inChurch,\n\n" + val(contact, "pesan") + "\n\n" +
        "Nama: " + val(contact, "nama") + "\n" +
        (val(contact, "gereja") ? "Gereja: " + val(contact, "gereja") + "\n" : "") +
        "Email: " + val(contact, "email") + "\n" +
        "No. WhatsApp: " + val(contact, "wa");
      var url = via === "email" ? mailLink("Pertanyaan tentang inChurch — " + val(contact, "nama"), msg) : waLink(msg);
      var btn = e.submitter || $('button[type="submit"]', contact);
      setLoading(btn, true, "Membuka…");
      setTimeout(function () {
        setLoading(btn, false);
        var wrap = contact.closest("[data-sent-wrap]");
        if (wrap) wrap.classList.add("is-sent");
        $("#sent-again") && ($("#sent-again").href = url);
        if (via === "email") { window.location.href = url; } else { window.open(url, "_blank", "noopener"); }
      }, 600);
    });
  }

  /* ---------- Tombol "isi ulang" ---------- */
  $$("[data-reset-form]").forEach(function (b) {
    b.addEventListener("click", function () {
      var wrap = b.closest("[data-sent-wrap]");
      if (wrap) wrap.classList.remove("is-sent");
    });
  });
})();
