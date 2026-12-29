<?php
$title = 'Pengaturan Akun - PAWPAL';

ob_start();
?>
    <a class="<?= request()->routeIs('dashboard') ? 'on' : '' ?>" href="<?= e(route('dashboard')) ?>">Dashboard</a>
    <a class="<?= request()->routeIs('profile.*') ? 'on' : '' ?>" href="<?= e(route('profile.edit')) ?>">Profil Saya</a>
    <a class="<?= request()->routeIs('settings.*') ? 'on' : '' ?>" href="<?= e(route('settings.edit')) ?>">Pengaturan</a>
<?php
$menu = ob_get_clean();

ob_start();
?>
    <div class="page-head">
        <div>
            <h2>Pengaturan Akun</h2>
            <p>Kelola keamanan akun PAWPAL kamu.</p>
        </div>
    </div>

    <section class="settings-card">
        <div class="settings-heading">
            <div class="settings-icon">🔒</div>
            <div>
                <h3>Ubah Password</h3>
                <p>Gunakan password yang aman untuk melindungi akunmu.</p>
            </div>
        </div>

        <form class="f settings-form" method="POST" action="<?= e(route('settings.update')) ?>">
            <?= csrf_field() ?>
            <?= method_field('PUT') ?>

            <div class="settings-field">
                <label for="current_password">Password Saat Ini</label>
                <input
                    id="current_password"
                    type="password"
                    name="current_password"
                    autocomplete="current-password"
                    placeholder="Masukkan password saat ini"
                >
                <?php if ($errors->has('current_password')): ?>
                    <div class="err"><?= e($errors->first('current_password')) ?></div>
                <?php endif; ?>
            </div>

            <div class="settings-field">
                <label for="password">Password Baru</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    placeholder="Masukkan password baru"
                >
                <?php if ($errors->has('password')): ?>
                    <div class="err"><?= e($errors->first('password')) ?></div>
                <?php endif; ?>
            </div>

            <div class="settings-field">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    placeholder="Masukkan ulang password baru"
                >
            </div>

            <div class="settings-note">
                <span>💡</span>
                <p>Pastikan password baru mudah kamu ingat, tetapi sulit ditebak orang lain.</p>
            </div>

            <div class="settings-actions">
                <button class="btn" type="submit">Ubah Password</button>
            </div>
        </form>
    </section>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
