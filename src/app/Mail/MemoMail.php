<?php

namespace App\Mail;

use App\Models\Memo;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class MemoMail extends Mailable
{
    /** 送るメモを受け取っておく（public にすると、メールの画面からそのまま使える） */
    public function __construct(public Memo $memo)
    {
    }

    /** 件名など（封筒） */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【メモ】'.$this->memo->title,
        );
    }

    /** 中身（どの画面を使うか） */
    public function content(): Content
    {
        return new Content(
            view: 'mail.memo',
        );
    }
}