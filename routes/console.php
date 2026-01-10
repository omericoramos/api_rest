<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('sanctum:prune-expired')->daily();

// Se você criou o comando refresh-tokens:prune
Schedule::command('refresh-tokens:prune --days=30')
    ->daily()
    ->withoutOverlapping();
