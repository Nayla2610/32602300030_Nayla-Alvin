<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<main>
    <div class="title" style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Data Mahasiswa</h1>
        <a href="<?= base_url('CRUD/tambah'); ?>">
            <button style="background-color: #355F2E; color: white;">Tambah Data</button>
        </a>
    </div>

    <div class="table" style="margin-top: 20px;">
        <table border="1" cellspacing="0" cellpadding="10">
            <thead>
                <tr style="background-color: #D3E671; color: white;">
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Universitas</th>
                    <th>No HP</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)) : ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px;">
                            <strong style="color: #888;">Data tidak ada.</strong>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php $i = 1; ?>
                    <?php foreach ($mahasiswa as $a) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= htmlspecialchars($a['nama']); ?></td>
                            <td><?= htmlspecialchars($a['nim']); ?></td>
                            <td><?= htmlspecialchars($a['prodi']); ?></td>
                            <td><?= htmlspecialchars($a['universitas']); ?></td>
                            <td><?= htmlspecialchars($a['no_hp']); ?></td>
                            <td class="action">
                                <a href="<?= base_url('CRUD/hapus/' . $a['nim']); ?>" onclick="return confirm('Yakin hapus NIM <?= $a['nim']; ?>?')">
                                    <button class="btn-delete">Delete</button>
                                </a>
                                <a href="<?= base_url('CRUD/edit/' . $a['nim']); ?>">
                                    <button class="btn-update">Update</button>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?= $this->endSection(); ?>
