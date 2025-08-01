<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="<?= base_url('assets/css/CRUD.css') ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>
    <header>
        <nav>
            <table>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td>Nayla Alvin/TIFA/Praktikum Web Programming</td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td>:</td>
                    <td>32602300030</td>
                </tr>
            </table>
        </nav>
    </header>

    <?= $this->renderSection('content') ?>
</body>
</html>
