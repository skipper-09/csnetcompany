<?php

namespace App\Http\Controllers\Front_End\PreRegister;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class PreRegisterBisnisController extends Controller
{
    public function index()
    {

        $phone_pt = Setting::query()->where('key', 'phone_pt')->first()?->value;

        $data = [
            'page_name' => 'Preregister Bisnis',
            'phone_pt' => $phone_pt,
            'navlight' => true,
        ];
        return view('front-end.page.preregister.index_bisnis', $data);
    }
}
