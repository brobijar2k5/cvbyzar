<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\SkillModel;

class CV extends BaseController
{
    public function index()
    {
        $biodata = new BiodataModel();
        $pendidikan = new PendidikanModel();
        $pengalaman = new PengalamanModel();
        $skill = new SkillModel();

        $data = [
            'biodata' => $biodata->first(),
            'pendidikan' => $pendidikan->findAll(),
            'pengalaman' => $pengalaman->findAll(),
            'skill' => $skill->findAll(),
        ];

        return view('cv', $data);
    }
}
