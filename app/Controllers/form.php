<?php

namespace App\Controllers;

class Form extends BaseController
{
    // Tampilkan halaman form
    public function formView()
    {
        return view('form_submit');
    }

    // Proses data form setelah disubmit
    public function submitForm()
    {
        // Ambil data dari POST
        $data = [
            'nama'           => $this->request->getPost('nama'),
            'nim'            => $this->request->getPost('nim'),
            'kelas'          => $this->request->getPost('kelas'),
            'matakuliah'     => $this->request->getPost('matakuliah'),
            'dosen'          => $this->request->getPost('dosen'),
            'asisten'        => $this->request->getPost('asisten'),
        ];

        // Tampilkan ke view hasil
        return view('form_result', $data);
    }
    public function profile()
    {
        return view('profile');
    }

    public function about()
    {
        return view('about');
    }
    public function silvi()
    {
        return view('silvi');
    }
}