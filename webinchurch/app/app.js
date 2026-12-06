/* inChurch — prototipe aplikasi. Semua data tersimpan di browser (localStorage). */
(function () {
  "use strict";

  // ---------- util ----------
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  function esc(s) { return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]; }); }
  function rp(n) { return "Rp" + String(Math.round(n || 0)).replace(/\B(?=(\d{3})+(?!\d))/g, "."); }
  function digits(s) { return parseInt(String(s || "").replace(/\D/g, ""), 10) || 0; }
  var HARI = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
  var BLN = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
  var BLS = ["JAN", "FEB", "MAR", "APR", "MEI", "JUN", "JUL", "AGU", "SEP", "OKT", "NOV", "DES"];
  function today() { var d = new Date(); d.setHours(0, 0, 0, 0); return d; }
  function iso(d) { var m = d.getMonth() + 1, x = d.getDate(); return d.getFullYear() + "-" + (m < 10 ? "0" : "") + m + "-" + (x < 10 ? "0" : "") + x; }
  function parse(s) { var p = String(s).split("-"); return new Date(+p[0], +p[1] - 1, +p[2]); }
  function addDays(d, n) { var x = new Date(d); x.setDate(x.getDate() + n); return x; }
  function fmtLong(d) { d = typeof d === "string" ? parse(d) : d; return HARI[d.getDay()] + ", " + d.getDate() + " " + BLN[d.getMonth()] + " " + d.getFullYear(); }
  function fmtDate(d) { d = typeof d === "string" ? parse(d) : d; return d.getDate() + " " + BLN[d.getMonth()] + " " + d.getFullYear(); }
  function fmtShort(d) { d = typeof d === "string" ? parse(d) : d; return HARI[d.getDay()].slice(0, 3) + ", " + d.getDate() + " " + BLN[d.getMonth()].slice(0, 3); }
  function daysBetween(a, b) { return Math.round((b - a) / 86400000); }
  function initials(n) { return String(n).replace(/^(Bpk\.|Ibu|Pdt\.|Sdr\.|Sdri\.)\s+/i, "").split(/\s+|&/).filter(Boolean).slice(0, 2).map(function (w) { return w[0]; }).join("").toUpperCase(); }
  function greeting() { var h = new Date().getHours(); return h < 11 ? "Selamat pagi" : h < 15 ? "Selamat siang" : h < 18 ? "Selamat sore" : "Selamat malam"; }
  function uid() { return Math.random().toString(36).slice(2, 9); }
  var TONES = ["tone-blue", "tone-green", "tone-red", "tone-amber"];
  function toneFor(s) { var h = 0; for (var i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return TONES[h % TONES.length]; }

  var store = {
    get: function (k, f) { try { var v = localStorage.getItem(k); return v ? JSON.parse(v) : f; } catch (e) { return f; } },
    set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} },
    del: function (k) { try { localStorage.removeItem(k); } catch (e) {} }
  };
  var sess = {
    get: function () { try { return JSON.parse(sessionStorage.getItem("ic_sess") || localStorage.getItem("ic_sess") || "null"); } catch (e) { return MEM.sess || null; } },
    set: function (v, remember) { MEM.sess = v; try { (remember ? localStorage : sessionStorage).setItem("ic_sess", JSON.stringify(v)); } catch (e) {} },
    clear: function () { MEM.sess = null; try { sessionStorage.removeItem("ic_sess"); localStorage.removeItem("ic_sess"); } catch (e) {} }
  };
  var MEM = {};

  // ---------- icons ----------
  var P = {
    mail: '<path d="M3 5h18v14H3z"/><path d="m3 6 9 7 9-7"/>',
    shield: '<path d="M12 3 20 6v5c0 5-3.4 8.6-8 10-4.6-1.4-8-5-8-10V6z"/>',
    help: '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6v.6"/><path d="M12 17h.01"/>',
    moon: '<path d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5z"/>',
    home: '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/>',
    book: '<path d="M4 19.5V5a2 2 0 0 1 2-2h14v16H6.5A2.5 2.5 0 0 0 4 21.5"/><path d="M20 19v3H6.5A2.5 2.5 0 0 1 4 19.5"/>',
    users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    user: '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/>',
    bell: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
    calendar: '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    wallet: '<path d="M20 7H5a2 2 0 0 1 0-4h13v4"/><path d="M3 5v14a2 2 0 0 0 2 2h15V7"/><circle cx="16" cy="14" r="1.2"/>',
    heart: '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
    megaphone: '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
    settings: '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/>',
    qr: '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/>',
    card: '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
    pin: '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
    clock: '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    chev: '<path d="m9 18 6-6-6-6"/>',
    back: '<path d="m15 18-6-6 6-6"/>',
    down: '<path d="m6 9 6 6 6-6"/>',
    arrow: '<path d="M5 12h14M13 6l6 6-6 6"/>',
    check: '<path d="M20 6 9 17l-5-5"/>',
    eye: '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
    eyeoff: '<path d="M9.9 4.2A10 10 0 0 1 12 4c6.5 0 10 8 10 8a17 17 0 0 1-2.2 3.2M6.6 6.6A17 17 0 0 0 2 12s3.5 8 10 8a10 10 0 0 0 5.4-1.6"/><path d="m2 2 20 20"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
    lock: '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
    search: '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
    sparkles: '<path d="M12 3 13.9 8.1 19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9Z"/><path d="M19 3v4M17 5h4"/>',
    plus: '<path d="M12 5v14M5 12h14"/>',
    x: '<path d="M18 6 6 18M6 6l12 12"/>',
    logout: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/>',
    building: '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
    copy: '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
    download: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
    trash: '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>',
    phone: '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2Z"/>',
    menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
    gift: '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M19 12v9H5v-9"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>',
    refresh: '<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>'
  };
  function ic(n, s, sw) { s = s || 20; return '<svg width="' + s + '" height="' + s + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' + (sw || 1.8) + '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (P[n] || "") + "</svg>"; }

  // ---------- akun demo & data awal ----------
  var ACCOUNTS = [
    { id: "santoso", login: ["santoso", "admin@gkikasihsetia.org"], name: "Santoso Elimsa", role: "admin", church: "gki", email: "admin@gkikasihsetia.org", label: "Admin gereja · masa percobaan berjalan" },
    { id: "maria", login: ["maria", "maria@gkikasihsetia.org"], name: "Maria Lestari", role: "jemaat", church: "gki", email: "maria@gkikasihsetia.org", label: "Jemaat · tampilan anggota" },
    { id: "rina", login: ["rina", "admin@gkjsumberkasih.org"], name: "Rina Setiawati", role: "admin", church: "gkj", email: "admin@gkjsumberkasih.org", label: "Admin gereja baru · hari pertama trial" },
    { id: "yosef", login: ["yosef", "admin@gpdibukitsion.org"], name: "Yosef Hartanto", role: "admin", church: "gpd", email: "admin@gpdibukitsion.org", label: "Admin gereja · bebas pakai 60 hari sudah habis" }
  ];
  var PLANS = [["basic", "Basic", 99000, "sampai 200 jemaat aktif"], ["plus", "Plus", 199000, "sampai 500 jemaat aktif"], ["pro", "Pro", 399000, "sampai 1.500 jemaat aktif"], ["max", "Max", 499000, "sampai 5.000 jemaat aktif"]];
  function planOf(k) { return PLANS.filter(function (p) { return p[0] === k; })[0] || PLANS[1]; }
  var DEMO_PW = "demo123";
  var TRIAL = 60;

  var DEVOS = [
    { id: "d1", title: "Gembala yang baik", ref: "Mazmur 23", body: ["Banyak dari kita merasa harus mengurus segala sesuatu sendiri: pekerjaan, keluarga, pelayanan. Mazmur 23 mengingatkan bahwa kita tidak berjalan tanpa penuntun.", "Gambaran gembala bukan gambaran yang jauh. Gembala berjalan di depan, mengenal tiap domba, dan tahu ke mana harus membawa mereka saat padang mulai kering.", "Hari ini, coba tuliskan satu hal yang sedang membuat Anda cemas, lalu serahkan dalam doa. Kita boleh beristirahat karena ada yang menjaga."], q: "Bagian mana dari hidup Anda yang paling perlu dituntun minggu ini?" },
    { id: "d2", title: "Setia dalam perkara kecil", ref: "Lukas 16:10", body: ["Kesetiaan jarang terlihat dramatis. Ia tampak dalam hal-hal sederhana: datang tepat waktu, menepati janji kecil, menyelesaikan tugas yang tidak dilihat orang.", "Pelayanan gereja pun berdiri di atas kesetiaan seperti ini: pemusik yang berlatih tiap minggu, tim konsumsi yang selalu siap, penyambut yang hafal nama jemaat.", "Apa satu hal kecil yang bisa Anda kerjakan dengan setia hari ini?"], q: "Siapa di gereja yang kesetiaannya ingin Anda syukuri?" },
    { id: "d3", title: "Damai di tengah kesibukan", ref: "Yohanes 14:27", body: ["Akhir tahun sering menjadi masa paling sibuk: acara, laporan, persiapan Natal. Di tengah semua itu, damai mudah hilang.", "Damai yang dijanjikan Yesus bukan berarti tidak ada masalah, tetapi hati yang tetap tenang karena tahu siapa yang memegang hidup kita.", "Sisihkan lima menit hari ini tanpa layar. Diam, bernapas, dan berdoa singkat."], q: "Apa yang paling sering mencuri damai Anda?" },
    { id: "d4", title: "Melayani dengan sukacita", ref: "Mazmur 100", body: ["Melayani bisa terasa berat saat menjadi rutinitas. Mazmur 100 mengajak kita kembali ke alasan awal: kita melayani karena sudah lebih dahulu dikasihi.", "Sukacita dalam pelayanan menular. Jemaat merasakannya dari cara kita menyambut, menyapa, dan menolong.", "Minggu ini, ucapkan terima kasih secara pribadi kepada satu orang yang melayani bersama Anda."], q: "Kapan terakhir kali Anda melayani dengan gembira?" },
    { id: "d5", title: "Kasih yang memberi", ref: "2 Korintus 9:7", body: ["Memberi bukan soal besar kecilnya jumlah, melainkan hati yang rela. Paulus menulis bahwa Allah mengasihi orang yang memberi dengan sukacita.", "Persembahan menjadi cara kita ikut serta dalam pekerjaan gereja: diakonia, pembangunan, dan pelayanan bagi yang membutuhkan.", "Doakan setiap persembahan agar dipakai dengan bijak dan menjadi berkat."], q: "Bagaimana Anda ingin bertumbuh dalam hal memberi?" }
  ];
  function devoToday(list) { var d = today(); var n = Math.floor(d.getTime() / 86400000); return list[n % list.length]; }

  function seed(church) {
    var t = today();
    var off = function (n) { return iso(addDays(t, n)); };
    var bday = function (n) { var d = addDays(t, n); return "1985-" + (d.getMonth() < 9 ? "0" : "") + (d.getMonth() + 1) + "-" + (d.getDate() < 10 ? "0" : "") + d.getDate(); };
    if (church === "gkj") {
      return { church: { id: "gkj", name: "GKJ Sumber Kasih", city: "Salatiga", plan: "plus", trialStart: iso(t), quota: 500 }, members: [], ann: [], events: [], offerings: [], notif: [{ id: uid(), t: "Selamat datang di inChurch", s: "Masa percobaan 60 hari dimulai. Semua fitur terbuka.", at: iso(t), read: false, go: "#/beranda" }], guests: [], rsvp: {}, liked: {}, steps: { qr: false }, devos: DEVOS };
    }
    var M = [
      ["Santoso Elimsa", "0812-2201-4410", "Jemaat", "Komisi Dewasa", "1979-04-12"], ["Maria Lestari", "0813-5532-1180", "Jemaat", "Paduan Suara", bday(1)],
      ["Hasan Wibowo", "0812-7714-2093", "Jemaat", "Komisi Dewasa", "1968-09-02"], ["Dorkas Wibowo", "0815-6620-8871", "Jemaat", "Komisi Wanita", "1971-02-19"],
      ["Yohanes Kristanto", "0857-2210-9934", "Jemaat", "Komisi Pemuda", bday(4)], ["Ruth Kristanti", "0821-4410-7756", "Jemaat", "Sekolah Minggu", "1996-11-30"],
      ["Daniel Prasetyo", "0812-9081-3321", "Simpatisan", "-", "2001-06-08"], ["Grace Natalia", "0838-1120-4452", "Jemaat", "Komisi Pemuda", bday(6)],
      ["Samuel Hartono", "0811-2234-9010", "Jemaat", "Multimedia", "1990-01-25"], ["Lidia Ananta", "0819-3320-1177", "Jemaat", "Diakonia", "1983-08-14"],
      ["Timotius Wijaya", "0852-7781-2240", "Simpatisan", "-", "1999-03-03"], ["Esther Gunawan", "0813-6650-3381", "Jemaat", "Paduan Suara", "1975-12-21"]
    ].map(function (m, i) { return { id: "m" + i, name: m[0], phone: m[1], status: m[2], group: m[3], birth: m[4], joined: off(-400 + i * 23) }; });
    var churchObj = church === "gpd"
      ? { id: "gpd", name: "GPdI Bukit Sion", city: "Semarang", plan: "plus", trialStart: off(-60), quota: 500, membersCount: 312, payments: [] }
      : { id: "gki", name: "GKI Kasih Setia", city: "Bandung", plan: "plus", trialStart: off(-18), quota: 500, membersCount: 420, payments: [] };
    return {
      church: churchObj,
      members: M,
      ann: [
        { id: "a1", tag: "IBADAH", title: "Ibadah Malam Natal", when: "Kamis, 24 Desember 2026 · 19.00", body: "Seluruh jemaat diundang. Mohon hadir 15 menit lebih awal. Tersedia ruang anak di lantai 2.", at: off(-2) },
        { id: "a2", tag: "PEMUDA", title: "Retret Pemuda 2027", when: "15–17 Januari 2027 · Lembang", body: "Pendaftaran dibuka sampai 31 Desember lewat admin komisi pemuda. Biaya Rp350.000 sudah termasuk penginapan dan makan.", at: off(-4) },
        { id: "a3", tag: "DIAKONIA", title: "Pembangunan Gedung Serbaguna", when: "Sampai 31 Maret 2027", body: "Persembahan khusus pembangunan dapat diberikan lewat menu Persembahan dengan jenis Pembangunan gedung.", at: off(-9) }
      ],
      events: [
        { id: "e1", date: off(4), time: "09.00", title: "Bakti Sosial ke Panti Wreda", place: "Panti Wreda Kasih, Lembang", tag: "Diakonia", going: 14 },
        { id: "e2", date: off(7), time: "19.00", title: "Persekutuan Doa Rabu", place: "Ruang Serbaguna", tag: "Doa", going: 22 },
        { id: "e3", date: off(22), time: "19.00", title: "Ibadah Malam Natal", place: "Gedung Gereja", tag: "Ibadah", going: 186 },
        { id: "e4", date: off(44), time: "07.00", title: "Retret Pemuda 2027", place: "Lembang", tag: "Pemuda", going: 38 },
        { id: "e5", date: off(-6), time: "16.00", title: "Latihan Paduan Suara Natal", place: "Ruang Musik", tag: "Musik", going: 25 }
      ],
      offerings: [
        { id: uid(), user: "santoso", type: "Persembahan bulanan", amount: 450000, date: off(-30), method: "QRIS", status: "Berhasil" },
        { id: uid(), user: "santoso", type: "Pembangunan gedung", amount: 340000, date: off(-21), method: "Transfer VA", status: "Berhasil" },
        { id: uid(), user: "santoso", type: "Komitmen 2026", amount: 285000, date: off(-60), method: "E-wallet", status: "Berhasil" },
        { id: uid(), user: "maria", type: "Persembahan bulanan", amount: 250000, date: off(-28), method: "QRIS", status: "Berhasil" },
        { id: uid(), user: "maria", type: "Diakonia", amount: 100000, date: off(-12), method: "E-wallet", status: "Berhasil" }
      ],
      commit: { santoso: 950000, maria: 600000 },
      notif: [
        { id: uid(), t: "Pengumuman baru: Ibadah Malam Natal", s: "Kamis, 24 Desember 2026 · 19.00", at: off(-2), read: false, go: "#/pengumuman" },
        { id: uid(), t: "Maria Lestari berulang tahun besok", s: "Kirim ucapan dari halaman Beranda.", at: off(0), read: false, go: "#/beranda", admin: true },
        { id: uid(), t: "Renungan hari ini sudah terbit", s: "Baca di menu Renungan.", at: off(0), read: true, go: "#/renungan" }
      ],
      guests: [
        { id: uid(), name: "Kevin Saputra", phone: "0812-3301-2288", at: off(-3), note: "Ibadah Umum 1", contacted: false },
        { id: uid(), name: "Natalia & Andre", phone: "0857-1129-4401", at: off(-3), note: "Ibadah Umum 2", contacted: true },
        { id: uid(), name: "Felicia Tan", phone: "0813-8890-2210", at: off(-10), note: "Ibadah Pemuda", contacted: false }
      ],
      rsvp: {}, liked: {}, steps: { qr: true }, devos: DEVOS
    };
  }
  function dbKey(church) { return "ic_db_" + church; }
  function loadDB(church) { var d = store.get(dbKey(church), null); if (!d) { d = seed(church); store.set(dbKey(church), d); } return d; }
  function saveDB() { store.set(dbKey(DB.church.id), DB); }

  // ---------- toast & modal ----------
  function toast(msg) {
    var wrap = $(".toasts"); if (!wrap) { wrap = document.createElement("div"); wrap.className = "toasts"; wrap.setAttribute("role", "status"); wrap.setAttribute("aria-live", "polite"); document.body.appendChild(wrap); }
    var t = document.createElement("div"); t.className = "toast"; t.innerHTML = ic("check", 18, 2.4) + "<span>" + esc(msg) + "</span>"; wrap.appendChild(t);
    setTimeout(function () { t.style.opacity = "0"; t.style.transition = "opacity .3s"; setTimeout(function () { t.remove(); }, 300); }, 2600);
  }
  var lastFocus = null;
  function modal(opts) {
    closeModal();
    lastFocus = document.activeElement;
    var bg = document.createElement("div"); bg.className = "modal-bg"; bg.id = "modal";
    bg.innerHTML = '<div class="modal" role="dialog" aria-modal="true" aria-labelledby="mtitle"><div class="modal-head"><h2 id="mtitle">' + esc(opts.title) + '</h2><button class="icon-btn" data-close aria-label="Tutup">' + ic("x") + '</button></div><div class="modal-body">' + opts.body + "</div>" + (opts.foot ? '<div class="modal-foot">' + opts.foot + "</div>" : "") + "</div>";
    document.body.appendChild(bg); document.body.style.overflow = "hidden";
    bg.addEventListener("click", function (e) { if (e.target === bg || e.target.closest("[data-close]")) closeModal(); });
    var f = bg.querySelector("input,select,textarea,button:not([data-close])"); if (f) setTimeout(function () { f.focus(); }, 30);
    if (opts.onOpen) opts.onOpen(bg);
    return bg;
  }
  function closeModal() { var m = $("#modal"); if (m) { m.remove(); document.body.style.overflow = ""; if (lastFocus && lastFocus.focus) lastFocus.focus(); } }
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") { closeModal(); closePops(); } });

  // validasi sederhana untuk form di modal/halaman
  function validate(form) {
    var ok = true, first = null;
    $$("[data-rules]", form).forEach(function (inp) {
      var f = inp.closest(".field"), v = inp.value.trim(), r = inp.getAttribute("data-rules").split("|"), msg = "";
      r.forEach(function (rule) {
        if (msg) return;
        if (rule === "required" && !v) msg = "Wajib diisi.";
        else if (rule === "email" && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) msg = "Format email belum benar.";
        else if (rule === "phone" && v && !/^(\+62|62|0)8[0-9\- ]{7,14}$/.test(v.replace(/\s/g, ""))) msg = "Nomor HP belum benar, contoh 0812-3456-7890.";
        else if (rule.indexOf("min:") === 0 && v && v.length < +rule.slice(4)) msg = "Minimal " + rule.slice(4) + " karakter.";
        else if (rule.indexOf("minnum:") === 0 && digits(v) < +rule.slice(7)) msg = "Minimal " + rp(+rule.slice(7)) + ".";
      });
      if (f) { f.classList.toggle("invalid", !!msg); var e = $(".err", f); if (e) e.textContent = msg; }
      if (msg) { ok = false; if (!first) first = inp; }
    });
    if (first) first.focus();
    return ok;
  }
  function field(id, label, opts) {
    opts = opts || {};
    var inner = opts.select ? '<select id="' + id + '" name="' + id + '"' + (opts.rules ? ' data-rules="' + opts.rules + '"' : "") + ">" + opts.select.map(function (o) { return "<option" + (o === opts.value ? " selected" : "") + ">" + esc(o) + "</option>"; }).join("") + "</select>"
      : opts.area ? '<textarea id="' + id + '" name="' + id + '" placeholder="' + esc(opts.ph || "") + '"' + (opts.rules ? ' data-rules="' + opts.rules + '"' : "") + ">" + esc(opts.value || "") + "</textarea>"
      : '<input id="' + id + '" name="' + id + '" type="' + (opts.type || "text") + '" placeholder="' + esc(opts.ph || "") + '" value="' + esc(opts.value || "") + '"' + (opts.rules ? ' data-rules="' + opts.rules + '"' : "") + (opts.attrs || "") + ">";
    return '<div class="field"><label for="' + id + '">' + esc(label) + (opts.optional ? ' <span class="opt">(opsional)</span>' : "") + '</label><div class="control">' + (opts.icon ? ic(opts.icon, 18) : "") + (opts.prefix ? '<span class="prefix">' + opts.prefix + "</span>" : "") + inner + "</div>" + (opts.hint ? '<span class="hint">' + esc(opts.hint) + "</span>" : "") + '<span class="err"></span></div>';
  }
  function liveClear(root) { root.addEventListener("input", function (e) { var f = e.target.closest(".field.invalid"); if (f) f.classList.remove("invalid"); }); }

  // ================= HALAMAN LOGIN =================
  function initLogin() {
    if (sess.get()) { location.replace("index.html"); return; }
    var form = $("#login-form"), u = $("#username"), p = $("#password"), alertBox = $("#login-alert"), btn = $("#btn-login");
    liveClear(form);
    $("#toggle-pw").addEventListener("click", function () { var show = p.type === "password"; p.type = show ? "text" : "password"; this.innerHTML = ic(show ? "eyeoff" : "eye", 18); this.setAttribute("aria-label", show ? "Sembunyikan kata sandi" : "Tampilkan kata sandi"); });
    $$(".demo-acc").forEach(function (b) { b.addEventListener("click", function () { u.value = b.getAttribute("data-user"); p.value = DEMO_PW; $$(".field.invalid", form).forEach(function (f) { f.classList.remove("invalid"); }); alertBox.classList.add("hidden"); btn.focus(); }); });
    var tries = 0;
    form.addEventListener("submit", function (e) {
      e.preventDefault(); alertBox.classList.add("hidden");
      if (!validate(form)) return;
      btn.classList.add("is-loading"); btn.innerHTML = '<span class="spin"></span> Memeriksa…';
      setTimeout(function () {
        var key = u.value.trim().toLowerCase(), acc = ACCOUNTS.filter(function (a) { return a.login.indexOf(key) > -1; })[0];
        if (!acc || p.value !== DEMO_PW) {
          tries++; btn.classList.remove("is-loading"); btn.textContent = "Masuk";
          alertBox.innerHTML = ic("lock", 18) + "<span>" + (tries >= 3 ? "Username atau kata sandi salah. Sudah " + tries + " kali gagal; gunakan <b>Lupa kata sandi?</b> atau salah satu akun demo di bawah." : "Username atau kata sandi salah. Periksa lagi, lalu coba masuk kembali.") + "</span>";
          alertBox.classList.remove("hidden"); p.select(); return;
        }
        sess.set({ id: acc.id, at: Date.now() }, $("#remember").checked);
        btn.innerHTML = '<span class="spin"></span> Membuka dashboard…';
        setTimeout(function () { location.href = "index.html"; }, 350);
      }, 700);
    });
    $("#btn-google").addEventListener("click", function () {
      modal({ title: "Pilih akun Google", body: '<p class="muted">Simulasi: pilih akun untuk masuk dengan Google.</p><div class="demo-list">' + ACCOUNTS.map(function (a) { return '<button class="demo-acc" data-g="' + a.id + '"><span class="avatar sm">' + initials(a.name) + "</span><span><b>" + esc(a.name) + "</b><span>" + esc(a.email) + "</span></span></button>"; }).join("") + "</div>",
        onOpen: function (m) { $$("[data-g]", m).forEach(function (b) { b.addEventListener("click", function () { sess.set({ id: b.getAttribute("data-g"), at: Date.now() }, true); b.innerHTML = '<span class="spin" style="border-color:var(--line);border-top-color:var(--navy-800)"></span> Masuk…'; setTimeout(function () { location.href = "index.html"; }, 500); }); }); } });
    });
    $("#btn-forgot").addEventListener("click", function () {
      modal({ title: "Atur ulang kata sandi", body: '<form id="f-forgot" novalidate class="modal-body" style="padding:0"><p class="muted">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>' + field("fg-email", "Email", { type: "email", icon: "user", ph: "nama@gereja.org", rules: "required|email" }) + '<button class="btn btn-primary btn-lg btn-block" type="submit">Kirim tautan</button></form>',
        onOpen: function (m) { var f = $("#f-forgot", m); liveClear(f); f.addEventListener("submit", function (e) { e.preventDefault(); if (!validate(f)) return; var em = $("#fg-email", m).value.trim(); f.innerHTML = '<div class="success-ic">' + ic("check", 30, 2.4) + '</div><p style="text-align:center">Jika <b>' + esc(em) + '</b> terdaftar, tautan atur ulang sudah dikirim. Periksa juga folder spam.</p><p class="sim" style="text-align:center">Simulasi: tidak ada email yang benar-benar dikirim.</p><button type="button" class="btn btn-primary btn-block" data-close>Kembali ke halaman masuk</button>'; }); } });
    });
    $("#btn-admin").addEventListener("click", function () { modal({ title: "Belum punya akun?", body: '<p class="muted">Akun jemaat dibuat oleh admin gereja Anda. Hubungi sekretariat gereja untuk meminta akun atau mengatur ulang username.</p><p class="muted">Gereja Anda belum memakai inChurch? Daftarkan gereja dan nikmati bebas pakai 60 hari.</p>', foot: '<button class="btn btn-secondary" data-close>Tutup</button><a class="btn btn-primary" href="../daftar.html">Bebas pakai 60 hari</a>' }); });
    var dv = devoToday(DEVOS); $("#devo-title").textContent = dv.title; $("#devo-ref").textContent = dv.ref + " · " + fmtLong(today());
    $("#devo-excerpt").textContent = dv.body[0];
    $("#btn-devo").addEventListener("click", function () { modal({ title: dv.title, body: '<p class="link" style="font-weight:600">' + esc(dv.ref) + "</p>" + dv.body.map(function (x) { return "<p>" + esc(x) + "</p>"; }).join("") + '<div class="alert alert-info">' + ic("book", 18) + "<span>Masuk untuk membaca renungan sebelumnya dan menyimpan catatan pribadi.</span></div>", foot: '<button class="btn btn-primary" data-close>Tutup</button>' }); });
  }

  // ================= APLIKASI =================
  var USER, DB, ROUTE = "";
  function isAdmin() { return USER.role === "admin"; }
  function addMonth(d) { var x = new Date(d); x.setMonth(x.getMonth() + 1); return x; }
  // Status langganan: trial (hari 1–60), blocked (hari ke-61 dst. dan tagihan belum dibayar), active (sudah bayar)
  function subInfo() {
    var tr = trialInfo(), c = DB.church, pays = c.payments || [];
    var inv = { no: "INV/" + iso(tr.end).replace(/-/g, "").slice(2) + "/" + c.id.toUpperCase() + "-001", plan: planOf(c.plan), from: addDays(tr.end, -30), to: tr.end, due: tr.end };
    if (pays.length) { var last = pays[pays.length - 1]; return { status: "active", tr: tr, inv: inv, last: last, next: addMonth(tr.end) }; }
    if (today() >= tr.end) return { status: "blocked", tr: tr, inv: inv, since: tr.end };
    return { status: "trial", tr: tr, inv: inv };
  }
  function trialInfo() { var s = parse(DB.church.trialStart), end = addDays(s, TRIAL), left = Math.max(0, daysBetween(today(), end)); return { start: s, end: end, left: left, day: Math.min(TRIAL, daysBetween(s, today()) + 1) }; }
  function notify(t, s, go) { DB.notif.unshift({ id: uid(), t: t, s: s, at: iso(today()), read: false, go: go || "#/beranda" }); saveDB(); renderBell(); }
  function myNotif() { return DB.notif.filter(function (n) { return !n.admin || isAdmin(); }); }

  var NAV = [
    { r: "beranda", l: "Beranda", i: "home" },
    { r: "renungan", l: "Renungan", i: "book" },
    { r: "pengumuman", l: "Pengumuman", i: "megaphone" },
    { r: "acara", l: "Acara", i: "calendar" },
    { r: "persembahan", l: "Persembahan", i: "wallet" },
    { r: "jemaat", l: "Jemaat", i: "users", admin: true },
    { r: "formulir-tamu", l: "Formulir tamu", i: "qr", admin: true, count: function () { return DB.guests.filter(function (g) { return !g.contacted; }).length; } }
  ];
  var NAV_ADMIN = [{ r: "langganan", l: "Langganan & Tagihan", i: "card" }, { r: "akun", l: "Akun", i: "settings" }];

  function initApp() {
    var s = sess.get(); USER = s && ACCOUNTS.filter(function (a) { return a.id === s.id; })[0];
    if (!USER) { location.replace("login.html"); return; }
    DB = loadDB(USER.church);
    renderShell();
    window.addEventListener("hashchange", route);
    if (!location.hash) location.hash = "#/beranda"; else route();
  }

  function renderShell() {
    var nav = NAV.filter(function (n) { return !n.admin || isAdmin(); }).map(function (n) { var c = n.count ? n.count() : 0; return '<a href="#/' + n.r + '" data-r="' + n.r + '">' + ic(n.i, 19) + "<span>" + n.l + "</span>" + (c ? '<span class="count">' + c + "</span>" : "") + "</a>"; }).join("");
    var adm = isAdmin() ? '<div class="nav-label">ADMIN</div>' + NAV_ADMIN.map(function (n) { return '<a href="#/' + n.r + '" data-r="' + n.r + '">' + ic(n.i, 19) + "<span>" + n.l + "</span></a>"; }).join("") : '<div class="nav-label">AKUN</div><a href="#/akun" data-r="akun">' + ic("settings", 19) + "<span>Akun</span></a>";
    $("#app").innerHTML =
      '<div class="shell"><aside class="sidebar" aria-label="Menu utama"><div class="side-top"><a class="logo" href="#/beranda"><img src="../assets/img/logo-inch.png" alt="" width="28" height="30">inChurch</a>' +
      '<div class="church"><span class="ib sm">' + ic("building", 16) + '</span><div class="grow"><b>' + esc(DB.church.name) + "</b><span>" + esc(DB.church.city) + "</span></div></div>" +
      '<nav class="nav">' + nav + adm + "</nav></div>" +
      '<div class="me"><span class="avatar sm">' + initials(USER.name) + '</span><div class="grow"><b>' + esc(USER.name) + "</b><span>" + (isAdmin() ? "Admin gereja" : "Jemaat") + '</span></div><button class="icon-btn" data-logout aria-label="Keluar" title="Keluar">' + ic("logout", 18) + "</button></div></aside>" +
      '<div class="main"><header class="topbar"><a class="logo" href="#/beranda"><img src="../assets/img/logo-inch.png" alt="" width="26" height="28">inChurch</a>' +
      '<div class="search" id="search"><div class="control">' + ic("search", 18) + '<input id="q" type="search" placeholder="Cari ' + (isAdmin() ? "jemaat, acara, atau renungan" : "acara, pengumuman, atau renungan") + '" autocomplete="off" aria-label="Cari"><kbd class="hide-sm">/</kbd></div><div class="pop pop-search hidden" id="search-pop" role="listbox"></div></div>' +
      '<div class="grow"></div><button class="icon-btn mobile-only" id="btn-search-m" aria-label="Cari">' + ic("search", 20) + "</button>" +
      '<div class="wrap-rel"><button class="bell" id="bell" aria-label="Notifikasi" aria-haspopup="true">' + ic("bell", 19) + '</button><div class="pop pop-notif hidden" id="notif-pop"></div></div>' +
      '<a href="#/akun" class="avatar" aria-label="Akun saya">' + initials(USER.name) + "</a></header>" +
      '<main class="content" id="view" tabindex="-1"></main></div></div>' +
      '<nav class="bottom-nav" aria-label="Navigasi bawah"><a href="#/beranda" data-r="beranda">' + ic("home", 22) + 'Beranda</a><a href="#/renungan" data-r="renungan">' + ic("book", 22) + 'Renungan</a><a href="#/persembahan" data-r="persembahan" class="center"><span class="fab">' + ic("wallet", 22) + '</span>Persembahan</a><a href="#/acara" data-r="acara">' + ic("calendar", 22) + 'Acara</a><a href="#/akun" data-r="akun">' + ic("user", 22) + "Akun</a></nav>";
    $$("[data-logout]").forEach(function (b) { b.addEventListener("click", logout); });
    initSearch(); initBell(); renderBell();
  }
  function refreshNavCounts() { NAV.forEach(function (n) { if (!n.count) return; var a = $('.nav a[data-r="' + n.r + '"]'); if (!a) return; var c = n.count(), el = $(".count", a); if (c && !el) { el = document.createElement("span"); el.className = "count"; a.appendChild(el); } if (el) { if (c) el.textContent = c; else el.remove(); } }); }

  function logout() { modal({ title: "Keluar dari inChurch?", body: '<p class="muted">Anda perlu masuk lagi untuk membuka dashboard.</p>', foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="do-logout">' + ic("logout", 18) + "Keluar</button>", onOpen: function (m) { $("#do-logout", m).addEventListener("click", function () { sess.clear(); location.href = "login.html"; }); } }); }

  function closePops() { $$(".pop").forEach(function (p) { p.classList.add("hidden"); }); var s = $("#search"); if (s) s.classList.remove("open"); }
  document.addEventListener("click", function (e) { if (!e.target.closest(".wrap-rel") && !e.target.closest("#search") && !e.target.closest("#btn-search-m")) closePops(); });

  // ---- notifikasi ----
  function renderBell() {
    var b = $("#bell"); if (!b) return; var list = myNotif(), n = list.filter(function (x) { return !x.read; }).length;
    b.innerHTML = ic("bell", 19) + (n ? '<span class="dot">' + n + "</span>" : ""); b.setAttribute("aria-label", "Notifikasi" + (n ? ", " + n + " belum dibaca" : ""));
    var pop = $("#notif-pop");
    pop.innerHTML = '<div class="pop-head"><b>Notifikasi</b>' + (n ? '<button class="btn btn-ghost btn-sm" id="read-all">Tandai semua dibaca</button>' : "") + '</div><div class="pop-list">' +
      (list.length ? list.slice(0, 12).map(function (x) { return '<button class="pop-item' + (x.read ? "" : " unread") + '" data-n="' + x.id + '"><span class="ib sm tone-blue">' + ic("bell", 16) + '</span><span><span class="t">' + esc(x.t) + '</span><br><span class="s">' + esc(x.s) + " · " + fmtShort(x.at) + "</span></span></button>"; }).join("") : '<div class="pop-empty">Belum ada notifikasi.</div>') + "</div>";
    var ra = $("#read-all", pop); if (ra) ra.addEventListener("click", function (e) { e.stopPropagation(); DB.notif.forEach(function (x) { x.read = true; }); saveDB(); renderBell(); $("#notif-pop").classList.remove("hidden"); });
    $$("[data-n]", pop).forEach(function (el) { el.addEventListener("click", function () { var x = DB.notif.filter(function (k) { return k.id === el.getAttribute("data-n"); })[0]; if (x) { x.read = true; saveDB(); renderBell(); closePops(); location.hash = x.go; } }); });
  }
  function initBell() { $("#bell").addEventListener("click", function (e) { e.stopPropagation(); var p = $("#notif-pop"), open = p.classList.contains("hidden"); closePops(); if (open) p.classList.remove("hidden"); }); }

  // ---- pencarian ----
  function initSearch() {
    var q = $("#q"), pop = $("#search-pop"), sel = -1, items = [];
    function run() {
      var v = q.value.trim().toLowerCase(); sel = -1;
      if (v.length < 2) { pop.classList.add("hidden"); return; }
      var groups = [];
      if (isAdmin()) groups.push(["JEMAAT", DB.members.filter(function (m) { return m.name.toLowerCase().indexOf(v) > -1 || m.group.toLowerCase().indexOf(v) > -1; }).slice(0, 4).map(function (m) { return { t: m.name, s: m.status + " · " + m.group, go: "#/jemaat?q=" + encodeURIComponent(m.name), i: "user" }; })]);
      groups.push(["ACARA", DB.events.filter(function (x) { return (x.title + " " + x.place).toLowerCase().indexOf(v) > -1; }).slice(0, 4).map(function (x) { return { t: x.title, s: fmtShort(x.date) + " · " + x.place, go: "#/acara", i: "calendar" }; })]);
      groups.push(["PENGUMUMAN", DB.ann.filter(function (x) { return (x.title + " " + x.body).toLowerCase().indexOf(v) > -1; }).slice(0, 3).map(function (x) { return { t: x.title, s: x.when, go: "#/pengumuman", i: "megaphone" }; })]);
      groups.push(["RENUNGAN", DB.devos.filter(function (x) { return (x.title + " " + x.ref + " " + x.body.join(" ")).toLowerCase().indexOf(v) > -1; }).slice(0, 3).map(function (x) { return { t: x.title, s: x.ref, go: "#/renungan/" + x.id, i: "book" }; })]);
      items = []; var html = "";
      groups.forEach(function (g) { if (!g[1].length) return; html += '<div class="pop-group">' + g[0] + "</div>"; g[1].forEach(function (it) { items.push(it); html += '<button class="pop-item" role="option" data-i="' + (items.length - 1) + '"><span class="ib sm tone-blue">' + ic(it.i, 16) + '</span><span><span class="t">' + esc(it.t) + '</span><br><span class="s">' + esc(it.s) + "</span></span></button>"; }); });
      pop.innerHTML = html || '<div class="pop-empty">Tidak ada hasil untuk "<b>' + esc(q.value.trim()) + '</b>".</div>';
      pop.classList.remove("hidden");
      $$("[data-i]", pop).forEach(function (b) { b.addEventListener("click", function () { go(+b.getAttribute("data-i")); }); });
    }
    function go(i) { var it = items[i]; if (!it) return; q.value = ""; closePops(); location.hash = it.go; }
    q.addEventListener("input", run);
    q.addEventListener("focus", run);
    q.addEventListener("keydown", function (e) {
      var btns = $$("[data-i]", pop);
      if (e.key === "ArrowDown" || e.key === "ArrowUp") { e.preventDefault(); if (!btns.length) return; sel = (sel + (e.key === "ArrowDown" ? 1 : -1) + btns.length) % btns.length; btns.forEach(function (b, k) { b.classList.toggle("sel", k === sel); }); btns[sel].scrollIntoView({ block: "nearest" }); }
      else if (e.key === "Enter") { e.preventDefault(); go(sel > -1 ? sel : 0); }
    });
    document.addEventListener("keydown", function (e) { if (e.key === "/" && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName) && !$("#modal")) { e.preventDefault(); if (window.innerWidth <= 960) $("#search").classList.add("open"); q.focus(); } });
    $("#btn-search-m").addEventListener("click", function (e) { e.stopPropagation(); var s = $("#search"); s.classList.toggle("open"); if (s.classList.contains("open")) q.focus(); });
  }

  // ---- router ----
  function route() {
    closePops(); closeModal();
    var h = location.hash.replace(/^#\/?/, ""), parts = h.split("?"), path = parts[0].split("/"), qs = {};
    (parts[1] || "").split("&").forEach(function (kv) { if (!kv) return; var p = kv.split("="); qs[p[0]] = decodeURIComponent(p[1] || ""); });
    var name = path[0] || "beranda";
    var views = { beranda: vHome, renungan: vDevos, pengumuman: vAnn, acara: vEvents, persembahan: vGive, jemaat: vMembers, "formulir-tamu": vGuests, langganan: vBilling, akun: vAccount, pengaturan: vSettings, kontak: vContact, privasi: vPrivacy };
    if (!views[name]) name = "beranda";
    var sub = subInfo();
    document.body.classList.toggle("is-blocked", sub.status === "blocked");
    if (sub.status === "blocked" && ["akun", "pengaturan", "kontak", "privasi"].indexOf(name) < 0) {
      if (name !== "langganan" && isAdmin()) { history.replaceState(null, "", "#/langganan"); }
      name = isAdmin() ? "langganan" : "dijeda"; views.dijeda = vPaused;
    }
    if ((name === "jemaat" || name === "formulir-tamu" || name === "langganan") && !isAdmin()) { name = "beranda"; path = ["beranda"]; history.replaceState(null, "", "#/beranda"); toast("Menu ini hanya untuk admin gereja."); }
    ROUTE = name;
    var navName = ["pengaturan", "kontak", "privasi"].indexOf(name) >= 0 ? "akun" : name;
    $$("[data-r]").forEach(function (a) { a.classList.toggle("on", a.getAttribute("data-r") === navName); if (a.getAttribute("data-r") === navName) a.setAttribute("aria-current", "page"); else a.removeAttribute("aria-current"); });
    var titles = { beranda: "Beranda", renungan: "Renungan", pengumuman: "Pengumuman", acara: "Acara", persembahan: "Persembahan", jemaat: "Jemaat", "formulir-tamu": "Formulir tamu", langganan: "Langganan & Tagihan", akun: "Akun", pengaturan: "Pengaturan", kontak: "Kontak & bantuan", privasi: "Kebijakan privasi", dijeda: "Layanan dijeda" };
    document.title = titles[name] + " — inChurch";
    var v = $("#view"); v.innerHTML = ""; views[name](v, path[1], qs);
    window.scrollTo(0, 0);
    refreshNavCounts();
  }

  // ---------- komponen bersama ----------
  function annCard(a, i) { return '<button class="ann' + (i % 3 === 1 ? " v2" : i % 3 === 2 ? " v3" : "") + '" data-ann="' + a.id + '"><span class="tag">' + esc(a.tag) + "</span><h3>" + esc(a.title) + '</h3><span class="when">' + esc(a.when) + "</span><p>" + esc(a.body) + "</p></button>"; }
  function openAnn(id) { var a = DB.ann.filter(function (x) { return x.id === id; })[0]; if (!a) return; modal({ title: a.title, body: '<span class="badge blue" style="align-self:flex-start">' + esc(a.tag) + '</span><p class="link" style="font-weight:600">' + esc(a.when) + "</p><p>" + esc(a.body) + '</p><p class="small muted">Diumumkan ' + fmtLong(a.at) + "</p>", foot: (isAdmin() ? '<button class="btn btn-danger" id="del-ann">' + ic("trash", 16) + "Hapus</button>" : "") + '<button class="btn btn-primary" data-close>Tutup</button>', onOpen: function (m) { var d = $("#del-ann", m); if (d) d.addEventListener("click", function () { DB.ann = DB.ann.filter(function (x) { return x.id !== id; }); saveDB(); closeModal(); route(); toast("Pengumuman dihapus."); }); } }); }
  function bindAnn(root) { $$("[data-ann]", root).forEach(function (b) { b.addEventListener("click", function () { openAnn(b.getAttribute("data-ann")); }); }); }
  function upcoming() { var t = iso(today()); return DB.events.filter(function (e) { return e.date >= t; }).sort(function (a, b) { return a.date < b.date ? -1 : 1; }); }
  function evRow(e, opts) {
    opts = opts || {}; var d = parse(e.date), going = !!DB.rsvp[e.id];
    return '<div class="ev"><div class="date"><small>' + BLS[d.getMonth()] + "</small><b>" + d.getDate() + '</b></div><div class="grow"><b>' + esc(e.title) + '</b><div class="meta"><span>' + ic("clock", 14) + HARI[d.getDay()] + " · " + esc(e.time) + "</span><span>" + ic("pin", 14) + esc(e.place) + "</span>" + (opts.full ? "<span>" + ic("users", 14) + (e.going + (going ? 1 : 0)) + " ikut</span>" : "") + "</div></div>" +
      '<span class="badge hide-sm">' + esc(e.tag) + "</span>" + (opts.past ? '<span class="badge">Selesai</span>' : '<button class="btn btn-sm ' + (going ? "btn-primary" : "btn-secondary") + '" data-rsvp="' + e.id + '" aria-pressed="' + going + '">' + (going ? ic("check", 16, 2.4) + "Ikut" : "Ikut") + "</button>") + "</div>";
  }
  function bindRsvp(root) { $$("[data-rsvp]", root).forEach(function (b) { b.addEventListener("click", function () { var id = b.getAttribute("data-rsvp"), e = DB.events.filter(function (x) { return x.id === id; })[0]; DB.rsvp[id] = !DB.rsvp[id]; saveDB(); toast(DB.rsvp[id] ? "Anda terdaftar ikut " + e.title + "." : "Batal ikut " + e.title + "."); route(); }); }); }
  function birthdaysThisWeek() {
    var t = today(), out = [];
    DB.members.forEach(function (m) { if (!m.birth) return; var b = parse(m.birth), d = new Date(t.getFullYear(), b.getMonth(), b.getDate()); if (d < t) d.setFullYear(t.getFullYear() + 1); var n = daysBetween(t, d); if (n <= 7) out.push({ m: m, d: d, n: n }); });
    return out.sort(function (a, b) { return a.n - b.n; });
  }
  function myOfferings() { return DB.offerings.filter(function (o) { return o.user === USER.id; }).sort(function (a, b) { return a.date < b.date ? 1 : -1; }); }
  function sumType(list, type) { return list.filter(function (o) { return o.type === type; }).reduce(function (s, o) { return s + o.amount; }, 0); }
  function empty(icon, msg, cta) { return '<div class="empty"><span class="ib">' + ic(icon, 20) + "</span><p>" + msg + "</p>" + (cta || "") + "</div>"; }

  // ---------- BERANDA ----------
  function vHome(v) {
    var tr = trialInfo(), first = USER.name.split(" ")[0], ups = upcoming().slice(0, 3), offs = myOfferings(), year = today().getFullYear();
    var html = '<section class="greet"><div><h1>' + greeting() + ", " + esc(first) + "</h1><p>" + (window.innerWidth <= 960 ? esc(DB.church.name) + " · " : "") + fmtLong(today()) + '</p></div><a class="btn btn-primary" href="#/persembahan">' + ic("wallet", 18) + "Beri persembahan</a></section>";
    if (isAdmin() && subInfo().status === "trial") {
      var warn = tr.left <= 10;
      html += '<a class="trial' + (warn ? " warn" : "") + '" href="#/langganan"><span class="ib tone-navy">' + ic("sparkles", 20) + '</span><div class="grow"><b>Masa percobaan: ' + tr.left + " hari lagi</b><span>Sampai " + fmtDate(tr.end) + ". Semua fitur terbuka tanpa biaya" + (warn ? ". Tagihan bulan pertama terbit di hari ke-60; bayar agar layanan tidak terputus." : ".") + '</span></div><span class="badge">Hanya terlihat oleh admin</span><span class="btn btn-secondary">Lihat paket</span>' + '<span class="mobile-only">' + ic("chev", 18) + "</span></a>";
    }
    var newChurch = isAdmin() && (!DB.members.length || !DB.ann.length || !DB.steps.qr);
    if (newChurch) {
      var st = [[true, "check", "Akun gereja dibuat", "Selesai", null], [!!DB.members.length, "users", "Tambah data jemaat", DB.members.length ? DB.members.length + " jemaat tercatat" : "Isi satu per satu atau impor dari Excel", "#/jemaat?baru=1"], [!!DB.steps.qr, "qr", "Bagikan formulir tamu", DB.steps.qr ? "Tautan formulir sudah dibagikan" : "Cetak QR untuk dipasang di pintu masuk", "#/formulir-tamu"], [!!DB.ann.length, "megaphone", "Buat pengumuman pertama", DB.ann.length ? "Sudah tampil di beranda jemaat" : "Langsung tampil di beranda jemaat", "#/pengumuman?baru=1"]];
      var done = st.filter(function (s) { return s[0]; }).length;
      html += '<section class="card"><div class="card-head"><h2>Mulai siapkan gereja Anda</h2><span class="badge blue">' + done + " dari 4</span></div><div class=\"bar\"><i style=\"width:" + (done / 4 * 100) + '%"></i></div><div class="steps">' +
        st.map(function (s) { return (s[4] && !s[0] ? '<a class="step" href="' + s[4] + '">' : '<div class="step done">') + '<span class="ib sm ' + (s[0] ? "tone-green" : "tone-blue") + '">' + ic(s[0] ? "check" : s[1], 16, s[0] ? 2.4 : 1.8) + '</span><div class="grow"><b>' + s[2] + "</b><span>" + s[3] + "</span></div>" + (s[4] && !s[0] ? ic("chev", 18) + "</a>" : "</div>"); }).join("") + "</div></section>";
    }
    html += '<section><div class="card-head" style="margin-bottom:14px"><h2 style="font-size:19px">Pengumuman</h2><a href="#/pengumuman" class="link">Lihat semua</a></div>' +
      (DB.ann.length ? '<div class="ann-grid">' + DB.ann.slice(0, 3).map(annCard).join("") + "</div>" : '<div class="card">' + empty("megaphone", "Belum ada pengumuman." + (isAdmin() ? " Yang Anda buat akan tampil di sini untuk seluruh jemaat." : ""), isAdmin() ? '<a class="btn btn-secondary btn-sm" href="#/pengumuman?baru=1">' + ic("plus", 16) + "Buat pengumuman</a>" : "") + "</div>") + "</section>";
    var commit = (DB.commit || {})[USER.id] || 0, paidC = sumType(offs, "Komitmen " + year), pct = commit ? Math.min(100, Math.round(paidC / commit * 100)) : 0;
    var bdays = birthdaysThisWeek();
    html += '<section class="two"><div class="card"><div class="card-head"><h2>Persembahan saya</h2><a href="#/persembahan">Riwayat ' + ic("chev", 16) + "</a></div>" +
      (offs.length ? '<div class="stats"><div class="stat"><span class="ib tone-blue">' + ic("calendar", 20) + "</span><div><span>Bulanan terakhir</span><b>" + rp((offs.filter(function (o) { return o.type === "Persembahan bulanan"; })[0] || {}).amount || 0) + '</b></div></div><div class="stat"><span class="ib tone-green">' + ic("building", 20) + "</span><div><span>Pembangunan</span><b>" + rp(sumType(offs, "Pembangunan gedung")) + "</b></div></div></div>" +
        (commit ? '<div class="goal"><div class="row-between"><b>Komitmen tahun ' + year + '</b><b class="link">' + pct + '%</b></div><div class="bar"><i style="width:' + pct + '%"></i></div><span class="small muted">' + rp(paidC) + " dari target " + rp(commit) + "</span></div>" : "")
        : empty("wallet", "Belum ada persembahan tercatat.", '<a class="btn btn-secondary btn-sm" href="#/persembahan">Beri persembahan</a>')) + "</div>" +
      '<div class="card"><div class="card-head"><h2>Ulang tahun minggu ini</h2></div>' + (bdays.length ? bdays.slice(0, 4).map(function (b) { var liked = DB.liked[b.m.id]; return '<div class="person"><span class="avatar sm ' + toneFor(b.m.name) + '">' + initials(b.m.name) + '</span><div class="grow"><b>' + esc(b.m.name) + "</b><span>Ulang tahun · " + (b.n === 0 ? "hari ini" : b.n === 1 ? "besok" : fmtShort(b.d)) + '</span></div><button class="icon-btn heart' + (liked ? " on" : "") + '" data-like="' + b.m.id + '" aria-pressed="' + !!liked + '" aria-label="Kirim ucapan untuk ' + esc(b.m.name) + '">' + ic("heart", 18) + "</button></div>"; }).join("") : empty("gift", "Tidak ada yang berulang tahun minggu ini.")) + "</div></section>";
    html += '<section class="card"><div class="card-head"><h2>Acara mendatang</h2><a href="#/acara">Kalender ' + ic("chev", 16) + "</a></div>" + (ups.length ? '<div class="ev-list">' + ups.map(function (e) { return evRow(e); }).join("") + "</div>" : empty("calendar", "Belum ada acara." + (isAdmin() ? " Tambahkan ibadah atau kegiatan agar jemaat bisa melihat jadwalnya." : ""), isAdmin() ? '<a class="btn btn-secondary btn-sm" href="#/acara?baru=1">' + ic("plus", 16) + "Tambah acara</a>" : "")) + "</section>";
    v.innerHTML = html;
    bindAnn(v); bindRsvp(v);
    $$("[data-like]", v).forEach(function (b) { b.addEventListener("click", function () { var id = b.getAttribute("data-like"), m = DB.members.filter(function (x) { return x.id === id; })[0]; DB.liked[id] = !DB.liked[id]; saveDB(); b.classList.toggle("on", DB.liked[id]); b.setAttribute("aria-pressed", DB.liked[id]); if (DB.liked[id]) toast("Ucapan selamat terkirim untuk " + m.name + "."); }); });
  }

  // ---------- RENUNGAN ----------
  function vDevos(v, id) {
    var list = DB.devos, td = devoToday(list);
    if (id) {
      var d = list.filter(function (x) { return x.id === id; })[0]; if (!d) { location.hash = "#/renungan"; return; }
      var notes = store.get("ic_note_" + USER.id + "_" + d.id, "");
      v.innerHTML = '<article class="article"><a class="crumb" href="#/renungan">' + ic("back", 16) + 'Semua renungan</a><span class="badge blue" style="align-self:flex-start">' + (d === td ? "Renungan hari ini" : "Renungan") + "</span><h1>" + esc(d.title) + '</h1><p class="verse">' + esc(d.ref) + '</p><div class="body">' + d.body.map(function (x) { return "<p>" + esc(x) + "</p>"; }).join("") + '</div><div class="card"><div class="card-head"><h2>Refleksi pribadi</h2><span class="small muted" id="saved"></span></div><p class="muted">' + esc(d.q) + '</p><div class="field"><div class="control"><textarea id="note" placeholder="Tulis catatan Anda. Hanya Anda yang bisa melihatnya.">' + esc(notes) + '</textarea></div></div><button class="btn btn-primary" id="save-note" style="align-self:flex-start">Simpan catatan</button></div></article>';
      $("#save-note").addEventListener("click", function () { store.set("ic_note_" + USER.id + "_" + d.id, $("#note").value); $("#saved").textContent = "Tersimpan " + new Date().toTimeString().slice(0, 5); toast("Catatan tersimpan."); });
      return;
    }
    var rest = list.filter(function (x) { return x !== td; });
    v.innerHTML = '<div class="page-head"><div><h1>Renungan</h1><p>Bacaan harian untuk jemaat ' + esc(DB.church.name) + ".</p></div></div>" +
      '<div class="devo-list"><a class="devo today" href="#/renungan/' + td.id + '"><span class="d">HARI INI · ' + fmtLong(today()).toUpperCase() + "</span><h3>" + esc(td.title) + '</h3><span class="ref">' + esc(td.ref) + "</span><p>" + esc(td.body[0]) + "</p></a>" +
      rest.map(function (x, i) { return '<a class="devo" href="#/renungan/' + x.id + '"><span class="d">' + fmtLong(addDays(today(), -(i + 1))) + "</span><h3>" + esc(x.title) + '</h3><span class="ref">' + esc(x.ref) + "</span><p>" + esc(x.body[0]) + "</p></a>"; }).join("") + "</div>";
  }

  // ---------- PENGUMUMAN ----------
  function vAnn(v, _, qs) {
    v.innerHTML = '<div class="page-head"><div><h1>Pengumuman</h1><p>' + DB.ann.length + " pengumuman aktif.</p></div>" + (isAdmin() ? '<button class="btn btn-primary" id="new-ann">' + ic("plus", 18) + "Buat pengumuman</button>" : "") + "</div>" +
      (DB.ann.length ? '<div class="ann-grid" style="flex-wrap:wrap">' + DB.ann.map(annCard).join("") + "</div>" : '<div class="card">' + empty("megaphone", "Belum ada pengumuman.") + "</div>");
    bindAnn(v);
    var b = $("#new-ann", v); if (b) b.addEventListener("click", annForm);
    if (qs.baru && isAdmin()) { annForm(); history.replaceState(null, "", "#/pengumuman"); }
  }
  function annForm() {
    modal({ title: "Buat pengumuman", body: '<form id="f-ann" novalidate class="modal-body" style="padding:0">' + field("an-title", "Judul", { ph: "Contoh: Ibadah Malam Natal", rules: "required|min:5" }) + field("an-tag", "Kategori", { select: ["IBADAH", "PEMUDA", "DIAKONIA", "SEKOLAH MINGGU", "UMUM"] }) + field("an-when", "Waktu / keterangan singkat", { ph: "Contoh: Kamis, 24 Desember · 19.00", rules: "required" }) + field("an-body", "Isi pengumuman", { area: true, ph: "Tulis detail yang perlu diketahui jemaat.", rules: "required|min:10" }) + '<label class="check"><input type="checkbox" id="an-notif" checked> Kirim notifikasi ke seluruh jemaat</label></form>',
      foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="pub">Terbitkan</button>',
      onOpen: function (m) { var f = $("#f-ann", m); liveClear(f); var submit = function (e) { if (e) e.preventDefault(); if (!validate(f)) return; var a = { id: uid(), tag: $("#an-tag", m).value, title: $("#an-title", m).value.trim(), when: $("#an-when", m).value.trim(), body: $("#an-body", m).value.trim(), at: iso(today()) }; DB.ann.unshift(a); saveDB(); if ($("#an-notif", m).checked) notify("Pengumuman baru: " + a.title, a.when, "#/pengumuman"); closeModal(); toast("Pengumuman diterbitkan."); route(); }; f.addEventListener("submit", submit); $("#pub", m).addEventListener("click", submit); } });
  }

  // ---------- ACARA ----------
  var evTab = "next";
  function vEvents(v, _, qs) {
    var t = iso(today()), list = evTab === "next" ? upcoming() : DB.events.filter(function (e) { return e.date < t; }).sort(function (a, b) { return a.date < b.date ? 1 : -1; });
    var mine = upcoming().filter(function (e) { return DB.rsvp[e.id]; }).length;
    v.innerHTML = '<div class="page-head"><div><h1>Acara</h1><p>' + (mine ? "Anda ikut " + mine + " acara mendatang." : "Tekan Ikut agar panitia tahu Anda hadir.") + "</p></div>" + (isAdmin() ? '<button class="btn btn-primary" id="new-ev">' + ic("plus", 18) + "Tambah acara</button>" : "") + "</div>" +
      '<div class="tabs" role="tablist"><button role="tab" data-tab="next" class="' + (evTab === "next" ? "on" : "") + '">Mendatang</button><button role="tab" data-tab="past" class="' + (evTab === "past" ? "on" : "") + '">Sudah lewat</button></div>' +
      '<div class="card">' + (list.length ? '<div class="ev-list">' + list.map(function (e) { return evRow(e, { full: true, past: evTab === "past" }); }).join("") + "</div>" : empty("calendar", evTab === "next" ? "Belum ada acara mendatang." : "Belum ada acara yang lewat.")) + "</div>";
    $$("[data-tab]", v).forEach(function (b) { b.addEventListener("click", function () { evTab = b.getAttribute("data-tab"); route(); }); });
    bindRsvp(v);
    var b = $("#new-ev", v); if (b) b.addEventListener("click", evForm);
    if (qs.baru && isAdmin()) { evForm(); history.replaceState(null, "", "#/acara"); }
  }
  function evForm() {
    modal({ title: "Tambah acara", body: '<form id="f-ev" novalidate class="modal-body" style="padding:0">' + field("ev-title", "Nama acara", { ph: "Contoh: Persekutuan Doa", rules: "required|min:4" }) + '<div class="row-between" style="align-items:flex-start">' + field("ev-date", "Tanggal", { type: "date", rules: "required", value: iso(addDays(today(), 7)), attrs: ' min="' + iso(today()) + '"' }) + field("ev-time", "Jam", { type: "time", rules: "required", value: "19:00" }) + "</div>" + field("ev-place", "Tempat", { icon: "pin", ph: "Contoh: Ruang Serbaguna", rules: "required" }) + field("ev-tag", "Kategori", { select: ["Ibadah", "Doa", "Pemuda", "Diakonia", "Musik", "Umum"] }) + "</form>",
      foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="save-ev">Simpan acara</button>',
      onOpen: function (m) { var f = $("#f-ev", m); liveClear(f); var submit = function (e) { if (e) e.preventDefault(); if (!validate(f)) return; var x = { id: uid(), title: $("#ev-title", m).value.trim(), date: $("#ev-date", m).value, time: $("#ev-time", m).value.replace(":", "."), place: $("#ev-place", m).value.trim(), tag: $("#ev-tag", m).value, going: 0 }; DB.events.push(x); saveDB(); notify("Acara baru: " + x.title, fmtShort(x.date) + " · " + x.place, "#/acara"); closeModal(); evTab = "next"; toast("Acara ditambahkan."); route(); }; f.addEventListener("submit", submit); $("#save-ev", m).addEventListener("click", submit); } });
  }

  // ---------- PERSEMBAHAN ----------
  var GIVE = { type: "Persembahan bulanan", amount: 0, method: "QRIS" };
  function vGive(v) {
    var year = today().getFullYear(), types = ["Persembahan bulanan", "Pembangunan gedung", "Komitmen " + year, "Diakonia"], offs = myOfferings();
    if (types.indexOf(GIVE.type) < 0) GIVE.type = types[0];
    var thisYear = offs.filter(function (o) { return o.date.slice(0, 4) === String(year) && o.status === "Berhasil"; }).reduce(function (s, o) { return s + o.amount; }, 0);
    v.innerHTML = '<div class="page-head"><div><h1>Persembahan</h1><p>Total tahun ' + year + ": <b>" + rp(thisYear) + "</b></p></div></div>" +
      '<div class="give"><form class="card" id="f-give" novalidate><div class="card-head"><h2>Beri persembahan</h2></div>' +
      '<div class="field"><span class="label">Jenis persembahan</span><div class="chips" id="types">' + types.map(function (t) { return '<button type="button" class="chip' + (t === GIVE.type ? " on" : "") + '" data-type="' + esc(t) + '">' + esc(t) + "</button>"; }).join("") + "</div></div>" +
      field("amt", "Nominal", { prefix: "Rp", ph: "0", rules: "minnum:10000", value: GIVE.amount ? String(GIVE.amount).replace(/\B(?=(\d{3})+(?!\d))/g, ".") : "", attrs: ' inputmode="numeric" autocomplete="off"', hint: "Minimal Rp10.000." }) +
      '<div class="chips" id="quick">' + [50000, 100000, 250000, 500000, 1000000].map(function (n) { return '<button type="button" class="chip" data-amt="' + n + '">' + rp(n) + "</button>"; }).join("") + "</div>" +
      field("note", "Catatan", { optional: true, ph: "Contoh: ucapan syukur ulang tahun" }) +
      '<div class="field"><span class="label">Metode pembayaran</span><div class="methods">' + [["QRIS", "Scan dari aplikasi bank atau e-wallet apa pun"], ["Transfer VA", "Virtual Account BCA, BNI, BRI, Mandiri"], ["E-wallet", "GoPay, OVO, DANA, ShopeePay"]].map(function (m) { return '<label class="method"><input type="radio" name="method" value="' + m[0] + '"' + (GIVE.method === m[0] ? " checked" : "") + '><span><b>' + m[0] + "</b><span>" + m[1] + "</span></span></label>"; }).join("") + "</div></div></form>" +
      '<aside class="card give-sum"><div class="card-head"><h2>Ringkasan</h2></div><div class="sum-row"><span class="muted">Jenis</span><b id="s-type"></b></div><div class="sum-row"><span class="muted">Metode</span><b id="s-method"></b></div><div class="sum-row tot"><span>Total</span><span id="s-total"></span></div><button class="btn btn-primary btn-lg btn-block" id="pay">Lanjut bayar</button><p class="sim">Prototipe: pembayaran disimulasikan, tidak ada uang yang ditarik.</p></aside></div>' +
      '<section class="card"><div class="card-head"><h2>Riwayat persembahan</h2><div class="field" style="min-width:200px"><div class="control"><select id="flt" aria-label="Filter jenis"><option value="">Semua jenis</option>' + types.map(function (t) { return "<option>" + esc(t) + "</option>"; }).join("") + '</select></div></div></div><div id="hist"></div></section>';
    var amt = $("#amt"), f = $("#f-give");
    liveClear(f);
    function sum() { $("#s-type").textContent = GIVE.type; $("#s-method").textContent = GIVE.method; $("#s-total").textContent = rp(GIVE.amount); $$("#quick .chip").forEach(function (c) { c.classList.toggle("on", +c.getAttribute("data-amt") === GIVE.amount); }); }
    amt.addEventListener("input", function () { var n = digits(amt.value); GIVE.amount = n; amt.value = n ? String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ".") : ""; sum(); });
    $$("#types .chip").forEach(function (c) { c.addEventListener("click", function () { GIVE.type = c.getAttribute("data-type"); $$("#types .chip").forEach(function (x) { x.classList.toggle("on", x === c); }); sum(); }); });
    $$("#quick .chip").forEach(function (c) { c.addEventListener("click", function () { GIVE.amount = +c.getAttribute("data-amt"); amt.value = String(GIVE.amount).replace(/\B(?=(\d{3})+(?!\d))/g, "."); amt.closest(".field").classList.remove("invalid"); sum(); }); });
    $$('input[name="method"]').forEach(function (r) { r.addEventListener("change", function () { GIVE.method = r.value; sum(); }); });
    function hist() {
      var fl = $("#flt").value, rows = myOfferings().filter(function (o) { return !fl || o.type === fl; });
      $("#hist").innerHTML = rows.length ? '<div class="hist-list">' + rows.map(function (o) { return '<div class="hist-item"><div><b>' + esc(o.type) + '</b><span>' + fmtShort(o.date) + " · " + esc(o.method) + '</span></div><div class="num"><b>' + rp(o.amount) + '</b><span class="badge green">' + esc(o.status) + "</span></div></div>"; }).join("") + '</div><div class="table-wrap hist-table"><table><thead><tr><th>Tanggal</th><th>Jenis</th><th class="hide-sm">Metode</th><th>Status</th><th class="num">Nominal</th></tr></thead><tbody>' + rows.map(function (o) { return "<tr><td>" + fmtDate(o.date) + "</td><td>" + esc(o.type) + (o.note ? '<br><span class="small muted">' + esc(o.note) + "</span>" : "") + '</td><td class="hide-sm">' + esc(o.method) + '</td><td><span class="badge green">' + esc(o.status) + '</span></td><td class="num"><b>' + rp(o.amount) + "</b></td></tr>"; }).join("") + "</tbody></table></div>" : empty("wallet", fl ? "Belum ada persembahan jenis ini." : "Belum ada persembahan tercatat.");
    }
    $("#flt").addEventListener("change", hist);
    $("#pay").addEventListener("click", function (e) { e.preventDefault(); if (!validate(f)) return; payFlow(); });
    f.addEventListener("submit", function (e) { e.preventDefault(); $("#pay").click(); });
    sum(); hist();
  }
  function payFlow() {
    var g = { type: GIVE.type, amount: GIVE.amount, method: GIVE.method, note: ($("#note") || {}).value || "" }, secs = 15 * 60, timer;
    var code = g.method === "QRIS" ? '<div style="display:grid;place-items:center">' + qrSvg("INCHURCH-" + g.amount + "-" + Date.now()) + "</div><p class=\"muted\" style=\"text-align:center\">Scan dengan aplikasi bank atau e-wallet.</p>"
      : g.method === "Transfer VA" ? '<p class="muted">Nomor Virtual Account (contoh):</p><div class="pay-code">8800 0123 4567 890</div><button class="btn btn-secondary btn-sm" id="copy-va" style="align-self:center">' + ic("copy", 16) + "Salin nomor</button>"
      : '<p class="muted">Lanjutkan pembayaran di aplikasi e-wallet Anda. Notifikasi pembayaran akan muncul di HP.</p>';
    modal({ title: "Selesaikan pembayaran", body: '<div class="sum-row"><span class="muted">' + esc(g.type) + '</span><span class="amount-big">' + rp(g.amount) + "</span></div>" + code + '<div class="alert alert-info">' + ic("clock", 18) + '<span>Bayar dalam <b id="cd">15:00</b>. Status berubah otomatis setelah pembayaran diterima.</span></div><p class="sim">Simulasi: tekan tombol di bawah untuk meniru pembayaran berhasil.</p>',
      foot: '<button class="btn btn-secondary" data-close>Batalkan</button><button class="btn btn-primary" id="paid">Saya sudah bayar</button>',
      onOpen: function (m) {
        timer = setInterval(function () { secs--; var el = $("#cd", m); if (!el || secs < 0) { clearInterval(timer); return; } el.textContent = Math.floor(secs / 60) + ":" + ("0" + secs % 60).slice(-2); }, 1000);
        var cv = $("#copy-va", m); if (cv) cv.addEventListener("click", function () { try { navigator.clipboard.writeText("880001234567890"); } catch (e) {} toast("Nomor VA disalin."); });
        $("#paid", m).addEventListener("click", function () {
          var b = this; b.classList.add("is-loading"); b.innerHTML = '<span class="spin"></span> Memeriksa pembayaran…';
          setTimeout(function () {
            clearInterval(timer);
            var o = { id: uid(), user: USER.id, type: g.type, amount: g.amount, date: iso(today()), method: g.method, status: "Berhasil", note: g.note };
            DB.offerings.push(o); saveDB(); notify("Persembahan diterima", g.type + " · " + rp(g.amount), "#/persembahan");
            $(".modal-body", m).innerHTML = '<div class="success-ic">' + ic("check", 30, 2.4) + '</div><h3 style="text-align:center;font-size:20px">Terima kasih, persembahan diterima</h3><p class="muted" style="text-align:center">' + esc(g.type) + " sebesar <b>" + rp(g.amount) + "</b> lewat " + esc(g.method) + " tercatat pada " + fmtLong(today()) + ".</p>";
            $(".modal-foot", m).innerHTML = '<button class="btn btn-primary btn-block" data-close>Selesai</button>';
            $("#mtitle", m).textContent = "Pembayaran berhasil";
            GIVE.amount = 0;
            m.addEventListener("click", function (e) { if (e.target.closest("[data-close]")) setTimeout(route, 0); });
          }, 1200);
        });
        m.addEventListener("click", function (e) { if (e.target === m || e.target.closest("[data-close]")) clearInterval(timer); });
      } });
  }

  // QR sederhana (pola deterministik, hanya ilustrasi)
  function qrSvg(text, size) {
    size = size || 200; var n = 25, cell = size / n, h = 2166136261, bits = [], s = "";
    for (var i = 0; i < text.length; i++) { h ^= text.charCodeAt(i); h = Math.imul(h, 16777619) >>> 0; }
    for (var k = 0; k < n * n; k++) { h ^= h << 13; h >>>= 0; h ^= h >>> 17; h ^= h << 5; h >>>= 0; bits.push(h & 1); }
    function finder(x, y) { return '<rect x="' + x * cell + '" y="' + y * cell + '" width="' + 7 * cell + '" height="' + 7 * cell + '" fill="#001f3d"/><rect x="' + (x + 1) * cell + '" y="' + (y + 1) * cell + '" width="' + 5 * cell + '" height="' + 5 * cell + '" fill="#fff"/><rect x="' + (x + 2) * cell + '" y="' + (y + 2) * cell + '" width="' + 3 * cell + '" height="' + 3 * cell + '" fill="#001f3d"/>'; }
    for (var y = 0; y < n; y++) for (var x = 0; x < n; x++) { var inF = (x < 8 && y < 8) || (x > n - 9 && y < 8) || (x < 8 && y > n - 9); if (!inF && bits[y * n + x]) s += '<rect x="' + x * cell + '" y="' + y * cell + '" width="' + cell + '" height="' + cell + '"/>'; }
    return '<svg class="qr" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + size + " " + size + '" width="' + size + '" height="' + size + '" role="img" aria-label="Kode QR (contoh)"><rect width="100%" height="100%" fill="#fff"/><g fill="#001f3d">' + s + "</g>" + finder(0, 0) + finder(n - 7, 0) + finder(0, n - 7) + "</svg>";
  }

  // ---------- JEMAAT ----------
  var MEMQ = { q: "", status: "", page: 1 };
  // Profil jemaat (data contoh untuk rekaman video; dihitung tetap dari nama supaya selalu sama)
  var FAM = {
    "Santoso Elimsa": [["Lina Elimsa", "Istri"], ["Kevin Elimsa", "Anak"], ["Clara Elimsa", "Anak"]],
    "Maria Lestari": [["Andreas Lestari", "Suami"], ["Nathan Lestari", "Anak"]],
    "Hasan Wibowo": [["Dorkas Wibowo", "Istri"], ["Yosua Wibowo", "Anak"]],
    "Dorkas Wibowo": [["Hasan Wibowo", "Suami"], ["Yosua Wibowo", "Anak"]],
    "Yohanes Kristanto": [["Ruth Kristanti", "Adik"]],
    "Ruth Kristanti": [["Yohanes Kristanto", "Kakak"]],
    "Lidia Ananta": [["Benny Ananta", "Suami"], ["Sarah Ananta", "Anak"]],
    "Esther Gunawan": [["Robert Gunawan", "Suami"]]
  };
  var CELLS = [["Sel Efrata", "Bpk. Hasan Wibowo", "Selasa, 19.00"], ["Sel Betania", "Ibu Lidia Ananta", "Rabu, 19.00"], ["Sel Getsemani", "Bpk. Samuel Hartono", "Kamis, 19.30"], ["Sel Kana", "Ibu Esther Gunawan", "Jumat, 18.30"]];
  function hashOf(s) { var h = 0; for (var i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
  function nextSunday(d, k) { var x = new Date(d); x.setDate(x.getDate() + ((7 - x.getDay()) % 7 || 7) + 7 * k); return x; }
  function lastSunday(d, k) { var x = new Date(d); x.setDate(x.getDate() - (x.getDay() || 7) - 7 * k); return x; }
  function vMemberDetail(v, id) {
    var m = DB.members.filter(function (x) { return x.id === id; })[0];
    if (!m) { v.innerHTML = '<div class="card">' + empty("users", "Data jemaat tidak ditemukan.", '<a class="btn btn-secondary btn-sm" href="#/jemaat">Kembali ke daftar</a>') + "</div>"; return; }
    var h = hashOf(m.name), blood = ["A", "B", "O", "AB", "O", "A"][h % 6] + (h % 7 === 0 ? "-" : "+");
    var fam = FAM[m.name] || [], cell = CELLS[h % CELLS.length];
    var roles = m.group && m.group !== "-" ? [[m.group, "Ibadah Umum 1 · 07.00"], [m.group, "Ibadah Umum 2 · 10.00"], ["Penyambut tamu", "Ibadah Umum 1 · 06.45"]] : [];
    var att = []; for (var k = 7; k >= 0; k--) att.push({ d: lastSunday(today(), k), on: ((h >> k) & 7) !== 0 });
    var hadir = att.filter(function (a) { return a.on; }).length;
    var row = function (l, val) { return '<div class="sum-row"><span class="muted">' + l + "</span><b>" + val + "</b></div>"; };
    v.innerHTML = '<div class="page-head"><div><a class="link small" href="#/jemaat" style="display:inline-flex;align-items:center;gap:4px">' + ic("back", 14) + 'Daftar jemaat</a><h1 style="display:flex;align-items:center;gap:12px;margin-top:6px"><span class="avatar ' + toneFor(m.name) + '">' + initials(m.name) + "</span>" + esc(m.name) + '</h1><p><span class="badge ' + (m.status === "Jemaat" ? "blue" : "amber") + '">' + esc(m.status) + "</span> · " + esc(DB.church.name) + "</p></div></div>" +
      '<div class="grid-2" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px">' +
      '<section class="card"><div class="card-head"><h2>Profil pribadi</h2></div>' + row("No. HP", esc(m.phone)) + row("Tanggal lahir", m.birth ? fmtDate(m.birth) : "-") + row("Golongan darah", blood) + row("Bergabung sejak", m.joined ? fmtDate(m.joined) : "-") + row("Komisi / pelayanan", esc(m.group || "-")) + "</section>" +
      '<section class="card"><div class="card-head"><h2>Keluarga</h2></div>' + (fam.length ? fam.map(function (f) { return row(esc(f[1]), esc(f[0])); }).join("") : '<p class="muted">Belum ada anggota keluarga yang ditautkan.</p>') + "</section>" +
      '<section class="card"><div class="card-head"><h2>Kelompok sel</h2></div>' + row("Kelompok", cell[0]) + row("Pemimpin", cell[1]) + row("Jadwal", cell[2]) + "</section>" +
      '<section class="card" style="grid-column:1/-1"><div class="card-head"><h2>Jadwal pelayanan</h2></div>' + (roles.length ? roles.map(function (r, i) { return row(fmtLong(nextSunday(today(), i)), esc(r[0]) + ' <span class="muted" style="font-weight:400">· ' + r[1] + "</span>"); }).join("") : '<p class="muted">Belum ada jadwal pelayanan.</p>') + "</section>" +
      '<section class="card" style="grid-column:1/-1"><div class="card-head"><h2>Riwayat kehadiran</h2><span class="muted small">' + hadir + " dari 8 Minggu terakhir</span></div>" +
      '<div style="display:flex;gap:8px;flex-wrap:wrap">' + att.map(function (a) { return '<div style="flex:1;min-width:64px;text-align:center;padding:10px 6px;border-radius:10px;border:1px solid ' + (a.on ? "var(--blue-200,#bcd3f5)" : "var(--line,#e5e7eb)") + ";background:" + (a.on ? "var(--blue-50,#eef4fd)" : "transparent") + '"><div class="small muted">' + a.d.getDate() + " " + BLN[a.d.getMonth()].slice(0, 3) + '</div><b style="font-size:13px">' + (a.on ? "Hadir" : "—") + "</b></div>"; }).join("") + "</div></section>" +
      '<section class="card" style="grid-column:1/-1"><div class="card-head"><h2>Untuk ' + esc(m.name.split(" ")[0]) + ' minggu ini</h2></div>' + row("Renungan hari ini", esc(devoToday(DB.devos || DEVOS).title)) + row("Berita terbaru", esc((DB.ann[0] || { title: "-" }).title)) + "</section></div>";
  }
  function vMembers(v, _, qs) {
    if (_) { vMemberDetail(v, _); return; }
    if (qs.q != null) { MEMQ.q = qs.q; MEMQ.page = 1; }
    v.innerHTML = '<div class="page-head"><div><h1>Jemaat</h1><p id="mcount"></p></div><div class="toolbar"><button class="btn btn-secondary" id="export">' + ic("download", 18) + 'Ekspor CSV</button><button class="btn btn-primary" id="add-m">' + ic("plus", 18) + "Tambah jemaat</button></div></div>" +
      '<div class="toolbar"><div class="search"><div class="control">' + ic("search", 18) + '<input id="mq" type="search" placeholder="Cari nama atau komisi" value="' + esc(MEMQ.q) + '" aria-label="Cari jemaat"></div></div><div class="tabs" role="tablist">' + ["", "Jemaat", "Simpatisan"].map(function (s) { return '<button data-st="' + s + '" class="' + (MEMQ.status === s ? "on" : "") + '">' + (s || "Semua") + "</button>"; }).join("") + '</div></div><div id="mtable"></div>';
    var per = 8;
    function draw() {
      var q = MEMQ.q.toLowerCase(), rows = DB.members.filter(function (m) { return (!MEMQ.status || m.status === MEMQ.status) && (!q || (m.name + " " + m.group + " " + m.phone).toLowerCase().indexOf(q) > -1); }).sort(function (a, b) { return a.name.localeCompare(b.name); });
      var pages = Math.max(1, Math.ceil(rows.length / per)); MEMQ.page = Math.min(MEMQ.page, pages);
      $("#mcount").textContent = DB.members.length + " orang tercatat" + (DB.church.membersCount ? " · kuota paket " + DB.church.quota + " jemaat aktif" : "") + ".";
      if (!DB.members.length) { $("#mtable").innerHTML = '<div class="card">' + empty("users", "Belum ada data jemaat. Tambahkan satu per satu atau impor dari Excel.", '<div class="toolbar" style="justify-content:center"><button class="btn btn-secondary btn-sm" id="imp">' + ic("download", 16) + 'Impor contoh data</button><button class="btn btn-primary btn-sm" id="add-m2">' + ic("plus", 16) + "Tambah jemaat</button></div>") + "</div>"; $("#add-m2").addEventListener("click", memForm); $("#imp").addEventListener("click", importDemo); return; }
      var slice = rows.slice((MEMQ.page - 1) * per, MEMQ.page * per);
      $("#mtable").innerHTML = rows.length ? '<div class="table-wrap"><table><thead><tr><th>Nama</th><th class="hide-sm">No. HP</th><th>Status</th><th class="hide-sm">Komisi / pelayanan</th><th class="hide-sm">Ulang tahun</th><th></th></tr></thead><tbody>' + slice.map(function (m) { var b = m.birth ? parse(m.birth) : null; return '<tr><td><div class="person"><span class="avatar sm ' + toneFor(m.name) + '">' + initials(m.name) + "</span><a class=\"link\" href=\"#/jemaat/" + esc(m.id) + "\"><b>" + esc(m.name) + '</b></a></div></td><td class="hide-sm">' + esc(m.phone) + '</td><td><span class="badge ' + (m.status === "Jemaat" ? "blue" : "amber") + '">' + esc(m.status) + '</span></td><td class="hide-sm">' + esc(m.group) + '</td><td class="hide-sm">' + (b ? b.getDate() + " " + BLN[b.getMonth()] : "-") + '</td><td class="num"><button class="icon-btn" data-del="' + m.id + '" aria-label="Hapus ' + esc(m.name) + '">' + ic("trash", 16) + "</button></td></tr>"; }).join("") + '</tbody></table></div><div class="pager"><span>Menampilkan ' + ((MEMQ.page - 1) * per + 1) + "–" + Math.min(MEMQ.page * per, rows.length) + " dari " + rows.length + '</span><div class="toolbar"><button class="btn btn-secondary btn-sm" id="prev"' + (MEMQ.page <= 1 ? " disabled" : "") + '>Sebelumnya</button><button class="btn btn-secondary btn-sm" id="next"' + (MEMQ.page >= pages ? " disabled" : "") + ">Berikutnya</button></div></div>"
        : '<div class="card">' + empty("search", 'Tidak ada jemaat yang cocok dengan "<b>' + esc(MEMQ.q) + '</b>".') + "</div>";
      var p = $("#prev"), n = $("#next"); if (p) { p.addEventListener("click", function () { MEMQ.page--; draw(); }); n.addEventListener("click", function () { MEMQ.page++; draw(); }); }
      $$("[data-del]").forEach(function (b) { b.addEventListener("click", function () { var m = DB.members.filter(function (x) { return x.id === b.getAttribute("data-del"); })[0]; modal({ title: "Hapus data jemaat?", body: "<p>Data <b>" + esc(m.name) + '</b> akan dihapus dari daftar jemaat. Tindakan ini tidak bisa dibatalkan.</p>', foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-danger" id="yes-del">' + ic("trash", 16) + "Hapus</button>", onOpen: function (md) { $("#yes-del", md).addEventListener("click", function () { DB.members = DB.members.filter(function (x) { return x !== m; }); saveDB(); closeModal(); toast(m.name + " dihapus."); draw(); }); } }); }); });
    }
    $("#mq").addEventListener("input", function () { MEMQ.q = this.value; MEMQ.page = 1; draw(); });
    $$("[data-st]", v).forEach(function (b) { b.addEventListener("click", function () { MEMQ.status = b.getAttribute("data-st"); MEMQ.page = 1; $$("[data-st]", v).forEach(function (x) { x.classList.toggle("on", x === b); }); draw(); }); });
    $("#add-m").addEventListener("click", memForm);
    $("#export").addEventListener("click", function () {
      if (!DB.members.length) { toast("Belum ada data untuk diekspor."); return; }
      var csv = "﻿Nama,No. HP,Status,Komisi,Tanggal lahir\n" + DB.members.map(function (m) { return [m.name, m.phone, m.status, m.group, m.birth].map(function (c) { c = String(c || ""); if (/^[=+\-@]/.test(c)) c = "'" + c; return '"' + c.replace(/"/g, '""') + '"'; }).join(","); }).join("\n");
      var a = document.createElement("a"); a.href = URL.createObjectURL(new Blob([csv], { type: "text/csv;charset=utf-8" })); a.download = "jemaat_" + DB.church.id + "_" + iso(today()) + ".csv"; document.body.appendChild(a); a.click(); a.remove(); toast("File CSV diunduh.");
    });
    draw();
    if (qs.baru) { memForm(); history.replaceState(null, "", "#/jemaat"); }
    function importDemo() { var s = seed("gki").members.map(function (m) { m.id = uid(); return m; }); DB.members = s; saveDB(); toast(s.length + " data jemaat diimpor."); draw(); }
    function memForm() {
      modal({ title: "Tambah jemaat", body: '<form id="f-mem" novalidate class="modal-body" style="padding:0">' + field("m-name", "Nama lengkap", { ph: "Contoh: Yohanes Kristanto", rules: "required|min:3" }) + field("m-phone", "No. HP / WhatsApp", { type: "tel", icon: "phone", ph: "0812-3456-7890", rules: "required|phone" }) + '<div class="row-between" style="align-items:flex-start">' + field("m-status", "Status", { select: ["Jemaat", "Simpatisan"] }) + field("m-birth", "Tanggal lahir", { type: "date", optional: true }) + "</div>" + field("m-group", "Komisi / pelayanan", { optional: true, ph: "Contoh: Komisi Pemuda" }) + "</form>",
        foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="save-m">Simpan</button>',
        onOpen: function (m) { var f = $("#f-mem", m); liveClear(f); var submit = function (e) { if (e) e.preventDefault(); if (!validate(f)) return; var name = $("#m-name", m).value.trim(); if (DB.members.some(function (x) { return x.name.toLowerCase() === name.toLowerCase(); })) { var fl = $("#m-name", m).closest(".field"); fl.classList.add("invalid"); $(".err", fl).textContent = "Nama ini sudah ada di daftar jemaat."; return; } DB.members.push({ id: uid(), name: name, phone: $("#m-phone", m).value.trim(), status: $("#m-status", m).value, birth: $("#m-birth", m).value, group: $("#m-group", m).value.trim() || "-", joined: iso(today()) }); saveDB(); closeModal(); toast(name + " ditambahkan."); MEMQ.q = ""; route(); }; f.addEventListener("submit", submit); $("#save-m", m).addEventListener("click", submit); } });
    }
  }

  // ---------- FORMULIR TAMU ----------
  function vGuests(v) {
    var link = "https://integrated.church/tamu/" + DB.church.id + "-" + DB.church.name.toLowerCase().replace(/[^a-z0-9]+/g, "-");
    var open = DB.guests.filter(function (g) { return !g.contacted; }).length;
    v.innerHTML = '<div class="page-head"><div><h1>Formulir tamu</h1><p>Tamu mengisi data sendiri lewat scan QR, tanpa login.</p></div></div>' +
      '<section class="card"><div class="qr-wrap">' + qrSvg(link) + '<div style="flex:1;min-width:240px;display:flex;flex-direction:column;gap:12px"><h2 style="font-size:18px">QR untuk pintu masuk</h2><p class="muted">Cetak dan pasang di meja penyambut. Data tamu langsung masuk ke daftar di bawah.</p><div class="copy"><div class="control"><input id="link" value="' + esc(link) + '" readonly aria-label="Tautan formulir tamu"></div><button class="btn btn-secondary" id="copy">' + ic("copy", 16) + 'Salin</button></div><div class="toolbar"><button class="btn btn-primary" id="dl">' + ic("download", 18) + 'Unduh QR</button><button class="btn btn-secondary" id="sim">' + ic("plus", 18) + "Simulasikan tamu mengisi</button></div></div></div></section>" +
      '<section class="card"><div class="card-head"><h2>Tamu terbaru</h2><span class="badge ' + (open ? "amber" : "green") + '">' + (open ? open + " perlu dihubungi" : "Semua sudah dihubungi") + "</span></div>" +
      (DB.guests.length ? DB.guests.map(function (g) { return '<div class="person" style="padding:10px 0;border-top:1px solid var(--line-soft)"><span class="avatar sm ' + toneFor(g.name) + '">' + initials(g.name) + '</span><div class="grow"><b>' + esc(g.name) + "</b><span>" + esc(g.note) + " · " + fmtShort(g.at) + " · " + esc(g.phone) + '</span></div><button class="btn btn-sm ' + (g.contacted ? "btn-secondary" : "btn-primary") + '" data-g="' + g.id + '">' + (g.contacted ? ic("check", 16, 2.4) + "Sudah dihubungi" : "Tandai dihubungi") + "</button></div>"; }).join("") : empty("qr", "Belum ada tamu yang mengisi formulir.")) + "</section>";
    function mark() { if (!DB.steps.qr) { DB.steps.qr = true; saveDB(); } }
    $("#copy").addEventListener("click", function () { var i = $("#link"); i.select(); try { navigator.clipboard.writeText(i.value); } catch (e) { try { document.execCommand("copy"); } catch (x) {} } mark(); toast("Tautan formulir disalin."); });
    $("#dl").addEventListener("click", function () { var a = document.createElement("a"); a.href = URL.createObjectURL(new Blob([qrSvg(link, 600).replace('class="qr" ', "")], { type: "image/svg+xml" })); a.download = "qr-formulir-tamu.svg"; document.body.appendChild(a); a.click(); a.remove(); mark(); toast("QR diunduh."); });
    $("#sim").addEventListener("click", function () { var names = ["Andreas Liem", "Clara Wijaya", "Benny & Sari", "Kezia Putri", "Michael Hartanto"], n = names[Math.floor(Math.random() * names.length)]; DB.guests.unshift({ id: uid(), name: n, phone: "0812-" + (1000 + Math.floor(Math.random() * 8999)) + "-" + (1000 + Math.floor(Math.random() * 8999)), at: iso(today()), note: "Ibadah Umum 1", contacted: false }); mark(); saveDB(); notify("Tamu baru: " + n, "Mengisi formulir tamu hari ini.", "#/formulir-tamu"); toast(n + " mengisi formulir tamu."); route(); });
    $$("[data-g]", v).forEach(function (b) { b.addEventListener("click", function () { var g = DB.guests.filter(function (x) { return x.id === b.getAttribute("data-g"); })[0]; g.contacted = !g.contacted; saveDB(); route(); }); });
  }

  // ---------- LANGGANAN ----------
  function vBilling(v) {
    var sub = subInfo(), tr = sub.tr, inv = sub.inv, cur = planOf(DB.church.plan);
    var active = DB.church.membersCount || DB.members.length;
    var invCard = function (paid) {
      return '<section class="card"><div class="row-between"><div><span class="small muted">Invoice</span><h2 style="font-size:20px">' + esc(inv.no) + '</h2></div>' + (paid ? '<span class="badge green">' + ic("check", 14, 2.4) + 'Lunas</span>' : '<span class="badge red">Belum dibayar</span>') + '</div>' +
        '<div class="sum-row"><span class="muted">Paket ' + inv.plan[1] + ' (' + inv.plan[3] + ')</span><b>' + rp(inv.plan[2]) + '</b></div>' +
        '<div class="sum-row"><span class="muted">Periode pemakaian</span><b>' + fmtDate(inv.from) + ' – ' + fmtDate(inv.to) + '</b></div>' +
        '<div class="sum-row"><span class="muted">Jemaat aktif</span><b>' + active + ' orang</b></div>' +
        '<div class="sum-row"><span class="muted">Jatuh tempo</span><b>' + fmtDate(inv.due) + '</b></div>' +
        '<div class="sum-row tot"><span>Total</span><span>' + rp(inv.plan[2]) + '</span></div>' +
        (paid ? '<p class="small muted">Dibayar ' + fmtLong(sub.last.at) + ' lewat ' + esc(sub.last.method) + '. Kuitansi dikirim ke ' + esc(USER.email) + '.</p>' : '<p class="small muted">Pakai dulu, bayar belakangan: invoice ini untuk 1 bulan langganan yang sudah dipakai selama masa bebas pakai 60 hari.</p>') + '</section>';
    };
    var html = '<div class="page-head"><div><h1>Langganan & Tagihan</h1><p>' + esc(DB.church.name) + "</p></div></div>";
    if (sub.status === "blocked") {
      html += '<section class="card" style="border-color:#f3c2c2;background:var(--red-50)"><div style="display:flex;gap:14px;align-items:flex-start"><span class="ib tone-red">' + ic("lock", 20) + '</span><div class="grow"><h2 style="font-size:22px;margin:0 0 6px">Masa bebas pakai 60 hari sudah berakhir</h2><p style="margin:0">Akses ' + esc(DB.church.name) + ' dijeda sejak ' + fmtLong(sub.since) + ' karena tagihan bulan pertama belum dibayar. <b>Data jemaat Anda tetap aman.</b> Semua fitur terbuka lagi begitu pembayaran diterima.</p></div></div></section>' +
        invCard(false) +
        '<section class="card"><div class="card-head"><h2>Bayar sekarang</h2></div><div class="methods">' + [["QRIS", "Scan dari aplikasi bank atau e-wallet apa pun"], ["Transfer VA", "Virtual Account BCA, BNI, BRI, Mandiri"], ["E-wallet", "GoPay, OVO, DANA, ShopeePay"]].map(function (m, i) { return '<label class="method"><input type="radio" name="smethod" value="' + m[0] + '"' + (i === 0 ? " checked" : "") + '><span><b>' + m[0] + "</b><span>" + m[1] + "</span></span></label>"; }).join("") + '</div><button class="btn btn-primary btn-lg btn-block" id="pay-sub" style="margin-top:14px">Bayar ' + rp(inv.plan[2]) + '</button><p class="small muted" style="text-align:center">Pembayaran diproses oleh Midtrans. Akses terbuka otomatis setelah pembayaran terverifikasi.</p><p class="sim">Prototipe: pembayaran disimulasikan, tidak ada uang yang ditarik.</p></section>' +
        '<p class="small muted">Ingin ganti paket? Bisa setelah pembayaran; paket baru berlaku mulai periode berikutnya.</p>';
      v.innerHTML = html;
      $("#pay-sub").addEventListener("click", function () { var m = $('input[name="smethod"]:checked', v); paySubFlow(inv, m ? m.value : "QRIS"); });
      return;
    }
    if (sub.status === "active") {
      html += '<section class="card"><div class="row-between"><div><span class="small muted">Paket aktif</span><h2 style="font-size:26px">' + cur[1] + '</h2></div><span class="badge green">' + ic("check", 14, 2.4) + 'Aktif</span></div><p>Semua fitur terbuka. Tagihan berikutnya terbit <b>' + fmtDate(sub.next) + '</b> untuk pemakaian ' + fmtDate(inv.to) + ' – ' + fmtDate(sub.next) + ' (' + rp(cur[2]) + ').</p></section>' + invCard(true);
    } else {
      html += '<section class="card"><div class="row-between"><div><span class="small muted">Paket setelah masa bebas pakai</span><h2 style="font-size:26px">' + cur[1] + '</h2></div><span class="badge blue">Bebas pakai 60 hari</span></div><p>Sisa: <b>' + tr.left + " hari</b> (sampai " + fmtDate(tr.end) + '). Selama masa ini semua fitur terbuka tanpa biaya di muka.</p><div class="bar"><i style="width:' + (tr.day / TRIAL * 100) + '%"></i></div><span class="small muted">Hari ke-' + tr.day + " dari " + TRIAL + "</span></section>" +
        '<section class="card"><div class="card-head"><h2>Tagihan pertama</h2></div><div class="sum-row"><span class="muted">Paket ' + cur[1] + ' (' + cur[3] + ')</span><b>' + rp(cur[2]) + '</b></div><div class="sum-row"><span class="muted">Untuk pemakaian</span><b>' + fmtDate(inv.from) + ' – ' + fmtDate(inv.to) + '</b></div><div class="sum-row tot"><span>Total</span><span>' + rp(cur[2]) + '</span></div><p class="small muted">Invoice terbit dan jatuh tempo ' + fmtDate(tr.end) + '. Jika belum dibayar, akses dijeda mulai hari itu sampai pembayaran diterima.</p></section>' +
        '<section class="card" style="border-style:dashed"><div class="card-head"><h2>Simulasi</h2></div><p class="muted">Lihat apa yang terjadi saat masa bebas pakai 60 hari habis: akses dijeda, invoice muncul, lalu dibuka lagi setelah bayar.</p><button class="btn btn-secondary" id="sim-end" style="align-self:flex-start">' + ic("clock", 16) + 'Lompat ke hari ke-61</button></section>';
    }
    html += '<section class="card"><div class="card-head"><h2>' + (sub.status === "active" ? "Ganti paket" : "Pilih paket") + '</h2></div><div class="plan-grid">' + PLANS.map(function (p) { return '<div class="plan' + (p[0] === DB.church.plan ? " cur" : "") + '"><b>' + p[1] + '</b><span class="price">' + rp(p[2]).replace(".000", "rb") + '<span class="small muted" style="font-weight:500"> /bulan</span></span><span class="small muted">' + p[3] + "</span>" + (p[0] === DB.church.plan ? '<span class="badge green" style="align-self:flex-start;margin-top:8px">' + ic("check", 14, 2.4) + "Paket dipilih</span>" : '<button class="btn btn-secondary btn-sm" style="margin-top:8px;align-self:flex-start" data-plan="' + p[0] + '">Pilih ' + p[1] + "</button>") + "</div>"; }).join("") + '</div><p class="small muted">Semua fitur tersedia di setiap paket. Ganti paket berlaku mulai tagihan berikutnya.</p></section>';
    v.innerHTML = html;
    var se = $("#sim-end", v); if (se) se.addEventListener("click", function () { modal({ title: "Lompat ke hari ke-61?", body: '<p class="muted">Simulasi: tanggal mulai masa bebas pakai ' + esc(DB.church.name) + ' dimundurkan 60 hari, seolah masa itu sudah habis dan tagihan pertama belum dibayar.</p>', foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="ok-sim">Lompat</button>', onOpen: function (m) { $("#ok-sim", m).addEventListener("click", function () { DB.church.trialStart = iso(addDays(today(), -60)); DB.church.payments = []; notify("Masa bebas pakai berakhir", "Invoice bulan pertama terbit. Akses dijeda sampai pembayaran diterima.", "#/langganan"); closeModal(); route(); }); } }); });
    $$("[data-plan]", v).forEach(function (b) { b.addEventListener("click", function () { var p = planOf(b.getAttribute("data-plan")); modal({ title: "Ganti ke paket " + p[1] + "?", body: "<p>Paket " + p[1] + " (" + p[3] + ") seharga <b>" + rp(p[2]) + "/bulan</b> berlaku mulai tagihan berikutnya.</p>", foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="ok-plan">Pilih ' + p[1] + "</button>", onOpen: function (m) { $("#ok-plan", m).addEventListener("click", function () { DB.church.plan = p[0]; saveDB(); closeModal(); toast("Paket diganti ke " + p[1] + "."); route(); }); } }); }); });
  }

  function paySubFlow(inv, method) {
    var amount = inv.plan[2], secs = 15 * 60, timer;
    var code = method === "QRIS" ? '<div style="display:grid;place-items:center">' + qrSvg("INCHURCH-" + inv.no) + '</div><p class="muted" style="text-align:center">Scan dengan aplikasi bank atau e-wallet.</p>'
      : method === "Transfer VA" ? '<p class="muted">Nomor Virtual Account (contoh):</p><div class="pay-code">8800 0261 2020 001</div><button class="btn btn-secondary btn-sm" id="copy-va" style="align-self:center">' + ic("copy", 16) + "Salin nomor</button>"
      : '<p class="muted">Lanjutkan pembayaran di aplikasi e-wallet Anda. Notifikasi pembayaran akan muncul di HP.</p>';
    modal({ title: "Bayar tagihan inChurch", body: '<div class="sum-row"><span class="muted">' + esc(inv.no) + " · Paket " + inv.plan[1] + '</span><span class="amount-big">' + rp(amount) + "</span></div>" + code + '<div class="alert alert-info">' + ic("clock", 18) + '<span>Bayar dalam <b id="cd">15:00</b>. Akses terbuka otomatis setelah Midtrans mengonfirmasi pembayaran.</span></div><p class="sim">Simulasi: tekan tombol di bawah untuk meniru pembayaran berhasil.</p>',
      foot: '<button class="btn btn-secondary" data-close>Batalkan</button><button class="btn btn-primary" id="paid">Saya sudah bayar</button>',
      onOpen: function (m) {
        timer = setInterval(function () { secs--; var el = $("#cd", m); if (!el || secs < 0) { clearInterval(timer); return; } el.textContent = Math.floor(secs / 60) + ":" + ("0" + secs % 60).slice(-2); }, 1000);
        var cv = $("#copy-va", m); if (cv) cv.addEventListener("click", function () { try { navigator.clipboard.writeText("880002612020001"); } catch (e) {} toast("Nomor VA disalin."); });
        $("#paid", m).addEventListener("click", function () {
          var b = this; b.classList.add("is-loading"); b.innerHTML = '<span class="spin"></span> Memverifikasi pembayaran…';
          setTimeout(function () {
            clearInterval(timer);
            DB.church.payments = (DB.church.payments || []).concat([{ no: inv.no, amount: amount, method: method, at: iso(today()) }]);
            saveDB(); document.body.classList.remove("is-blocked"); notify("Pembayaran diterima", inv.no + " lunas. Akses " + DB.church.name + " dibuka kembali.", "#/langganan");
            var nx = addMonth(inv.to);
            $(".modal-body", m).innerHTML = '<div class="success-ic">' + ic("check", 30, 2.4) + '</div><h3 style="text-align:center;font-size:20px">Akses dibuka kembali</h3><p class="muted" style="text-align:center">' + esc(inv.no) + " sebesar <b>" + rp(amount) + "</b> lewat " + esc(method) + " sudah lunas. Semua fitur " + esc(DB.church.name) + " aktif lagi.</p><p class=\"muted\" style=\"text-align:center\">Tagihan berikutnya terbit " + fmtDate(nx) + ". Kuitansi dikirim ke " + esc(USER.email) + ".</p>";
            $(".modal-foot", m).innerHTML = '<button class="btn btn-primary btn-block" id="go-home">Ke Beranda</button>';
            $("#mtitle", m).textContent = "Pembayaran berhasil";
            $("#go-home", m).addEventListener("click", function () { closeModal(); location.hash = "#/beranda"; });
            m.addEventListener("click", function (e) { if (e.target === m || e.target.closest("[data-close]")) setTimeout(route, 0); });
          }, 1400);
        });
        m.addEventListener("click", function (e) { if (e.target === m || e.target.closest("[data-close]")) clearInterval(timer); });
      } });
  }

  function vPaused(v) {
    v.innerHTML = '<div class="page-head"><div><h1>Layanan sedang dijeda</h1><p>' + esc(DB.church.name) + '</p></div></div><section class="card"><div style="display:flex;gap:14px;align-items:flex-start"><span class="ib tone-amber">' + ic("lock", 20) + '</span><div class="grow"><p style="margin:0">Layanan inChurch untuk ' + esc(DB.church.name) + ' sedang dijeda sementara. Data Anda tetap aman. Silakan hubungi admin atau sekretariat gereja.</p></div></div></section>';
  }

  // ---------- AKUN ----------
  function vAccount(v) {
    v.innerHTML = '<div class="page-head"><div><h1>Akun</h1></div></div>' +
      '<section class="card"><div class="person"><span class="avatar lg">' + initials(USER.name) + '</span><div class="grow"><b style="font-size:18px">' + esc(USER.name) + "</b><span>" + esc(USER.email) + " · " + (isAdmin() ? "Admin gereja" : "Jemaat") + " · " + esc(DB.church.name) + "</span></div></div></section>" +
      '<section class="card"><div class="menu-list">' +
      [["megaphone", "Pengumuman", "#/pengumuman"], ["calendar", "Acara", "#/acara"]].concat(isAdmin() ? [["users", "Jemaat", "#/jemaat"], ["qr", "Formulir tamu", "#/formulir-tamu"], ["card", "Langganan & Tagihan", "#/langganan"]] : []).map(function (x) { return '<a href="' + x[2] + '"><span class="ib sm tone-blue">' + ic(x[0], 16) + '</span><span class="grow">' + x[1] + '</span><svg class="chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + P.chev + "</svg></a>"; }).join("") +
      [["settings", "Pengaturan", "#/pengaturan"], ["mail", "Kontak & bantuan", "#/kontak"], ["shield", "Kebijakan privasi", "#/privasi"]].map(function (x) { return '<a href="' + x[2] + '"><span class="ib sm tone-blue">' + ic(x[0], 16) + '</span><span class="grow">' + x[1] + '</span><svg class="chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + P.chev + "</svg></a>"; }).join("") +
      '<button id="chg-pw"><span class="ib sm tone-blue">' + ic("lock", 16) + '</span><span class="grow">Ganti kata sandi</span></button><button id="reset"><span class="ib sm tone-amber">' + ic("refresh", 16) + '</span><span class="grow">Atur ulang data demo</span></button><button data-logout><span class="ib sm tone-red">' + ic("logout", 16) + '</span><span class="grow">Keluar</span></button></div></section>' +
      '<p class="small muted">Prototipe inChurch · data contoh tersimpan di browser ini saja.</p>';
    $$("[data-logout]", v).forEach(function (b) { b.addEventListener("click", logout); });
    $("#reset").addEventListener("click", function () { modal({ title: "Atur ulang data demo?", body: '<p class="muted">Semua perubahan (jemaat, pengumuman, persembahan) di browser ini dikembalikan ke data contoh awal.</p>', foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="ok-reset">Atur ulang</button>', onOpen: function (m) { $("#ok-reset", m).addEventListener("click", function () { ["gki", "gkj", "gpd"].forEach(function (c) { store.del(dbKey(c)); }); DB = loadDB(USER.church); closeModal(); renderShell(); location.hash = "#/beranda"; route(); toast("Data demo dikembalikan."); }); } }); });
    $("#chg-pw").addEventListener("click", function () {
      modal({ title: "Ganti kata sandi", body: '<form id="f-pw" novalidate class="modal-body" style="padding:0">' + field("pw-old", "Kata sandi sekarang", { type: "password", icon: "lock", rules: "required" }) + field("pw-new", "Kata sandi baru", { type: "password", icon: "lock", rules: "required|min:8", hint: "Minimal 8 karakter." }) + field("pw-new2", "Ulangi kata sandi baru", { type: "password", icon: "lock", rules: "required" }) + "</form>", foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="ok-pw">Simpan</button>',
        onOpen: function (m) { var f = $("#f-pw", m); liveClear(f); var go = function (e) { if (e) e.preventDefault(); if (!validate(f)) return; var bad = function (id, msg) { var fl = $(id, m).closest(".field"); fl.classList.add("invalid"); $(".err", fl).textContent = msg; $(id, m).focus(); }; if ($("#pw-old", m).value !== DEMO_PW) return bad("#pw-old", "Kata sandi sekarang salah (akun demo: demo123)."); if ($("#pw-new", m).value !== $("#pw-new2", m).value) return bad("#pw-new2", "Kata sandi baru tidak sama."); closeModal(); toast("Kata sandi diperbarui (simulasi)."); }; f.addEventListener("submit", go); $("#ok-pw", m).addEventListener("click", go); } });
    });
  }

  // ---------- Pengaturan, Kontak, Privasi (versi sederhana) ----------
  function prefKey() { return "ic_pref_" + USER.id; }
  function getPrefs() { var d = { notif: true, devoEmail: true, visible: false, usher: true, phone: "" }; var s = store.get(prefKey(), {}); for (var k in s) d[k] = s[k]; return d; }
  function backLink() { return '<a href="#/akun" class="link small" style="display:inline-flex;align-items:center;gap:4px"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + P.back + "</svg>Akun</a>"; }
  function swRow(id, title, desc, on, disabled) {
    return '<label class="set-row' + (disabled ? " is-off" : "") + '"><span class="grow"><b>' + esc(title) + "</b>" + (desc ? "<span>" + esc(desc) + "</span>" : "") + '</span><input type="checkbox" class="switch" id="' + id + '"' + (on ? " checked" : "") + (disabled ? " disabled" : "") + "></label>";
  }
  function vSettings(v) {
    var pr = getPrefs();
    v.innerHTML = '<div class="page-head"><div>' + backLink() + "<h1>Pengaturan</h1></div></div>" +
      '<div class="narrow">' +
      '<section class="card"><h2 class="card-title">Profil</h2><div class="person"><span class="avatar lg">' + initials(USER.name) + '</span><div class="grow"><b style="font-size:17px">' + esc(USER.name) + "</b><span>" + esc(USER.email) + (pr.phone ? " · " + esc(pr.phone) : "") + '</span></div><button class="btn btn-secondary btn-sm" id="edit-prof">Ubah</button></div></section>' +
      '<section class="card"><h2 class="card-title">Notifikasi</h2>' + swRow("p-notif", "Notifikasi aplikasi", "Pengumuman, acara, dan jadwal pelayanan", pr.notif) + swRow("p-devo", "Renungan harian lewat email", "", pr.devoEmail) + "</section>" +
      '<section class="card"><h2 class="card-title">Privasi profil</h2>' + swRow("p-vis", "Tampilkan profil ke jemaat lain", "Hanya nama, No. HP, dan kelompok sel. Data lain tetap rahasia.", pr.visible) + "</section>" +
      (isAdmin() ? '<section class="card"><h2 class="card-title">Pelayanan</h2>' + swRow("p-usher", "Saya penyambut tamu", "Menampilkan Formulir tamu untuk mencatat tamu yang datang.", pr.usher) + "</section>" : "") +
      '<section class="card"><h2 class="card-title">Tampilan</h2>' + swRow("p-dark", "Mode gelap", "Segera hadir.", false, true) + "</section>" +
      '<button class="btn btn-primary btn-lg btn-block" id="save-pref">Simpan perubahan</button></div>';
    $("#save-pref").addEventListener("click", function () {
      var p = getPrefs(); p.notif = $("#p-notif").checked; p.devoEmail = $("#p-devo").checked; p.visible = $("#p-vis").checked; if ($("#p-usher")) p.usher = $("#p-usher").checked;
      store.set(prefKey(), p); toast("Pengaturan disimpan.");
    });
    $("#edit-prof").addEventListener("click", function () {
      modal({ title: "Ubah profil", body: '<form id="f-prof" novalidate class="modal-body" style="padding:0">' + field("pf-phone", "No. HP", { type: "tel", icon: "phone", ph: "08xx xxxx xxxx", value: getPrefs().phone, optional: true }) + '<p class="small muted">Nama dan email diubah oleh admin gereja di menu Jemaat.</p></form>', foot: '<button class="btn btn-secondary" data-close>Batal</button><button class="btn btn-primary" id="ok-prof">Simpan</button>',
        onOpen: function (m) { var go = function (e) { if (e) e.preventDefault(); var p = getPrefs(); p.phone = $("#pf-phone", m).value.trim(); store.set(prefKey(), p); closeModal(); route(); toast("Profil diperbarui."); }; $("#f-prof", m).addEventListener("submit", go); $("#ok-prof", m).addEventListener("click", go); } });
    });
  }
  function vContact(v) {
    v.innerHTML = '<div class="page-head"><div>' + backLink() + "<h1>Kontak & bantuan</h1><p>Kami siap membantu.</p></div></div>" +
      '<div class="narrow">' +
      '<section class="card"><h2 class="card-title">Hubungi kami</h2>' +
      '<div class="set-row"><span class="grow"><span>Email layanan pelanggan</span><b>cc@integrated.church</b></span><a class="btn btn-secondary btn-sm" href="mailto:cc@integrated.church">Kirim email</a></div>' +
      '<div class="set-row"><span class="grow"><span>Pusat bantuan & panduan</span><b>helpdesk.integrated.church</b></span><a class="btn btn-secondary btn-sm" href="https://www.helpdesk.integrated.church" target="_blank" rel="noopener">Buka</a></div></section>' +
      '<section class="card"><h2 class="card-title">Kirim pesan</h2><form id="f-contact" novalidate style="display:flex;flex-direction:column;gap:14px">' +
      field("ct-topic", "Topik", { select: ["Pilih topik", "Akun & masuk", "Tagihan & pembayaran", "Data jemaat", "Fitur aplikasi", "Lainnya"], rules: "required" }) +
      field("ct-msg", "Pesan", { area: true, ph: "Ceritakan kendala atau pertanyaan Anda", rules: "required|min:10" }) +
      '<button class="btn btn-primary btn-lg btn-block" type="submit">Kirim pesan</button><p class="small muted">Balasan dikirim ke ' + esc(USER.email) + ", biasanya dalam 1 hari kerja.</p></form></section>" +
      '<p class="small muted" style="text-align:center">Integrated Charge · Bandung, Jawa Barat</p></div>';
    var f = $("#f-contact"); liveClear(f);
    f.addEventListener("submit", function (e) {
      e.preventDefault();
      var t = $("#ct-topic"); if (t.value === "Pilih topik") { var fl = t.closest(".field"); fl.classList.add("invalid"); $(".err", fl).textContent = "Pilih topik pesan."; return; }
      if (!validate(f)) return;
      f.reset(); toast("Pesan terkirim. Kami balas lewat email (simulasi).");
    });
  }
  function vPrivacy(v) {
    var sec = function (t, items) { return '<section class="card"><h2 class="card-title">' + t + '</h2><ul class="plain-list">' + items.map(function (x) { return "<li>" + x + "</li>"; }).join("") + "</ul></section>"; };
    v.innerHTML = '<div class="page-head"><div>' + backLink() + "<h1>Kebijakan privasi</h1><p>Ringkasan · berlaku untuk semua gereja</p></div></div>" +
      '<div class="narrow">' +
      '<section class="card tone-soft"><b style="font-size:16px">Data gereja dan jemaat adalah milik gereja. inChurch hanya memakainya untuk menjalankan layanan.</b></section>' +
      sec("Data yang disimpan", ["Data jemaat yang diisi admin gereja: nama, kontak, keluarga, kehadiran", "Akun masuk: email atau username", "Data teknis untuk keamanan: alamat IP dan jenis perangkat"]) +
      sec("Untuk apa dipakai", ["Menjalankan fitur inChurch untuk gereja Anda", "Mengirim pemberitahuan dan tagihan", "Menjaga keamanan akun"]) +
      sec("Siapa yang bisa melihat", ["Admin gereja Anda", 'Jemaat lain hanya melihat profil yang Anda izinkan di <a class="link" href="#/pengaturan">Pengaturan</a>']) +
      '<section class="card"><h2 class="card-title">Hak Anda</h2><p class="muted">Minta salinan, perbaikan, atau penghapusan data lewat admin gereja atau <a class="link" href="mailto:cc@integrated.church">cc@integrated.church</a>.</p></section>' +
      '<a class="btn btn-secondary btn-lg btn-block" href="../privasi.html" target="_blank" rel="noopener">Baca kebijakan lengkap</a></div>';
  }

  // ---------- start ----------
  document.addEventListener("DOMContentLoaded", function () {
    var page = document.body.getAttribute("data-page");
    if (page === "login") initLogin(); else if (page === "app") initApp();
  });
})();
