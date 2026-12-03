<?php

namespace App\Http\Controllers;

use App\Models\Memo;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    /** リマインダーを設定（無ければ作る・あれば上書き） */
    public function update(Request $request, Memo $memo)
    {
        $validated = $request->validate([
            'remind_at' => 'required|date',
        ]);

        // 時刻を変えたら、もう一度送れるように「送ったしるし」を消しておく
        $memo->reminder()->updateOrCreate([], $validated + ['notified_at' => null]);

        return redirect()
            ->route('memos.show', $memo)
            ->with('success', 'リマインダーを設定しました');
    }

    /** リマインダーを解除 */
    public function destroy(Memo $memo)
    {
        $memo->reminder()->delete();

        return redirect()
            ->route('memos.show', $memo)
            ->with('success', 'リマインダーを解除しました');
    }
}