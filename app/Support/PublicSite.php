<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class PublicSite
{
    public const NAVIGATION = [
        'site.home' => 'home',
        'site.projects' => 'projects',
        'site.blogs' => 'blogs',
        'concrete' => 'concrete',
        'site.about' => 'about',
        'site.contact' => 'contact',
    ];

    public static function route(string $name, array $parameters = []): string
    {
        $localizedName = app()->isLocale('en') ? 'en.'.$name : $name;

        return route($localizedName, $parameters);
    }

    public static function title(string $page): string
    {
        return __('site.page_title', ['company' => __('site.company'), 'page' => $page]);
    }

    public static function alternateUrl(Request $request): ?string
    {
        $current = $request->route();
        $name = $current?->getName();

        if (! $name) {
            return null;
        }

        $alternate = str_starts_with($name, 'en.') ? substr($name, 3) : 'en.'.$name;

        if (! Route::has($alternate)) {
            return null;
        }

        return route($alternate, $current->parameters() + $request->query());
    }

    public static function articleDate(?CarbonInterface $date, bool $withYear = false): string
    {
        if ($date === null) {
            return '';
        }

        if (app()->isLocale('en')) {
            return $date->format($withYear ? 'F j, Y' : 'F j');
        }

        return jdate($date)->format($withYear ? 'd B Y' : 'd B');
    }
}
