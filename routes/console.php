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
    $translator = app(PublicContentTranslations::class);
    $provider = $translator->configuredProvider();
    if ($provider === null) {
        $this->error('Set LIBRETRANSLATE_URL in .env and refresh the Laravel configuration cache.');
        return 1;
    }

    $name = $provider === 'libretranslate' ? 'LibreTranslate' : 'Google Cloud Translation';
    $sample = 'سلام';
    try {
        $response = $translator->requestTranslations($provider, [$sample]);
    } catch (ConnectionException) {
        $this->error('The server could not reach '.$name.'.');
        return 1;
    }

    $text = $translator->translatedTexts($provider, $response)[0] ?? null;
    if (!is_string($text) || trim($text) === '' || trim($text) === $sample) {
        $this->error($name.' did not return a translation (HTTP '.$response->status().').');
        return 1;
    }

    $this->info($name.' returned a Persian-to-English translation: '.$text);
    return 0;
})->purpose('Check the configured Persian-to-English translation service');
