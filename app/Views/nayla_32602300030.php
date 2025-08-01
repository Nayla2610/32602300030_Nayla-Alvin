<?= $this->extend('layout/32602300030_nayla') ?>

<?= $this->section('content') ?>

<div class="about">
    <div class="aboutme-container">
  <!-- Foto Profil -->
  <div class="aboutme-image">
    <img src="<?= base_url('assets/images/nayla.jpg') ?>" alt="Foto Nayla Alvin">
  </div>

  <!-- Deskripsi Text -->
  <div class="aboutme-text">
    <h2>About Me</h2>
    <p><strong>Nayla Alvin</strong></p>
    <p>Mahasiswa lulusan Teknik Informatika<br>
      Jurusan Teknik Informatika Angkatan 2023</p>
  </div>
</div>
    <div class="about-experience">
        <h1>Experience</h1>
        <div class="about-experience-list">
            <table border="1" cellspacing="0">
                <tr>
                    <th rowspan="2">2023</th>
                    <th colspan="3">Divisi Kewirausahaan HMTIF</th>
                    <th rowspan="2">2024</th>
                    <th colspan="3">Freelance Web Design</th>
                </tr>
                <tr>
                    <td>UNISSULA</td>
                    <td>Semarang</td>
                    <td>Indonesia</td>
                    <td>Semarang</td>
                    <td>Indonesia</td>
                </tr>
                <tr>
                    <td colspan="4">
                        <p>Memimpin divisi kewirausahaan, mengelola dan memasarkan produk-produk organisasi baik secara langsung maupun digital.</p>
                    </td>
                    <td colspan="4">
                        <p>Merancang dan membangun tampilan antarmuka website untuk berbagai klien menggunakan HTML, CSS, dan framework frontend.</p>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
