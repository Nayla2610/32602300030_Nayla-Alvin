<?php echo $this->extend('layout/template'); ?>
<?php echo $this->section('content'); ?>

<main>
<div class="title">
    <h3>Tambah Data Mahasiswa</h3>
</div>
<div class="form">
    <form action="tambah" method="post">
        <div class="input">
            <label for="nim">NIM</label>
            <input type="text" name="nim" id="nim" value="<?= old('nim'); ?>">
        </div>
        <div class="input">
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" value="<?= old('nama'); ?>">
        </div>
        <div class="input">
            <label for="prodi">Prodi</label>
            <input type="text" name="prodi" id="prodi" value="<?= old('prodi'); ?>">
        </div>
        <div class="input">
            <label for="universitas">Universitas</label>
            <input type="text" name="universitas" id="universitas" value="<?= old('universitas'); ?>">
        </div>
        <div class="input">
            <label for="no_hp">No HP</label>
            <input type="text" name="no_hp" id="no_hp" value="<?= old('no_hp'); ?>">
        </div>
        <div class="button">
            <button type="submit" value="submit">Submit</button>
        </div>
    </form>
</div>
</main>
<?php echo $this->endSection(); ?>