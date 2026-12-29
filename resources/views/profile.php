<?php
$title = 'Profil Saya - PAWPAL';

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
        <h2>Profil Saya</h2>
        <p>Kelola informasi akun PAWPAL kamu di sini.</p>
    </div>

    <section class="profile-card">
        <div class="profile-heading">
            <div class="profile-avatar">🐾</div>
            <div>
                <h3>Informasi Pengguna</h3>
                <p>Pastikan informasi akun kamu selalu benar.</p>
            </div>
        </div>

        <form class="f profile-form" method="POST" action="<?= e(route('profile.update')) ?>">
            <?= csrf_field() ?>
            <?= method_field('PUT') ?>

            <div class="profile-field">
                <label for="name">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="<?= e(old('name', auth()->user()->name)) ?>"
                    placeholder="Masukkan nama lengkap"
                >
                <?php if ($errors->has('name')): ?>
                    <div class="err"><?= e($errors->first('name')) ?></div>
                <?php endif; ?>
            </div>

            <div class="profile-field">
                <label for="email">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="<?= e(old('email', auth()->user()->email)) ?>"
                    placeholder="Masukkan alamat email"
                >
                <?php if ($errors->has('email')): ?>
                    <div class="err"><?= e($errors->first('email')) ?></div>
                <?php endif; ?>
            </div>

            <div class="profile-field">
                <label for="role">Peran Akun</label>
                <input
                    id="role"
                    type="text"
                    value="<?= e(ucfirst(auth()->user()->role)) ?>"
                    disabled
                >
                <small>Peran akun tidak dapat diubah melalui halaman ini.</small>
            </div>

            <div class="profile-actions">
                <button class="btn" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </section>

<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
