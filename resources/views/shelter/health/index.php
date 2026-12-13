<?php
$title = 'Kesehatan - Shelter PAWPAL';
ob_start();
?>
    <a href="<?= e(route('shelter.dashboard')) ?>">Dashboard</a>
    <a href="<?= e(route('shelter.pets.index')) ?>">Hewan saya</a>
    <a href="<?= e(route('shelter.requests.index')) ?>">Permohonan</a>
    <a class="on" href="<?= e(route('shelter.health.index')) ?>">Kesehatan</a>
    <a href="<?= e(route('shelter.schedule.index')) ?>">Jadwal</a>
    <a href="<?= e(route('shelter.reports.index')) ?>">Laporan</a>
<?php
$menu = ob_get_clean();
ob_start();
?>
    <div class="page-head">
        <h3>Catatan Kesehatan</h3>
    </div>

    <form class="f form-wrap" method="POST" action="<?= e(route('shelter.health.store')) ?>" style="margin-bottom:16px">
        <?= csrf_field() ?>
        <div class="form-row">
            <div>
                <label for="pet_id">Hewan</label>
                <select id="pet_id" name="pet_id">
                    <?php foreach ($pets as $pet): ?>
                        <option value="<?= e($pet->id) ?>"><?= e($pet->name) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($errors->has('pet_id')): ?><div class="err"><?= e($errors->first('pet_id')) ?></div><?php endif; ?>
            </div>
            <div>
                <label for="type">Jenis catatan</label>
                <input id="type" name="type" value="<?= e(old('type')) ?>" placeholder="Vaksin / Pemeriksaan">
                <?php if ($errors->has('type')): ?><div class="err"><?= e($errors->first('type')) ?></div><?php endif; ?>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="checked_at">Tanggal</label>
                <input id="checked_at" type="date" name="checked_at" value="<?= e(old('checked_at', now()->toDateString())) ?>">
                <?php if ($errors->has('checked_at')): ?><div class="err"><?= e($errors->first('checked_at')) ?></div><?php endif; ?>
            </div>
            <div>
                <label for="notes">Catatan</label>
                <input id="notes" name="notes" value="<?= e(old('notes')) ?>">
            </div>
        </div>

        <div><button class="btn" type="submit">Tambah Catatan</button></div>
    </form>

    <div class="wide">
        <table>
            <thead>
                <tr>
                    <th>Hewan</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty = true; foreach ($records as $record): $__empty = false; ?>
                    <tr>
                        <td><b><?= e($record->pet->name ?? '-') ?></b></td>
                        <td><?= e($record->type) ?></td>
                        <td><?= e($record->checked_label) ?></td>
                        <td><?= e($record->notes ?? '-') ?></td>
                        <td>
                            <form method="POST" action="<?= e(route('shelter.health.destroy', $record)) ?>"
                                  onsubmit="return confirm('Hapus catatan ini?')">
                                <?= csrf_field() ?>
                                <?= method_field('DELETE') ?>
                                <button class="btn sm" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; if ($__empty): ?>
                    <tr><td colspan="5" class="n">Belum ada catatan kesehatan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/dashboard.php');
