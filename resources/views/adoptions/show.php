<?php
$title = 'Progres misi #'.$request->code.' - PAWPAL';
ob_start();
?>
<main class="page">
    <div class="top">
        <a class="logo" href="<?= e(route('home')) ?>">🐾 PAWPAL</a>
    </div>

    <h2>Progres misi #<?= e($request->code) ?></h2>

    <div class="steps">
        <?php foreach (\App\Models\AdoptionRequest::STEPS as $i => $label): ?>
            <div class="st <?= $i < $request->completedSteps() ? 'd' : '' ?>">
                <b><?= $i < $request->completedSteps() ? '✓' : '' ?></b><?= e($label) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($request->isRejected()): ?>
        <div class="ok">Permohonan belum dapat disetujui oleh shelter. Silakan hubungi shelter untuk informasi lebih lanjut.</div>
    <?php elseif ($request->completedSteps() >= 3): ?>
        <div class="ok">Permohonan disetujui! Silakan atur jadwal pertemuan dengan shelter.</div>
    <?php else: ?>
        <div class="ok">Permohonan kamu sedang diverifikasi shelter.</div>
    <?php endif; ?>

    <p style="margin-top:16px">
        <?php if (auth()->check()): ?>
            <a class="btn" href="<?= e(route(auth()->user()->dashboardRoute())) ?>">&larr; Kembali ke Dashboard</a>
        <?php else: ?>
            <a class="btn" href="<?= e(route('home')) ?>">&larr; Kembali ke Beranda</a>
        <?php endif; ?>
    </p>
</main>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/pawpal.php');
