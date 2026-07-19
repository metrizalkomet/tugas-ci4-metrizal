<?php

namespace App\Controllers;

use App\Models\FeedbackModel;

class Feedback extends BaseController
{
    protected $feedback;

    public function __construct()
    {
        $this->feedback = new FeedbackModel();
    }

    public function index()
    {
        $data['feedback'] = $this->feedback->findAll();

        return view('feedback/index', $data);
    }
    public function create()
{
    return view('feedback/create');
}


public function save()
{
    $rules = [
        'nama'  => 'required',
        'email' => 'required|valid_email',
        'pesan' => 'required'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $this->feedback->save([
        'nama'  => $this->request->getPost('nama'),
        'email' => $this->request->getPost('email'),
        'pesan' => $this->request->getPost('pesan')
    ]);

   return redirect()->to('/feedback')
    ->with('success', 'Feedback berhasil dikirim.');
}

}