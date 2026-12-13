<?php
$title = 'Ajukan adopsi '.$pet->name.' - PAWPAL';
ob_start();
?>
<main class="page">
    <div class="top">
        <a class="logo" href="<?= e(route('home')) ?>">🐾 PAWPAL</a>
        <a class="btn o" href="<?= e(route('pets.show', $pet->slug)) ?>">&larr; Kembali ke <?= e($pet->name) ?></a>
    </div>

    <h2>Ajukan adopsi <?= e($pet->name) ?></h2>

    <form class="f" method="POST" action="<?= e(route('adoptions.store')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="pet_id" value="<?= e($pet->id) ?>">

        <label for="applicant_name">Nama lengkap</label>
        <input id="applicant_name" name="applicant_name" value="<?= e(old('applicant_name')) ?>">
        <?php if ($errors->has('applicant_name')): ?>
            <div class="err"><?= e($errors->first('applicant_name')) ?></div>
        <?php endif; ?>

        <label for="phone">No. telepon</label>
        <input id="phone" name="phone" inputmode="numeric" value="<?= e(old('phone')) ?>">
        <?php if ($errors->has('phone')): ?>
            <div class="err"><?= e($errors->first('phone')) ?></div>
        <?php endif; ?>

        <label for="address">Alamat</label>
        <input id="address" name="address" value="<?= e(old('address')) ?>">
        <?php if ($errors->has('address')): ?>
            <div class="err"><?= e($errors->first('address')) ?></div>
        <?php endif; ?>

        <label for="reason">Alasan ingin mengadopsi (min. 30 karakter)</label>
        <textarea id="reason" name="reason" rows="3"><?= e(old('reason')) ?></textarea>
        <?php if ($errors->has('reason')): ?>
            <div class="err"><?= e($errors->first('reason')) ?></div>
        <?php endif; ?>

        <?php if ($errors->has('pet_id')): ?>
            <div class="err"><?= e($errors->first('pet_id')) ?></div>
        <?php endif; ?>

        <div class="actions">
            <button class="btn" type="submit">Kirim permohonan</button>
            <a class="btn o" href="<?= e(route('pets.show', $pet->slug)) ?>">Batal</a>
        </div>
    </form>
</main>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/pawpal.php');
