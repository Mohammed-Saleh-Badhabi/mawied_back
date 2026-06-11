<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('appointments:generate-weekly')
    ->wednesdays()
    ->at('23:40');



Schedule::command('backup:daily-custom')
    ->dailyAt('2:00')
    ->withoutOverlapping();



Schedule::command('backup:monthly-custom')
   ->monthlyOn(1, '1:00')
    ->withoutOverlapping();


Schedule::command('backup:yearly-custom')
   ->yearlyOn(12, 31, '23:30')
    ->withoutOverlapping();



Schedule::command('backup:clean')
    ->daily();
