<div id="addPresensiModal" class="glass-modal hidden">
    <h2>Presensi Kegiatan</h2>

    <form id="presensiForm">
        <label>Kegiatan</label>
        <input type="text" name="kegiatan" required>

        <label>Status</label>
        <div class="segmented">
            <label><input type="radio" name="status" value="Hadir" checked> Hadir</label>
            <label><input type="radio" name="status" value="Sakit"> Sakit</label>
            <label><input type="radio" name="status" value="Izin"> Izin</label>
        </div>

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>">

        <button class="btn-submit">Simpan</button>
    </form>
</div>
<div id="overlayPresensi" class="overlay hidden" onclick="closePresensiModal()"></div>
