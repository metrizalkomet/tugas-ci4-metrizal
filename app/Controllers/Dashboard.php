<?php

namespace App\Controllers;

use App\Models\ArtikelModel;
use App\Models\FeedbackModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $artikel = new ArtikelModel();
        $feedback = new FeedbackModel();

        $data = [
            'jumlahArtikel' => $artikel->countAll(),
            'jumlahFeedback' => $feedback->countAll(),
        ];

        return view('dashboard/index', $data);
    }
}