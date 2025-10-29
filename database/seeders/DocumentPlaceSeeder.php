<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DocumentPlace;

class DocumentPlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $places = [
            [
                'name' => 'دفتر مدیریت',
                'description' => 'دفتر مدیر عامل',
            ],
            [
                'name' => 'گاوصندوق',
                'description' => 'گاوصندوق اصلی شرکت',
            ],
            [
                'name' => 'دفتر حسابداری',
                'description' => 'بخش حسابداری و مالی',
            ],
            [
                'name' => 'دفتر فنی',
                'description' => 'بخش فنی و مهندسی',
            ],
            [
                'name' => 'انبار اسناد',
                'description' => 'انبار مرکزی اسناد و مدارک',
            ],
            [
                'name' => 'دفتر منابع انسانی',
                'description' => 'بخش منابع انسانی',
            ],
        ];

        foreach ($places as $place) {
            DocumentPlace::create($place);
        }
    }
}

