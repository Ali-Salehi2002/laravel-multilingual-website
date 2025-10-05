<?php

namespace App\Http\Controllers\Admin\content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recruitment;

class RecruitmentAdminController extends Controller
{
    public function all(){
        $this
        ->seo()
        ->setTitle(' فرم های استخدام ');
        $recruitments = Recruitment::query();
        $recruitments = $recruitments->latest()->simplePaginate(20);
        return view('admin.content.recruitment.all' , compact('recruitments'));
    }

    public function details(Recruitment $recruitment){
        $this
        ->seo()
        ->setTitle(' جزئیات فرم استخدام ');
        return view('admin.content.recruitment.details' , compact('recruitment'));
    }
}
