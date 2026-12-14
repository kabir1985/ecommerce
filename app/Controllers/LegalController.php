<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class LegalController extends Controller
{
    public function privacyPolicy()
    {
        return view('legal/privacy_policy');
    }

    public function terms()
    {
        return view('legal/terms');
    }

    public function dataDeletion()
    {
        return view('legal/data_deletion');
    }
}
