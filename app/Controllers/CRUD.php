<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class CRUD extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = new MahasiswaModel();
    }

    public function index()
    {
        $all = $this->db->findAll();
        return view('CRUD/view', ['mahasiswa' => $all]);
    }

    public function tambah()
    {
        if ($this->request->getPost('nim')) {
            $upload = [
                'nim' => $this->request->getPost('nim')
            ];
            $this->db->insert($upload);
            return redirect()->to(base_url('/CRUD'));
        } else {
            return view('CRUD/upload');
        }
    }

    public function store()
    {
        $upload = [
            'nim'         => $this->request->getPost('nim'),
            'nama'        => $this->request->getPost('nama'),
            'prodi'       => $this->request->getPost('prodi'),
            'universitas' => $this->request->getPost('universitas'),
            'no_hp'       => $this->request->getPost('no_hp'),
        ];

        $this->db->insert($upload);
        return redirect()->to(base_url('/CRUD'));
    }

    public function edit($id)
{
    $mahasiswa = $this->db->find($id);

    if (!$mahasiswa) {
        return redirect()->to('/CRUD')->with('error', 'Data tidak ditemukan.');
    }

    return view('CRUD/edit', ['mahasiswa' => $mahasiswa]);
}
    public function editan()
    {
        $nim            = $this->request->getPost('nim');       // nim lama
        $newNim         = $this->request->getPost('newNim');    // nim baru
        $newNama        = $this->request->getPost('newNama');
        $newProdi       = $this->request->getPost('newProdi');
        $newUniversitas = $this->request->getPost('newUniversitas');
        $newNo_hp       = $this->request->getPost('newNo_hp');

        $data = [
            'nim'         => $newNim,
            'nama'        => $newNama,
            'prodi'       => $newProdi,
            'universitas' => $newUniversitas,
            'no_hp'       => $newNo_hp,
        ];

        $this->db->where('nim', $nim)->set($data)->update();

        return redirect()->to('/CRUD');
    }

    public function simpan()
    {
        $data = [
            'nim'         => $this->request->getPost('nim'),
            'nama'        => $this->request->getPost('nama'),
            'prodi'       => $this->request->getPost('prodi'),
            'universitas' => $this->request->getPost('universitas'),
            'no_hp'       => $this->request->getPost('no_hp'),
        ];

        $this->db->insert($data);
        return redirect()->to('/CRUD');
    }

    public function hapus($id)
{
    $mahasiswa = $this->db->find($id);

    if ($mahasiswa) {
        $this->db->delete($id); // hanya hapus jika data ditemukan
    }

    return redirect()->to('/CRUD');
}
}
