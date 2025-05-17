<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recruitment extends Model
{
    protected $fillable = [
        'name',
        'fathername',
        'shenasnamenumber',
        'birthday',
        'birthmonth',
        'birthyear',
        'codemeli',
        'shenasnamedate',
        'birthplace',
        'religion',
        'marriage',
        'nationality',
        'children',
        'soldier',
        'dissmissed',

        'degree',
        'fildofstudy',
        'avragescore',
        'beginingdateday',
        'beginingdatemonth',
        'beginingdateyear',
        'endingdateday',
        'endingdatemonth',
        'endingdateyear',
        'endingdate',
        'uniname',
        'uniplace',

        'foreignlanguage',
        'reading',
        'writing',
        'speaking',

        'windows',
        'Access',
        'Excel',
        'word',
        'Internet',
        'PowerPoint',
        'type',
        'othercomputer',
        'curse',
        'cursedepartment',
        'cursetime',
        'cursebeginingday',
        'cursebeginingmonth',
        'cursebeginingyear',
        'curseendingday',
        'curseendingmonth',
        'curseendingyear',
        'cursedescription',

        'sesonedworker',
        'oldcompany',
        'oldactivity',
        'oldbiginingday',
        'oldbiginingmonth',
        'oldbiginingyear',
        'oldendingday',
        'oldendingmonth',
        'oldendingyear',
        'oldplace',
        'oldstop',
        'oldsalary',

        'startingdateday',
        'startingdatemonth',
        'startingdateyear',
        'workingtype',
        'salerydemand',
        'voucher',
        'vouchesrname',
        'familarity',
        'crimehistory',
        'helthsituation',

        'insuranced',
        'insurencetime',
        'insurencenumber',

        'callmemberone',
        'callmembertwo',
        'callrelationone',
        'callrelationtwo',
        'calljobone',
        'calljobtwo',
        'callone',
        'calltwo',

        'homeaddress',
        'homenumber',

    ];
}
