<?php
$title = 'Progres misi #'.$request->code.' - PAWPAL';

// Mengambil nomor WhatsApp shelter
$shelter = $request->pet->shelter;
$whatsappNumber = preg_replace('/\D+/', '', (string) ($shelter?->phone ?? ''));

// Mengubah format nomor menjadi format internasional Indonesia
if (str_starts_with($whatsappNumber, '0')) {
    $whatsappNumber = '62'.substr($whatsappNumber, 1);
} elseif (str_starts_with($whatsappNumber, '8')) {
    $whatsappNumber = '62'.$whatsappNumber;
}

// Membuat pesan otomatis WhatsApp
$message = 'Halo, saya '.$request->applicant_name.
    '. Saya ingin berdiskusi mengenai pengajuan adopsi '.
    $request->pet->name.
    ' dengan kode pengajuan '.$request->code.
    '. Saya ingin mengatur jadwal pertemuan dengan shelter.';

$whatsappLink = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($message);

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
        <div class="ok">
            Permohonan belum dapat disetujui oleh shelter.
            Silakan hubungi shelter untuk informasi lebih lanjut.
        </div>

    <?php elseif ($request->completedSteps() >= 3): ?>
        <div class="ok">
            Permohonan disetujui! Silakan atur jadwal pertemuan dengan shelter.
        </div>

        <section class="auth-card" style="margin-top:20px">
            <h3>Hubungi Shelter</h3>

            <p class="n">
                Diskusikan jadwal pertemuan dan proses adopsi
                bersama shelter.
            </p>

            <?php if ($whatsappNumber): ?>
                <a
                    class="btn"
                    href="<?= e($whatsappLink) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="display:inline-block; margin-top:12px"
                >
                    Chat WhatsApp Shelter
                </a>
            <?php else: ?>
                <p class="n">
                    Nomor WhatsApp shelter belum tersedia.
                    Silakan hubungi shelter melalui informasi kontak lainnya.
                </p>
            <?php endif; ?>
        </section>

    <?php else: ?>
        <div class="ok">
            Permohonan kamu sedang diverifikasi shelter.
        </div>
    <?php endif; ?>

    <p style="margin-top:16px">
        <?php if (auth()->check()): ?>
            <a class="btn" href="<?= e(route(auth()->user()->dashboardRoute())) ?>">
                &larr; Kembali ke Dashboard
            </a>
        <?php else: ?>
            <a class="btn" href="<?= e(route('home')) ?>">
                &larr; Kembali ke Beranda
            </a>
        <?php endif; ?>
    </p>
</main>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/pawpal.php');
