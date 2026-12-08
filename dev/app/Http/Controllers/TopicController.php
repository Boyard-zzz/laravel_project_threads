<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TopicController extends Controller
{
    public function show(Topic $topic)
    {
        $topic->load(['user', 'thread', 'replies.user']);

        return view('topics.show', compact('topic'));
    }

    public function create(Thread $thread)
    {
        return view('topics.create', compact('thread'));
    }

    public function edit(Topic $topic)
    {
        Gate::authorize('update', $topic);

        return view('topics.edit', compact('topic'));
    }

    public function update(Request $request, Topic $topic)
    {
        Gate::authorize('update', $topic);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $topic->update($data);

        return redirect()->route('topics.show', $topic);
    }

    public function store(Request $request, Thread $thread)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $topic = $thread->topics()->create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'body' => $data['body'],
        ]);

        return redirect()->route('topics.show', $topic);
    }

    public function destroy(Topic $topic)
    {
        Gate::authorize('delete', $topic);

        $threadId = $topic->thread_id;
        $topic->delete();

        return redirect()->route('threads.show', $threadId);
    }
}
