<?php

namespace App\Http\Controllers;

use App\Mail\MemoMail;
use App\Models\Memo;
use Illuminate\Support\Facades\Mail;

class MemoMailController extends Controller
{
    /** このメモを、自分（MEMO_MAIL_TO）にメールで送る */
    public function store(Memo $memo)
    {
        $to = config('memo.mail_to');

        if (! $to) {
            return redirect()
                ->route('memos.show', $memo)
                ->with('success', '送り先（.env の MEMO_MAIL_TO）が設定されていないので、送れませんでした');
        }

        Mail::to($to)->send(new MemoMail($memo));

        return redirect()
            ->route('memos.show', $memo)
            ->with('success', 'メールで送りました（送り先：'.$to.'）');
    }
}