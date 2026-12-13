<?php
$title = 'PAWPAL';
ob_start();
?>
<main class="page">
    <div class="top">
        <a class="logo" href="<?= e(route('home')) ?>">🐾 PAWPAL</a>
        <span class="top-links">
            <a class="muted-link" href="<?= e(route('pets.index')) ?>">Jelajahi</a>
            <?php if (auth()->check()): ?>
                <a class="btn" href="<?= e(route(auth()->user()->dashboardRoute())) ?>">Dashboard</a>
            <?php else: ?>
                <a class="btn" href="<?= e(route('login')) ?>">Masuk</a>
            <?php endif; ?>
        </span>
    </div>

    <div class="hero">
        <div>
            <h2>Misi hari ini: cari rumah baru!</h2>
            <p>Satu hewan, satu keluarga. Pilih sahabat dari shelter terpercaya, ajukan dari rumah, dan pantau misinya sampai selesai.</p>
            <a class="btn" href="<?= e(route('pets.index')) ?>">Mulai misi</a>
            <a class="btn o" href="<?= e(route('adoptions.show', 'APW001')) ?>">Cek progres</a>
        </div>
        <div class="blob">
            <svg class="dog" viewBox="0 0 200 200" role="img" aria-label="Anjing PAWPAL">
                <ellipse class="ear ear-l" cx="42" cy="94" rx="23" ry="39" fill="#7a4a2b" transform="rotate(16 42 94)" />
                <ellipse class="ear ear-r" cx="158" cy="94" rx="23" ry="39" fill="#7a4a2b" transform="rotate(-16 158 94)" />

                <ellipse cx="100" cy="103" rx="62" ry="58" fill="#b5794f" />
                <ellipse cx="124" cy="82" rx="27" ry="22" fill="#98613a" />
                <ellipse cx="100" cy="121" rx="43" ry="33" fill="#f2d9b8" />

                <ellipse cx="67" cy="119" rx="12" ry="7" fill="#f4a6a6" opacity=".45" />
                <ellipse cx="133" cy="119" rx="12" ry="7" fill="#f4a6a6" opacity=".45" />

                <g class="eye eye-l">
                    <ellipse cx="78" cy="88" rx="8" ry="10.5" fill="#2b1b12" />
                    <circle cx="75.3" cy="84.2" r="2.7" fill="#ffffff" />
                </g>
                <g class="eye eye-r">
                    <ellipse cx="122" cy="88" rx="8" ry="10.5" fill="#2b1b12" />
                    <circle cx="119.3" cy="84.2" r="2.7" fill="#ffffff" />
                </g>

                <ellipse cx="100" cy="107" rx="13" ry="10" fill="#2b1b12" />
                <ellipse cx="96" cy="104" rx="3.4" ry="2.4" fill="#6b5446" opacity=".7" />

                <path d="M100 117 v10" stroke="#2b1b12" stroke-width="4" stroke-linecap="round" />
                <path d="M100 127 q-11 9 -20 1" stroke="#2b1b12" stroke-width="4" fill="none" stroke-linecap="round" />
                <path d="M100 127 q11 9 20 1" stroke="#2b1b12" stroke-width="4" fill="none" stroke-linecap="round" />

                <path d="M91 132 q9 25 18 0 z" fill="#ef6f8e" />
                <path d="M100 134 v10" stroke="#d24d6c" stroke-width="2.5" stroke-linecap="round" />
            </svg>
        </div>
    </div>

    <div class="chips">
        <?php foreach (['Anjing', 'Kucing', 'Kelinci'] as $c): ?>
            <a href="<?= e(route('pets.index', ['kategori' => $c])) ?>"><?= e($c) ?></a>
        <?php endforeach; ?>
    </div>
</main>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/pawpal.php');
