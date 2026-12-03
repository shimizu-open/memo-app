<!DOCTYPE html>
<html lang="ja">
<body style="font-family: sans-serif; line-height: 1.7">
  <h2>{{ $memo->title }}</h2>
  <p style="white-space: pre-wrap">{{ $memo->body }}</p>
  <p style="color: #6b7280; font-size: 12px">
    作成 {{ $memo->created_at->format('Y-m-d H:i') }}／更新 {{ $memo->updated_at->format('Y-m-d H:i') }}
  </p>
  <p><a href="{{ route('memos.show', $memo) }}">メモアプリで開く</a></p>
</body>
</html>