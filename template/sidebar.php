<nav>
<?php if(Auth::check()): ?>
 <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
 <a href="/lab10_php_oop/profil/index">Profil Saya</a>
 <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
 <a href="/lab10_php_oop/artikel/api-demo">Artikel REST API (P12)</a>
 <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
 <a href="/lab10_php_oop/kategori/index">Kategori</a>
 <a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
 <a href="/lab10_php_oop/user/index">Pengguna</a>
 <a href="/lab10_php_oop/user/tambah">Tambah Pengguna</a>
 <a href="/lab10_php_oop/barang/index">Barang (CRUD Praktikum 10)</a>
 <a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>
 <?php if((Auth::user()['role']??'')==='admin'): ?><a href="/lab10_php_oop/admin/kelola">Kelola Admin</a><?php endif; ?>
 <a href="/lab10_php_oop/auth/logout">Logout</a>
<?php else: ?>
 <a href="/lab10_php_oop/auth/login">Login</a>
 <a href="/lab10_php_oop/auth/register">Registrasi</a>
 <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
 <a href="/lab10_php_oop/artikel/api-demo">Artikel REST API (P12)</a>
<?php endif; ?>
</nav><main>
