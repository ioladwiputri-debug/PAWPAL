<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($title ?? 'Dashboard - PAWPAL') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <?= app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']) ?>
</head>
<body>
    <div class="dash">
        <aside class="side">
            <b class="side-logo">🐾 PAWPAL</b>
            <div class="side-user">
                <b><?= e(auth()->user()->name) ?></b><br>
                <?= e(ucfirst(auth()->user()->role)) ?>
            </div>

            <?= $menu ?? '' ?>

            <form class="side-logout" method="POST" action="<?= e(route('logout')) ?>">
                <?= csrf_field() ?>
                <button type="submit">Keluar</button>
            </form>
        </aside>

        <section class="dm">
            <?php if (session('success')): ?>
                <div class="ok" style="margin-bottom:14px"><?= e(session('success')) ?></div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="err-box"><?= e(session('error')) ?></div>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </section>
    </div>
</body>
</html>
