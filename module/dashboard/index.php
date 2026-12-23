<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
<p>Halaman ini hanya dapat dibuka setelah pengguna berhasil login.</p>
<a class="btn" href="<?= BASE_URL ?>/auth/logout">Logout</a>
