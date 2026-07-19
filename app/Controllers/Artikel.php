<?php

namespace App\Controllers;

use App\Models\ArtikelModel;

class Artikel extends BaseController
{
    protected $artikel;

    public function __construct()
    {
        $this->artikel = new ArtikelModel();
    }

    public function index()
    {
        $data['artikel'] = $this->artikel->findAll();

        return view('artikel/index', $data);
    }
    public function create()
{
    return view('artikel/create');
}


public function save()
{
    $validation = \Config\Services::validation();

    $rules = [
        'judul' => 'required',
        'status' => 'required'
    ];

    if (!$this->validate($rules)) {
    return redirect()->back()
        ->withInput()
        ->with('errors', $this->validator->getErrors());
}

    $this->artikel->save([
        'judul' => $this->request->getPost('judul'),
        'isi' => $this->request->getPost('isi'),
        'status' => $this->request->getPost('status')
    ]);

return redirect()->to('/artikel')
    ->with('success', 'Artikel berhasil ditambahkan.');
}


public function edit($id)
{
    $data['artikel'] = $this->artikel->find($id);

    return view('artikel/edit', $data);
}
public function update($id)
{
    $this->artikel->update($id, [
        'judul' => $this->request->getPost('judul'),
        'isi' => $this->request->getPost('isi'),
        'status' => $this->request->getPost('status')
    ]);

    return redirect()->to('/artikel')
    ->with('success', 'Artikel berhasil diubah.');
}
public function delete($id)
{
    $this->artikel->delete($id);

   return redirect()->to('/artikel')
    ->with('success', 'Artikel berhasil dihapus.');
}
}