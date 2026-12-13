<?php
$title = 'Daftar Akun - PAWPAL';
ob_start();
?>
<main class="auth-wrap">
    <div class="auth-card">
        <a class="logo" href="<?= e(route('home')) ?>">🐾 PAWPAL</a>
        <h2>Daftar Akun</h2>

        <form class="f" method="POST" action="<?= e(route('register')) ?>">
            <?= csrf_field() ?>

            <label for="name">Nama lengkap</label>
            <input id="name" name="name" value="<?= e(old('name')) ?>" autofocus>
            <?php if ($errors->has('name')): ?>
                <div class="err"><?= e($errors->first('name')) ?></div>
            <?php endif; ?>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e(old('email')) ?>">
            <?php if ($errors->has('email')): ?>
                <div class="err"><?= e($errors->first('email')) ?></div>
            <?php endif; ?>

            <label for="password">Password (min. 6 karakter)</label>
            <input id="password" type="password" name="password">
            <?php if ($errors->has('password')): ?>
                <div class="err"><?= e($errors->first('password')) ?></div>
            <?php endif; ?>

            <label for="password_confirmation">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation">

            <button class="btn" type="submit">Daftar</button>
        </form>

        <p class="n" style="margin-top:14px">Sudah punya akun? <a href="<?= e(route('login')) ?>">Masuk</a></p>
    </div>
</main>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/pawpal.php');
