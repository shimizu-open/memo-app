<?php

namespace App\Console\Commands;

use App\Mail\ReminderMail;
use App\Models\Reminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendReminders extends Command
{
    /** コマンドの名前（php artisan reminders:send で動く） */
    protected $signature = 'reminders:send';

    protected $description = '時刻が来たリマインダーを、メールで送る';

    public function handle(): int
    {
        $to = config('memo.mail_to');

        if (! $to) {
            $this->warn('MEMO_MAIL_TO が設定されていないので、送りません');

            return self::SUCCESS;
        }

        // 時刻が来ていて、まだ送っていないものだけ
        $reminders = Reminder::with('memo')
            ->whereNull('notified_at')
            ->where('remind_at', '<=', now())
            ->get();

        foreach ($reminders as $reminder) {
            Mail::to($to)->send(new ReminderMail($reminder));

            // 送ったしるし。次の回（1分後）に、同じものをもう一度送らないように
            $reminder->update(['notified_at' => now()]);

            $this->info('送りました：'.$reminder->memo->title);
        }

        return self::SUCCESS;
    }
}