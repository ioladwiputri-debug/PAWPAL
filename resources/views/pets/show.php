<?php
$title = $pet->name.' - PAWPAL';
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

    <div class="det">
        <div class="em"><?= e($pet->emoji) ?></div>
        <div>
            <h2><?= e($pet->name) ?> <?= e($pet->gender_symbol) ?></h2>
            <p class="n"><?= e($pet->age_label) ?> · <?= e($pet->category->name) ?> · Masuk <?= e($pet->entered_label) ?></p>
            <span class="tag"><?= e($pet->status_label) ?></span>

            <div class="tabs">
                <button type="button" class="on" onclick="showTab(0)">Deskripsi</button>
                <button type="button" onclick="showTab(1)">Kesehatan</button>
                <button type="button" onclick="showTab(2)">Galeri</button>
            </div>

            <div class="tabpane" id="tab-0">
                <p><?= e($pet->description) ?></p>
            </div>

            <div class="tabpane" id="tab-1" hidden>
                <?php if ($pet->healthRecords->isNotEmpty()): ?>
                    <p>
                        ✅ Vaksin lengkap<br>
                        ✅ Steril: <?= $pet->steril ? 'sudah' : 'belum' ?><br>
                        📅 Pemeriksaan terakhir: <?= e($pet->healthRecords->first()->checked_label) ?>
                    </p>
                <?php else: ?>
                    <p>Belum ada catatan kesehatan.</p>
                <?php endif; ?>
            </div>

            <div class="tabpane" id="tab-2" hidden>
                <p class="n">Galeri foto <?= e($pet->name) ?> (3 foto).</p>
            </div>

            <?php if ($pet->status === 'tersedia'): ?>
                <a class="btn" href="<?= e(route('adoptions.create', ['pet' => $pet->slug])) ?>">Adopsi <?= e($pet->name) ?></a>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php
$content = ob_get_clean();
ob_start();
?>
<script>
    function showTab(i) {
        document.querySelectorAll('.tabpane').forEach((pane, j) => {
            pane.hidden = j !== i;
        });
        document.querySelectorAll('.tabs button').forEach((b, j) => {
            b.classList.toggle('on', j === i);
        });
    }
</script>
<?php
$scripts = ob_get_clean();
include resource_path('views/layouts/pawpal.php');
