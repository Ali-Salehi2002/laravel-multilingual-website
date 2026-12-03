<?php

use App\Support\PublicContentTranslations;
use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('translation:check', function () {
    $apiKey = config('services.google_translate.key');
    if (blank($apiKey)) {
        $this->error('GOOGLE_TRANSLATE_API_KEY is missing from the active Laravel configuration.');
        return 1;
    }

    try {
        $response = app(PublicContentTranslations::class)->requestTranslations($apiKey, ['سلام']);
    } catch (ConnectionException) {
        $this->error('The server could not reach Google Cloud Translation.');
        return 1;
    }

    if (!$response->successful() || blank($response->json('data.translations.0.translatedText'))) {
        $this->error('Google Cloud Translation did not return a translation (HTTP '.$response->status().').');
        return 1;
    }

    $this->info('Google Cloud Translation returned a Persian-to-English translation.');
    return 0;
})->purpose('Check the configured Persian-to-English translation service');
