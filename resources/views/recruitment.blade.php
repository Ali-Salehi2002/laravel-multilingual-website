@extends('layouts.app')

@use('App\Support\PublicSite')

@section('content')
    @include('partials._page_heading', ['heading' => __('site.nav.careers')])

    <section class="max-w-5xl mx-auto px-4 sm:px-6 py-12">
        <div class="bg-white rounded-xl border border-[#778da9]/20 p-5 sm:p-8 shadow-sm">
            <p class="mb-4 text-sm text-[#415a77]">{{ __('recruitment.calendar_hint') }}</p>

            @if ($errors->any())
                <ul class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 ps-8 list-disc text-sm text-red-800" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form action="{{ PublicSite::route('recruitment.store') }}" method="POST">
                @csrf

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.personal') }}</h2>

                <div class="grid gap-4 sm:grid-cols-12">
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="name">{{ __('recruitment.fields.name') }}</label>
                    <input type="text" dir="auto" value="{{ old('name') }}" name="name" id="name" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="fathername">{{ __('recruitment.fields.fathername') }}</label>
                    <input type="text" dir="auto" value="{{ old('fathername') }}" name="fathername" id="fathername" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="shenasnamenumber">{{ __('recruitment.fields.shenasnamenumber') }}</label>
                    <input type="number" value="{{ old('shenasnamenumber') }}" name="shenasnamenumber" id="shenasnamenumber" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="birthday">{{ __('recruitment.fields.birthday') }}</label>
                    <select class="recruitment-input" name="birthday" id="birthday">
                    @for ($i = 1; $i < 32; $i++)
                      <option value="{{ $i }}" {{ old('birthday') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="birthmonth">{{ __('recruitment.fields.birthmonth') }}</label>
                    <select class="recruitment-input" name="birthmonth" id="birthmonth">
                    @for ($i = 1; $i < 13; $i++)
                      <option value="{{ $i }}" {{ old('birthmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="birthyear">{{ __('recruitment.fields.birthyear') }}</label>
                    <select class="recruitment-input" name="birthyear" id="birthyear">
                    @for ($i = 1402; $i > 1329 ; $i--)
                      <option value="{{ $i }}" {{ old('birthyear') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="codemeli">{{ __('recruitment.fields.codemeli') }}</label>
                    <input type="number" value="{{ old('codemeli') }}" name="codemeli" id="codemeli" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="shenasnamedate">{{ __('recruitment.fields.shenasnamedate') }}</label>
                    <input type="text" dir="auto" value="{{ old('shenasnamedate') }}" name="shenasnamedate" id="shenasnamedate" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="birthplace">{{ __('recruitment.fields.birthplace') }}</label>
                    <input type="text" dir="auto" value="{{ old('birthplace') }}" name="birthplace" id="birthplace" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="religion">{{ __('recruitment.fields.religion') }}</label>
                    <input type="text" dir="auto" value="{{ old('religion') }}" name="religion" id="religion" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="marriage">{{ __('recruitment.fields.marriage') }}</label>
                  <select class="recruitment-input" name="marriage" id="marriage">
                    <option selected value="0" {{ old('marriage') == 0 ? 'selected': '' }}>{{ __('recruitment.options.single') }}</option>
                    <option value="1" {{ old('marriage') == 1 ? 'selected': '' }}>{{ __('recruitment.options.married') }}</option>
                  </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="nationality">{{ __('recruitment.fields.nationality') }}</label>
                    <input type="text" dir="auto" value="{{ old('nationality') }}" name="nationality" id="nationality" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="children">{{ __('recruitment.fields.children') }}</label>
                    <input type="number" value="{{ old('children') }}" name="children" id="children" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="soldier">{{ __('recruitment.fields.soldier') }}</label>
                  <select class="recruitment-input" name="soldier" id="soldier">
                    <option selected value="1" {{ old('soldier') == 1 ? 'selected': '' }}>{{ __('recruitment.options.served') }}</option>
                    <option value="0" {{ old('soldier') == 0 ? 'selected': '' }}>{{ __('recruitment.options.exempt') }}</option>
                  </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="dissmissed">{{ __('recruitment.fields.dissmissed') }}</label>
                    <input type="text" dir="auto" value="{{ old('dissmissed') }}" name="dissmissed" id="dissmissed" class="recruitment-input">
                  </div>
                </div>

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.education') }}</h2>

                <div class="grid gap-4 sm:grid-cols-12">
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="degree">{{ __('recruitment.fields.degree') }}</label>
                    <input type="text" dir="auto" value="{{ old('degree') }}" name="degree" id="degree" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="fildofstudy">{{ __('recruitment.fields.fildofstudy') }}</label>
                    <input type="text" dir="auto" value="{{ old('fildofstudy') }}" name="fildofstudy" id="fildofstudy" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="avragescore">{{ __('recruitment.fields.avragescore') }}</label>
                    <input type="text" dir="auto" value="{{ old('avragescore') }}" name="avragescore" id="avragescore" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="beginingdateday">{{ __('recruitment.fields.beginingdateday') }}</label>
                    <select class="recruitment-input" name="beginingdateday" id="beginingdateday">
                    @for ($i = 1; $i < 32; $i++)
                      <option value="{{ $i }}" {{ old('beginingdateday') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="beginingdatemonth">{{ __('recruitment.fields.beginingdatemonth') }}</label>
                    <select class="recruitment-input" name="beginingdatemonth" id="beginingdatemonth">
                    @for ($i = 1; $i < 13; $i++)
                      <option value="{{ $i }}" {{ old('beginingdatemonth') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="beginingdateyear">{{ __('recruitment.fields.beginingdateyear') }}</label>
                    <select class="recruitment-input" name="beginingdateyear" id="beginingdateyear">
                    @for ($i = 1402; $i > 1329 ; $i--)
                      <option value="{{ $i }}" {{ old('beginingdateyear') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="endingdateday">{{ __('recruitment.fields.endingdateday') }}</label>
                    <select class="recruitment-input" name="endingdateday" id="endingdateday">
                    @for ($i = 1; $i < 32; $i++)
                      <option value="{{ $i }}" {{ old('endingdateday') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="endingdatemonth">{{ __('recruitment.fields.endingdatemonth') }}</label>
                    <select class="recruitment-input" name="endingdatemonth" id="endingdatemonth">
                    @for ($i = 1; $i < 13; $i++)
                      <option value="{{ $i }}" {{ old('endingdatemonth') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="endingdateyear">{{ __('recruitment.fields.endingdateyear') }}</label>
                    <select class="recruitment-input" name="endingdateyear" id="endingdateyear">
                    @for ($i = 1402; $i > 1329 ; $i--)
                      <option value="{{ $i }}" {{ old('endingdateyear') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="uniname">{{ __('recruitment.fields.uniname') }}</label>
                    <input type="text" dir="auto" value="{{ old('uniname') }}" name="uniname" id="uniname" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="uniplace">{{ __('recruitment.fields.uniplace') }}</label>
                    <input type="text" dir="auto" value="{{ old('uniplace') }}" name="uniplace" id="uniplace" class="recruitment-input">
                  </div>
                </div>

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.languages') }}</h2>

                <div class="grid gap-4 sm:grid-cols-12">
                  <div class="sm:col-span-3">
                    <label class="recruitment-label" for="foreignlanguage">{{ __('recruitment.fields.foreignlanguage') }}</label>
                    <input type="text" dir="auto" value="{{ old('foreignlanguage') }}" name="foreignlanguage" id="foreignlanguage" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-3">
                    <label class="recruitment-label" for="reading">{{ __('recruitment.fields.reading') }}</label>
                    <select class="recruitment-input" name="reading" id="reading">
                    <option selected value="25" {{ old('reading') == 25 ? 'selected': '' }}>{{ __('recruitment.options.basic') }}</option>
                    <option value="50" {{ old('reading') == 50 ? 'selected': '' }}>{{ __('recruitment.options.intermediate') }}</option>
                    <option value="75" {{ old('reading') == 70 ? 'selected': '' }}>{{ __('recruitment.options.good') }}</option>
                    <option value="100" {{ old('reading') == 100 ? 'selected': '' }}>{{ __('recruitment.options.excellent') }}</option>
                    </select>
                  </div>
                  <div class="sm:col-span-3">
                    <label class="recruitment-label" for="writing">{{ __('recruitment.fields.writing') }}</label>
                    <select class="recruitment-input" name="writing" id="writing">
                    <option selected value="25" {{ old('writing') == 25 ? 'selected': '' }}>{{ __('recruitment.options.basic') }}</option>
                    <option value="50" {{ old('writing') == 50 ? 'selected': '' }}>{{ __('recruitment.options.intermediate') }}</option>
                    <option value="75" {{ old('writing') == 75 ? 'selected': '' }}>{{ __('recruitment.options.good') }}</option>
                    <option value="100" {{ old('writing') == 100 ? 'selected': '' }}>{{ __('recruitment.options.excellent') }}</option>
                    </select>
                  </div>
                  <div class="sm:col-span-3">
                    <label class="recruitment-label" for="speaking">{{ __('recruitment.fields.speaking') }}</label>
                    <select class="recruitment-input" name="speaking" id="speaking">
                    <option selected value="25" {{ old('speaking') == 25 ? 'selected': '' }}>{{ __('recruitment.options.basic') }}</option>
                    <option value="50" {{ old('speaking') == 50 ? 'selected': '' }}>{{ __('recruitment.options.intermediate') }}</option>
                    <option value="75" {{ old('speaking') == 75 ? 'selected': '' }}>{{ __('recruitment.options.good') }}</option>
                    <option value="100" {{ old('speaking') == 100 ? 'selected': '' }}>{{ __('recruitment.options.excellent') }}</option>
                    </select>
                  </div>
                </div>

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.computers') }}</h2>

                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="windows" id="windows" value="windowss" {{ old('windows') == 'windowss' ? 'checked': '' }}>
                  <label class="text-sm" for="windows">{{ __('recruitment.fields.windows') }}</label>
                </div>
                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="Access" id="Access" value="Accesss" {{ old('Access') == 'Accesss' ? 'checked': '' }}>
                  <label class="text-sm" for="Access">{{ __('recruitment.fields.Access') }}</label>
                </div>
                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="Excel" id="Excel" value="Excels" {{ old('Excel') == 'Excels' ? 'checked': '' }}>
                  <label class="text-sm" for="Excel">{{ __('recruitment.fields.Excel') }}</label>
                </div>
                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="word" id="word" value="words" {{ old('word') == 'words' ? 'checked' : '' }}>
                  <label class="text-sm" for="word">{{ __('recruitment.fields.word') }}</label>
                </div>
                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="Internet" id="Internet" value="Internets" {{ old('Internet') == 'Internets' ? 'checked' : '' }}>
                  <label class="text-sm" for="Internet">{{ __('recruitment.fields.Internet') }}</label>
                </div>
                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="PowerPoint" id="PowerPoint" value="PowerPoints" {{ old('PowerPoint') == 'PowerPoints' ? 'checked' : '' }}>
                  <label class="text-sm" for="PowerPoint">{{ __('recruitment.fields.PowerPoint') }}</label>
                </div>
                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="type" id="type" value="types" {{ old('type') == 'types' ? 'checked' : '' }}>
                  <label class="text-sm" for="type">{{ __('recruitment.fields.type') }}</label>
                </div>
                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="othercomputer" id="othercomputer" value="othercomputers" {{ old('othercomputer') == 'othercomputers' ? 'checked' : '' }}>
                  <label class="text-sm" for="othercomputer">{{ __('recruitment.fields.othercomputer') }}</label>
                </div>
                <p class="mt-4 mb-3 font-semibold">{{ __('recruitment.sections.training') }}</p>
                <div class="grid gap-4 sm:grid-cols-12">
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="curse">{{ __('recruitment.fields.curse') }}</label>
                    <input type="text" dir="auto" value="{{ old('curse') }}" name="curse" id="curse" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="cursedepartment">{{ __('recruitment.fields.cursedepartment') }}</label>
                    <input type="text" dir="auto" value="{{ old('cursedepartment') }}" name="cursedepartment" id="cursedepartment" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="cursetime">{{ __('recruitment.fields.cursetime') }}</label>
                    <input type="text" dir="auto" value="{{ old('cursetime') }}" name="cursetime" id="cursetime" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="cursebeginingday">{{ __('recruitment.fields.cursebeginingday') }}</label>
                    <select class="recruitment-input" name="cursebeginingday" id="cursebeginingday">
                    @for ($i = 1; $i < 32; $i++)
                      <option value="{{ $i }}" {{ old('cursebeginingday') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="cursebeginingmonth">{{ __('recruitment.fields.cursebeginingmonth') }}</label>
                    <select class="recruitment-input" name="cursebeginingmonth" id="cursebeginingmonth">
                    @for ($i = 1; $i < 13; $i++)
                      <option value="{{ $i }}" {{ old('cursebeginingmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="cursebeginingyear">{{ __('recruitment.fields.cursebeginingyear') }}</label>
                    <select class="recruitment-input" name="cursebeginingyear" id="cursebeginingyear">
                    @for ($i = 1402; $i > 1329 ; $i--)
                      <option value="{{ $i }}" {{ old('cursebeginingyear') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="curseendingday">{{ __('recruitment.fields.curseendingday') }}</label>
                    <select class="recruitment-input" name="curseendingday" id="curseendingday">
                    @for ($i = 1; $i < 32; $i++)
                      <option value="{{ $i }}" {{ old('curseendingday') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="curseendingmonth">{{ __('recruitment.fields.curseendingmonth') }}</label>
                    <select class="recruitment-input" name="curseendingmonth" id="curseendingmonth">
                    @for ($i = 1; $i < 13; $i++)
                      <option value="{{ $i }}" {{ old('curseendingmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="curseendingyear">{{ __('recruitment.fields.curseendingyear') }}</label>
                    <select class="recruitment-input" name="curseendingyear" id="curseendingyear">
                    @for ($i = 1402; $i > 1329 ; $i--)
                      <option value="{{ $i }}" {{ old('curseendingyear') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="cursedescription">{{ __('recruitment.fields.cursedescription') }}</label>
                    <input type="text" dir="auto" value="{{ old('cursedescription') }}" name="cursedescription" id="cursedescription" class="recruitment-input">
                  </div>
                </div>

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.work') }}</h2>

                <div class="grid gap-4 sm:grid-cols-12">
                  <div class="sm:col-span-12">
                  <label class="recruitment-label" for="sesonedworker">{{ __('recruitment.fields.sesonedworker') }}</label>
                    <select class="recruitment-input" name="sesonedworker" id="sesonedworker">
                      <option value="0" {{ old('sesonedworker') == 0 ? 'selected': '' }}>{{ __('recruitment.options.has_experience') }}</option>
                      <option value="1" {{ old('sesonedworker') == 1 ? 'selected': '' }}>{{ __('recruitment.options.no_experience') }}</option>
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="oldcompany">{{ __('recruitment.fields.oldcompany') }}</label>
                    <input type="text" dir="auto" value="{{ old('oldcompany') }}" name="oldcompany" id="oldcompany" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="oldactivity">{{ __('recruitment.fields.oldactivity') }}</label>
                    <input type="text" dir="auto" value="{{ old('oldactivity') }}" name="oldactivity" id="oldactivity" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="oldbiginingday">{{ __('recruitment.fields.oldbiginingday') }}</label>
                    <select class="recruitment-input" name="oldbiginingday" id="oldbiginingday">
                    @for ($i = 1; $i < 32; $i++)
                      <option value="{{ $i }}" {{ old('oldbiginingday') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="oldbiginingmonth">{{ __('recruitment.fields.oldbiginingmonth') }}</label>
                    <select class="recruitment-input" name="oldbiginingmonth" id="oldbiginingmonth">
                    @for ($i = 1; $i < 13; $i++)
                      <option value="{{ $i }}" {{ old('oldbiginingmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="oldbiginingyear">{{ __('recruitment.fields.oldbiginingyear') }}</label>
                    <select class="recruitment-input" name="oldbiginingyear" id="oldbiginingyear">
                    @for ($i = 1402; $i > 1329 ; $i--)
                      <option value="{{ $i }}" {{ old('oldbiginingyear') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-12"></div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="oldendingday">{{ __('recruitment.fields.oldendingday') }}</label>
                    <select class="recruitment-input" name="oldendingday" id="oldendingday">
                    @for ($i = 1; $i < 32; $i++)
                      <option value="{{ $i }}" {{ old('oldendingday') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="oldendingmonth">{{ __('recruitment.fields.oldendingmonth') }}</label>
                    <select class="recruitment-input" name="oldendingmonth" id="oldendingmonth">
                    @for ($i = 1; $i < 13; $i++)
                      <option value="{{ $i }}" {{ old('oldendingmonth') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="oldendingyear">{{ __('recruitment.fields.oldendingyear') }}</label>
                    <select class="recruitment-input" name="oldendingyear" id="oldendingyear">
                    @for ($i = 1402; $i > 1329 ; $i--)
                      <option value="{{ $i }}" {{ old('oldendingyear') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="oldplace">{{ __('recruitment.fields.oldplace') }}</label>
                    <input type="text" dir="auto" value="{{ old('oldplace') }}" name="oldplace" id="oldplace" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="oldstop">{{ __('recruitment.fields.oldstop') }}</label>
                    <input type="text" dir="auto" value="{{ old('oldstop') }}" name="oldstop" id="oldstop" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="oldsalary">{{ __('recruitment.fields.oldsalary') }}</label>
                    <input type="number" value="{{ old('oldsalary') }}" name="oldsalary" id="oldsalary" class="recruitment-input">
                  </div>
                </div>

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.questions') }}</h2>

                <div class="grid gap-4 sm:grid-cols-12">
                <div class="sm:col-span-4">
                  <label class="recruitment-label" for="startingdateday">{{ __('recruitment.fields.startingdateday') }}</label>
                    <select class="recruitment-input" name="startingdateday" id="startingdateday">
                    @for ($i = 1; $i < 32; $i++)
                      <option value="{{ $i }}" {{ old('startingdateday') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="startingdatemonth">{{ __('recruitment.fields.startingdatemonth') }}</label>
                    <select class="recruitment-input" name="startingdatemonth" id="startingdatemonth">
                    @for ($i = 1; $i < 13; $i++)
                      <option value="{{ $i }}" {{ old('startingdatemonth') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                  <label class="recruitment-label" for="startingdateyear">{{ __('recruitment.fields.startingdateyear') }}</label>
                    <select class="recruitment-input" name="startingdateyear" id="startingdateyear">
                    @for ($i = 1402; $i < 1404 ; $i++)
                      <option value="{{ $i }}" {{ old('startingdateyear') == $i ? 'selected': '' }}>{{$i}}</option>
                    @endfor
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="workingtype">{{ __('recruitment.fields.workingtype') }}</label>
                    <select class="recruitment-input" name="workingtype" id="workingtype">
                    <option selected value="0" {{ old('workingtype') == 0 ? 'selected': '' }}>{{ __('recruitment.options.part_time') }}</option>
                    <option value="1" {{ old('workingtype') == 1 ? 'selected': '' }}>{{ __('recruitment.options.full_time') }}</option>
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="salerydemand">{{ __('recruitment.fields.salerydemand') }}</label>
                    <input type="number" value="{{ old('salerydemand') }}" name="salerydemand" id="salerydemand" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="voucher">{{ __('recruitment.fields.voucher') }}</label>
                    <select class="recruitment-input" name="voucher" id="voucher">
                    <option selected value="0" {{ old('voucher') == 0 ? 'selected': '' }}>{{ __('recruitment.options.no') }}</option>
                    <option value="1" {{ old('voucher') == 1 ? 'selected': '' }}>{{ __('recruitment.options.yes') }}</option>
                    </select>
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="vouchesrname">{{ __('recruitment.fields.vouchesrname') }}</label>
                    <input type="text" dir="auto" value="{{ old('vouchesrname') }}" name="vouchesrname" id="vouchesrname" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-4">
                    <label class="recruitment-label" for="familarity">{{ __('recruitment.fields.familarity') }}</label>
                    <input type="text" dir="auto" value="{{ old('familarity') }}" name="familarity" id="familarity" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-12">
                    <label class="recruitment-label" for="crimehistory">{{ __('recruitment.fields.crimehistory') }}</label>
                    <input type="text" dir="auto" value="{{ old('crimehistory') }}" name="crimehistory" id="crimehistory" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-12">
                    <label class="recruitment-label" for="helthsituation">{{ __('recruitment.fields.helthsituation') }}</label>
                    <input type="text" dir="auto" value="{{ old('helthsituation') }}" name="helthsituation" id="helthsituation" class="recruitment-input">
                  </div>
                </div>

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.insurance') }}</h2>
                <p class="mb-3 text-sm text-[#415a77]">{{ __('recruitment.insurance_note') }}</p>
                <div class="inline-flex items-center gap-2 me-4 mb-3">
                  <input class="rounded border-[#778da9] text-[#1b263b]" type="checkbox" name="insuranced" id="insuranced" value="1" {{ old('insuranced') == 1 ? 'checked' : '' }}>
                  <label class="text-sm" for="insuranced">{{ __('recruitment.fields.insuranced') }}</label>
                </div>
                <div class="grid gap-4 sm:grid-cols-12">
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="insurencetime">{{ __('recruitment.fields.insurencetime') }}</label>
                    <input type="number" value="{{ old('insurencetime') }}" name="insurencetime" id="insurencetime" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="insurencenumber">{{ __('recruitment.fields.insurencenumber') }}</label>
                    <input type="number" value="{{ old('insurencenumber') }}" name="insurencenumber" id="insurencenumber" class="recruitment-input">
                  </div>
                </div>

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.references') }}</h2>

                <div class="grid gap-4 sm:grid-cols-12">
                  <p class="sm:col-span-12 text-sm text-[#415a77]"> {{ __('recruitment.reference_note') }}</p>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="callmemberone">{{ __('recruitment.fields.callmemberone') }}</label>
                    <input type="text" dir="auto" value="{{ old('callmemberone') }}" name="callmemberone" id="callmemberone" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="callmembertwo">{{ __('recruitment.fields.callmembertwo') }}</label>
                    <input type="text" dir="auto" value="{{ old('callmembertwo') }}" name="callmembertwo" id="callmembertwo" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="callrelationone">{{ __('recruitment.fields.callrelationone') }}</label>
                    <input type="text" dir="auto" value="{{ old('callrelationone') }}" name="callrelationone" id="callrelationone" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="callrelationtwo">{{ __('recruitment.fields.callrelationtwo') }}</label>
                    <input type="text" dir="auto" value="{{ old('callrelationtwo') }}" name="callrelationtwo" id="callrelationtwo" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="calljobone">{{ __('recruitment.fields.calljobone') }}</label>
                    <input type="text" dir="auto" value="{{ old('calljobone') }}" name="calljobone" id="calljobone" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="calljobtwo">{{ __('recruitment.fields.calljobtwo') }}</label>
                    <input type="text" dir="auto" value="{{ old('calljobtwo') }}" name="calljobtwo" id="calljobtwo" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="callone">{{ __('recruitment.fields.callone') }}</label>
                    <input type="text" dir="ltr" pattern="09(0[1-2]|1[0-9]|3[0-9]|2[0-1])-?[0-9]{3}-?[0-9]{4}" value="{{ old('callone') }}" name="callone" id="callone" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-6">
                    <label class="recruitment-label" for="calltwo">{{ __('recruitment.fields.calltwo') }}</label>
                    <input type="text" dir="ltr" pattern="09(0[1-2]|1[0-9]|3[0-9]|2[0-1])-?[0-9]{3}-?[0-9]{4}" value="{{ old('calltwo') }}" name="calltwo" id="calltwo" class="recruitment-input">
                  </div>
                </div>

                <h2 class="mt-8 pt-6 mb-4 border-t border-[#778da9]/20 font-bold text-lg">{{ __('recruitment.sections.address') }}</h2>

                <div class="grid gap-4 sm:grid-cols-12">
                  <div class="sm:col-span-12">
                    <label class="recruitment-label" for="homeaddress">{{ __('recruitment.fields.homeaddress') }}</label>
                    <input type="text" dir="auto" value="{{ old('homeaddress') }}" name="homeaddress" id="homeaddress" class="recruitment-input">
                  </div>
                  <div class="sm:col-span-12">
                    <label class="recruitment-label" for="homenumber">{{ __('recruitment.fields.homenumber') }}</label>
                    <input type="text" dir="ltr" pattern="^0[0-9]{2,}[0-9]{7,}$" value="{{ old('homenumber') }}" name="homenumber" id="homenumber" class="recruitment-input">
                  </div>
                </div>
                <div class="mt-8">
                  <button class="w-full rounded-lg bg-[#1b263b] px-5 py-3 font-semibold text-white hover:bg-[#0d1b2a] transition-colors" type="submit">{{ __('recruitment.submit') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
