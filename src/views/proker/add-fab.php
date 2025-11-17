<button id="fabProker" class="fab" onclick="openProkerModal()">＋</button>

<div id="addProkerModal" class="proker-modal hidden">
    <h2>Tambah Proker</h2>

    <form id="prokerForm">
        <label>Nama Proker</label>
        <input type="text" name="nama" required>

        <label>Penanggung Jawab</label>
        <input type="text" name="penanggung_jawab">

        <label>Progress (%)</label>
        <input type="range" name="progress" min="0" max="100" value="0">

        <label>Deadline</label>
        <input type="date" name="deadline">

        <button class="btn-submit">Simpan</button>
    </form>
</div>
<div id="overlayProker" class="overlay hidden" onclick="closeProkerModal()"></div>
