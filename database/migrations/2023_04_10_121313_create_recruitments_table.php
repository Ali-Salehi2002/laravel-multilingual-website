<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recruitments', function (Blueprint $table) {
            $table->id();

            $table->tinyText('name');
            $table->tinyText('fathername');
            $table->bigInteger('shenasnamenumber');
            $table->smallInteger('birthday');
            $table->smallInteger('birthmonth');
            $table->smallInteger('birthyear');
            $table->bigInteger('codemeli');
            $table->Text('shenasnamedate');
            $table->tinyText('birthplace');
            $table->tinyText('religion');
            $table->boolean('marriage');
            $table->tinyText('nationality');
            $table->tinyInteger('children');
            $table->boolean('soldier');
            $table->Text('dissmissed')->nullable();

            $table->tinyText('degree');
            $table->tinyText('fildofstudy');
            $table->decimal('avragescore' , 4 , 2);
            $table->smallInteger('beginingdateday');
            $table->smallInteger('beginingdatemonth');
            $table->smallInteger('beginingdateyear');
            $table->smallInteger('endingdateday');
            $table->smallInteger('endingdatemonth');
            $table->smallInteger('endingdateyear');
            $table->tinyText('uniname');
            $table->tinyText('uniplace');

            $table->tinyText('foreignlanguage')->nullable();
            $table->tinyInteger('reading');
            $table->tinyInteger('writing');
            $table->tinyInteger('speaking');

            $table->tinyText('windows')->nullable();
            $table->tinyText('Access')->nullable();
            $table->tinyText('Excel')->nullable();
            $table->tinyText('word')->nullable();
            $table->tinyText('Internet')->nullable();
            $table->tinyText('PowerPoint')->nullable();
            $table->tinyText('type')->nullable();
            $table->tinyText('othercomputer')->nullable();
            $table->tinyText('curse')->nullable();
            $table->tinyText('cursedepartment')->nullable();
            $table->tinyText('cursetime')->nullable();
            $table->smallInteger('cursebeginingday')->nullable();
            $table->smallInteger('cursebeginingmonth')->nullable();
            $table->smallInteger('cursebeginingyear')->nullable();
            $table->smallInteger('curseendingday')->nullable();
            $table->smallInteger('curseendingmonth')->nullable();
            $table->smallInteger('curseendingyear')->nullable();
            $table->Text('cursedescription')->nullable();

            $table->boolean('sesonedworker');
            $table->tinyText('oldcompany')->nullable();
            $table->Text('oldactivity')->nullable();
            $table->smallInteger('oldbiginingday')->nullable();
            $table->smallInteger('oldbiginingmonth')->nullable();
            $table->smallInteger('oldbiginingyear')->nullable();
            $table->smallInteger('oldendingday')->nullable();
            $table->smallInteger('oldendingmonth')->nullable();
            $table->smallInteger('oldendingyear')->nullable();
            $table->tinyText('oldplace')->nullable();
            $table->Text('oldstop')->nullable();
            $table->bigInteger('oldsalary')->nullable();

            $table->smallInteger('startingdateday');
            $table->smallInteger('startingdatemonth');
            $table->smallInteger('startingdateyear');
            $table->boolean('workingtype');
            $table->bigInteger('salerydemand');
            $table->boolean('voucher');
            $table->tinyText('vouchesrname')->nullable();
            $table->Text('familarity');
            $table->Text('crimehistory')->nullable();
            $table->Text('helthsituation');

            $table->boolean('insuranced')->default(0);
            $table->mediumInteger('insurencetime')->nullable();
            $table->bigInteger('insurencenumber')->nullable();

            $table->tinyText('callmemberone');
            $table->tinyText('callmembertwo');
            $table->tinyText('callrelationone');
            $table->tinyText('callrelationtwo');
            $table->tinyText('calljobone');
            $table->tinyText('calljobtwo');
            $table->bigInteger('callone');
            $table->bigInteger('calltwo');

            $table->Text('homeaddress');
            $table->bigInteger('homenumber');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recruitments');
    }
};
