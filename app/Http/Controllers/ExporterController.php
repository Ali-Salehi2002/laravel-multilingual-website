<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exports\RecruitmentExport;
use Maatwebsite\Excel\Facades\Excel;

class ExporterController extends Controller
{
    public function export(){
        return (new RecruitmentExport)->download('recruitment.xlsx');
    }
}
