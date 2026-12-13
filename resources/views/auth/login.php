<?php
$title = 'Masuk - PAWPAL';
ob_start();
?>
<main class="auth-wrap">
    <div class="auth-card">
        <a class="logo" href="<?= e(route('home')) ?>">🐾 PAWPAL</a>
        <h2>Masuk</h2>

        <form class="f" method="POST" action="<?= e(route('login')) ?>">
            <?= csrf_field() ?>

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" autofocus>
            <?php if ($errors->has('email')): ?>
                <div class="err"><?= e($errors->first('email')) ?></div>
            <?php endif; ?>

            <label for="password">Password</label>
            <input id="password" type="password" name="password">
            <?php if ($errors->has('password')): ?>
                <div class="err"><?= e($errors->first('password')) ?></div>
            <?php endif; ?>

            <label class="check">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>

            <button class="btn" type="submit">Masuk</button>
        </form>

        <p class="n" style="margin-top:14px">Belum punya akun? <a href="<?= e(route('register')) ?>">Daftar</a></p>
    </div>
</main>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/pawpal.php');
