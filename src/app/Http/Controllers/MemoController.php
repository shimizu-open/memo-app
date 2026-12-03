<?php

namespace App\Http\Controllers;

use App\Models\Memo;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemoController extends Controller
{
    /** 画像の入力エラーのメッセージ（日本語） */
    private const IMAGE_MESSAGES = [
        'image.image' => '画像のファイルを選んでください',
        'image.mimes' => 'jpg・png・webp の画像を選んでください',
        'image.max'   => '画像は 5MB までです',
    ];

    /** 一覧 */
    public function index()
    {
        $memos = Memo::with('tags')             // タグをまとめて先に読む（N+1対策。A-4で確かめます）
            ->withCount('comments')             // コメント数を comments_count として付ける
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(10);

        return view('memos.index', compact('memos'));
    }

    /** 作成フォーム */
    public function create()
    {
        $tags = Tag::orderBy('id')->get();

        return view('memos.create', compact('tags'));
    }

    /** 保存 */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'required|max:100',
            'body'     => 'required',
            'category' => 'required|in:private,work,study',
            'tags'     => 'array',
            'tags.*'   => 'exists:tags,id',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',   // 画像だけ・5MB まで
        ], self::IMAGE_MESSAGES);

        $memo = new Memo($validated);   // tags と image は $fillable に無いので、ここでは無視される

        if ($request->hasFile('image')) {
            // 置き場所（初めは storage/app/private、本番は S3）の memos/ に、ランダムな名前で置く
            $memo->image_path = $request->file('image')->store('memos');
        }

        $memo->save();
        $memo->tags()->sync($request->input('tags', []));   // チェックされたタグで、中間テーブルをそろえる

        return redirect()
            ->route('memos.show', $memo)
            ->with('success', '「'.$memo->title.'」を保存しました');
    }

    /** 詳細 */
    public function show(Memo $memo)
    {
        return view('memos.show', compact('memo'));
    }

    /** 編集フォーム */
    public function edit(Memo $memo)
    {
        $tags = Tag::orderBy('id')->get();

        return view('memos.edit', compact('memo', 'tags'));
    }

    /** 更新 */
    public function update(Request $request, Memo $memo)
    {
        $validated = $request->validate([
            'title'        => 'required|max:100',
            'body'         => 'required',
            'category'     => 'required|in:private,work,study',
            'tags'         => 'array',
            'tags.*'       => 'exists:tags,id',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_image' => 'boolean',
        ], self::IMAGE_MESSAGES);

        $oldPath = $memo->image_path;
        $memo->fill($validated);

        if ($request->hasFile('image')) {
            $memo->image_path = $request->file('image')->store('memos');   // 新しい画像に差し替える
        } elseif ($request->boolean('remove_image')) {
            $memo->image_path = null;                                      // 画像を外す
        }

        $memo->save();
        $memo->tags()->sync($request->input('tags', []));

        // DB を書き換えたあとで、古い画像を消す（先に消すと、DB の保存に失敗したとき、画像だけが無くなる）
        if ($oldPath && $oldPath !== $memo->image_path) {
            $this->deleteImage($oldPath);
        }

        return redirect()
            ->route('memos.show', $memo)
            ->with('success', '更新しました');
    }

    /** 削除 */
    public function destroy(Memo $memo)
    {
        $path = $memo->image_path;
        $memo->delete();

        // メモを消せたら、画像も消す
        if ($path) {
            $this->deleteImage($path);
        }

        return redirect()
            ->route('memos.index')
            ->with('success', '削除しました');
    }

    /** 画像を消す。消せなくても、メモの保存・削除は終わっているので、画面はエラーにせず、ログにだけ残す */
    private function deleteImage(string $path): void
    {
        try {
            Storage::delete($path);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}