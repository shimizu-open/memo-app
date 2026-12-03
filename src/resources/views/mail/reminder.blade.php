<!DOCTYPE html>
<html lang="ja">
<body style="font-family: sans-serif; line-height: 1.7">
  <p>⏰ {{ $reminder->remind_at->format('Y-m-d H:i') }} のリマインダーです。</p>
  <h2>{{ $reminder->memo->title }}</h2>
  <p style="white-space: pre-wrap">{{ $reminder->memo->body }}</p>
  <p><a href="{{ route('memos.show', $reminder->memo) }}">メモアプリで開く</a></p>
</body>
</html>