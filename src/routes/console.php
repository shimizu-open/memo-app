<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// 1分ごとに、時刻が来たリマインダーを送る
// onOneServer：サーバーが何台あっても、そのうち1台だけで動かす（同じメールが台数分届かないように）
// withoutOverlapping：前の回が終わっていなければ、次の回を始めない
Schedule::command('reminders:send')->everyMinute()->onOneServer()->withoutOverlapping();