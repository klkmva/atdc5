<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Member;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;
use App\Mail\AdhRevival;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $members = Member::where('date', '=', today()->subWeek())->get();
    foreach ($members as $member) {
        if ($member->email) {
            Mail::to($member->email)->send(new AdhRevival($member));
        }
    }
})->daily();
