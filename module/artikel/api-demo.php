<?php
/** Modul HTML tetap lewat whitelist router seperti Praktikum 10–11. */
if (session_status()!==PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['p12_csrf'])) $_SESSION['p12_csrf']=bin2hex(random_bytes(32));
$logged=class_exists('Auth') && Auth::check();
?>
<section class="p12-app" id="artikel-api-demo" data-endpoint="/lab10_php_oop/api/artikel.php" data-csrf="<?= htmlspecialchars($_SESSION['p12_csrf'],ENT_QUOTES,'UTF-8') ?>" data-logged="<?= $logged?'1':'0' ?>">
 <h2>Praktikum 12 — Artikel melalui REST API</h2>
 <p class="p12-muted">Data di bawah dibaca dari database menggunakan GET dan Fetch tanpa memuat ulang halaman.</p>
 <div class="p12-toolbar"><button type="button" id="p12-refresh">Muat Ulang Data</button><span id="p12-info" aria-live="polite"></span></div>
 <div id="daftar-artikel" aria-live="polite">Memuat data...</div>
 <?php if ($logged): ?>
 <hr><h3 id="p12-form-title">Tambah artikel melalui API</h3>
 <form id="form-artikel" class="p12-form">
  <input type="hidden" id="p12-id" value="">
  <label for="p12-judul">Judul artikel</label><input id="p12-judul" maxlength="120" required>
  <label for="p12-kategori">Kategori</label><select id="p12-kategori" required><option value="">Memuat kategori...</option></select>
  <label for="p12-status">Status</label><select id="p12-status"><option value="draft">Draft</option><option value="terbit">Terbit</option></select>
  <label for="p12-tag">Tag</label><input id="p12-tag" maxlength="200">
  <label for="p12-isi">Isi artikel</label><textarea id="p12-isi" maxlength="2000" rows="4" required></textarea>
  <div class="p12-toolbar"><button id="p12-save" type="submit">Simpan Artikel</button><button id="p12-cancel" type="button" hidden>Batal Ubah</button></div>
 </form>
 <?php else: ?>
 <p class="notice">Anda boleh membaca daftar artikel. Untuk menambah, mengubah, atau menghapus artikel, <a href="/lab10_php_oop/auth/login">login terlebih dahulu</a>.</p>
 <?php endif; ?>
 <p id="pesan-api" aria-live="polite" role="status"></p>
</section>
<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
