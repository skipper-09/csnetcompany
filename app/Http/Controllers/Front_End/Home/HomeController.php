<?php

namespace App\Http\Controllers\Front_End\Home;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\KnowledgeBase;
use App\Models\partner;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function index()
    {

        $pathjson = public_path('/data/datareviewidnet.json');
        $wa_me = Setting::query()->where('key', 'wa_me')->first()?->value;
        $jsonData = File::get($pathjson);
        $articles = KnowledgeBase::published()->get();
        $datajson = json_decode($jsonData, true);

        $data = [
            'page_name' => 'Home',
            'navlight' => true,
            'wa_me' => $wa_me,
            'partner' => partner::all(),
            'faq' => Faq::where('type', 'All')->limit(10)->get(),
            'articles' => $articles,
            'review' => $datajson
        ];

        return view('front-end.page.home.index', $data);
    }
}
