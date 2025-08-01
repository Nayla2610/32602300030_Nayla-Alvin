<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <h2 style="color:rgb(0, 72, 139);">Pengalaman & Skill</h2>

    <h3>Pengalaman</h3>
    <ul style="list-style-type: disc; text-align: left; margin-left: 20px;">
        <li>Ketua Divisi Kewirausahaan HMTIF</li>
        <li>Freelance Web Designer (2023 - sekarang)</li>
    </ul>

    <h3>Skill</h3>
    <ul style="list-style-type: disc; text-align: left; margin-left: 20px;">
        <li>HTML, CSS, JavaScript</li>
        <li>PHP & CodeIgniter 4</li>
        <li>UI/UX Design dengan Figma</li>
        <li>Version Control: Git & GitHub</li>
    </ul>
</div>
<?= $this->endSection() ?>
