<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReplyController extends Controller
{
    public function store(Request $request, Topic $topic)
    {
        $data = $request->validate(['body' => ['required', 'string']]);

        $topic->replies()->create([
            'user_id' => auth()->id(),
            'body' => $data['body'],
        ]);

        return redirect()->route('topics.show', $topic);
    }

    public function edit(Reply $reply)
    {
        Gate::authorize('update', $reply);

        return view('replies.edit', compact('reply'));
    }

    public function update(Request $request, Reply $reply)
    {
        Gate::authorize('update', $reply);

        $data = $request->validate(['body' => ['required', 'string']]);
        $reply->update($data);

        return redirect()->route('topics.show', $reply->topic_id);
    }

    public function destroy(Reply $reply)
    {
        Gate::authorize('delete', $reply);

        $topicId = $reply->topic_id;
        $reply->delete();

        return redirect()->route('topics.show', $topicId);
    }
}
