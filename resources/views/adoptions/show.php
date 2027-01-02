<?php
$title = 'Progres misi #'.$request->code.' - PAWPAL';

$shelter = $request->pet->shelter;
$whatsappNumber = preg_replace('/\D+/', '', (string) ($shelter?->phone ?? ''));

if (str_starts_with($whatsappNumber, '0')) {
    $whatsappNumber = '62'.substr($whatsappNumber, 1);
} elseif (str_starts_with($whatsappNumber, '8')) {
    $whatsappNumber = '62'.$whatsappNumber;
}

$message = 'Halo, saya '.$request->applicant_name.
    '. Saya ingin berdiskusi mengenai pengajuan adopsi '.
    $request->pet->name.
    ' dengan kode pengajuan '.$request->code.
    '. Saya ingin berdiskusi mengenai proses adopsi.';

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
            Permohonan disetujui! Pantau jadwal pertemuan dengan shelter di bawah ini.
        </div>

        <section class="auth-card" style="margin-top:20px">
            <h3>Jadwal Meet &amp; Greet</h3>

            <?php if ($request->scheduled_at): ?>
                <p>
                    <b>Tanggal pertemuan:</b><br>
                    <?= e($request->scheduled_at->translatedFormat('l, d F Y')) ?>
                </p>

                <p>
                    <b>Waktu pertemuan:</b><br>
                    <?= e($request->scheduled_at->format('H:i')) ?> WIB
                </p>

                <p class="n">
                    Silakan datang sesuai jadwal yang telah ditentukan oleh shelter.
                </p>
            <?php else: ?>
                <p class="n">
                    Jadwal pertemuan belum ditentukan oleh shelter.
                    Silakan cek kembali halaman ini nanti.
                </p>
            <?php endif; ?>
        </section>

        <section class="auth-card" style="margin-top:16px">
            <h3>Hubungi Shelter</h3>

            <p class="n">
                Hubungi shelter jika ingin berdiskusi mengenai jadwal
                pertemuan dan proses adopsi.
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
