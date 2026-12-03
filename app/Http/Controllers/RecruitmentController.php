<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recruitment;
use App\Support\PublicSite;

class RecruitmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $this
        ->seo()
        ->setTitle(PublicSite::title(__('site.nav.careers')));

        return view('recruitmentSuccess');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $this
        ->seo()
        ->setTitle(PublicSite::title(__('site.nav.careers')));

        return view('recruitment');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validData = $request->validate([
            'name' => 'required|max:255|min:2|string',
            'fathername' => 'required|max:255|min:2|string',
            'shenasnamenumber' => 'required|min:100|numeric',
            'birthday' => 'required|between:0,32|numeric',
            'birthmonth' => 'required|between:0,13|numeric',
            'birthyear' => 'required|between:1329,1403|numeric',
            'codemeli' => 'required||digits:10|numeric',
            'shenasnamedate' => 'required',
            'birthplace' => 'required|string|max:255',
            'religion' => 'required|string|max:255',
            'marriage' => 'required|boolean',
            'nationality' => 'required|string|max:255',
            'children' => 'required|max:24|numeric',
            'soldier' => 'required|boolean',
            'dissmissed' => 'required_unless:soldier,1',

            'degree' => 'required|string|max:255',
            'fildofstudy' => 'required|max:255',
            'avragescore' => 'required|max:20|min:0',
            'beginingdateday' => 'required|between:0,32|numeric',
            'beginingdatemonth' => 'required|between:0,13|numeric',
            'beginingdateyear' => 'required|between:1329,1403|numeric',
            'endingdateday' => 'required|between:0,32|numeric',
            'endingdatemonth' => 'required|between:0,13|numeric',
            'endingdateyear' => 'required|between:1329,1403|numeric',
            'uniname' => 'required|max:255',
            'uniplace' => 'required|max:255',

            'foreignlanguage' => 'max:255',
            'reading' => 'required_unless:foreignlanguage,null|max:100|min:0|numeric',
            'writing' => 'required_unless:foreignlanguage,null|max:100|min:0|numeric',
            'speaking' => 'required_unless:foreignlanguage,null|max:100|min:0|numeric',

            'windows' => 'string',
            'Access' => 'string',
            'Excel' => 'string',
            'word' => 'string',
            'Internet' => 'string',
            'PowerPoint' => 'string',
            'type' => 'string',
            'othercomputer' => 'string',
            'curse' => 'max:255',
            'cursedepartment' => 'required_unless:curse,null|max:255',
            'cursetime' => 'required_unless:curse,null|max:255',
            'cursebeginingday' => 'required|between:0,32|numeric',
            'cursebeginingmonth' => 'required_unless:curse,null|between:0,13|numeric',
            'cursebeginingyear' => 'required_unless:curse,null|between:1329,1403|numeric',
            'curseendingday' => 'required|between:0,32|numeric',
            'curseendingmonth' => 'required_unless:curse,null|between:0,13|numeric',
            'curseendingyear' => 'required_unless:curse,null|between:1329,1403|numeric',
            'cursedescription' => 'required_unless:curse,null',

            'sesonedworker' => 'required|boolean',
            'oldcompany' => 'max:255',
            'oldactivity' => 'required_if:sesonedworker,==,0',
            'oldbiginingday' => 'required|between:0,32|numeric',
            'oldbiginingmonth' => 'required_if:sesonedworker,==,0|between:0,13|numeric',
            'oldbiginingyear' => 'required_if:sesonedworker,==,0|between:1329,1403|numeric',
            'oldendingday' => 'required|between:0,32|numeric',
            'oldendingmonth' => 'required_if:sesonedworker,==,0|between:0,13|numeric',
            'oldendingyear' => 'required_if:sesonedworker,==,0|between:1329,1403|numeric',
            'oldplace' => 'required_if:sesonedworker,==,0|max:255',
            'oldstop' => 'required_if:sesonedworker,==,0',
            'oldsalary' => 'required_if:sesonedworker,==,0',

            'startingdateday' => 'required|between:0,32|numeric',
            'startingdatemonth' => 'required|between:0,13|numeric',
            'startingdateyear' => 'required|between:1329,1403|numeric',
            'workingtype' => 'required|boolean',
            'salerydemand' => 'required|numeric',
            'voucher' => 'required|boolean',
            'vouchesrname' => 'required_if:voucher,1|max:255',
            'familarity' => 'required',
            'crimehistory' => '',
            'helthsituation' => 'required',

            'insuranced' => 'boolean',
            'insurencetime' => 'required_unless:insuranced,null',
            'insurencenumber' => 'required_unless:insuranced,null',
          
            'callmemberone' => 'required|string|max:255',
            'callmembertwo' => 'required|string|max:255',
            'callrelationone' => 'required|string|max:255',
            'callrelationtwo' => 'required|string|max:255',
            'calljobone' => 'required|max:255',
            'calljobtwo' => 'required|max:255',
            'callone' => 'required|digits:11|numeric',
            'calltwo' => 'required|digits:11|numeric',

            'homeaddress' => 'required',
            'homenumber' => 'required|digits:11|numeric',

        ], [], app()->isLocale('en') ? __('recruitment.fields') : []);

        $product = Recruitment::create($validData);
        return redirect(PublicSite::route('site.recruitment'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
