<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<main>
    <div class="title">
        <h1>Edit Data Mahasiswa</h1>
    </div>

    <div class="form">
        <form action="/CRUD/editan" method="post">
            <!-- NIM lama (hidden) -->
            <input type="hidden" name="nim" value="<?= $mahasiswa['nim']; ?>">

            <!-- Nama -->
            <label for="newNama">Nama</label>
            <input type="text" id="newNama" name="newNama" value="<?= $mahasiswa['nama']; ?>" required><br>

            <!-- Prodi -->
            <label for="newProdi">Prodi</label>
            <input type="text" id="newProdi" name="newProdi" value="<?= $mahasiswa['prodi']; ?>" required><br>

            <!-- Universitas -->
            <label for="newUniversitas">Universitas</label>
            <input type="text" id="newUniversitas" name="newUniversitas" value="<?= $mahasiswa['universitas']; ?>" required><br>

            <!-- Nomor HP -->
            <label for="newNo_hp">Nomor HP</label>
            <input type="text" id="newNo_hp" name="newNo_hp" value="<?= $mahasiswa['no_hp']; ?>" required><br>

            <!-- NIM Baru -->
            <label for="newNim">NIM Baru</label>
            <input type="text" id="newNim" name="newNim" value="<?= $mahasiswa['nim']; ?>" required><br>

            <!-- Tombol Update -->
            <button type="submit">Update</button>
        </form>
    </div>
</main>

<?= $this->endSection(); ?>
