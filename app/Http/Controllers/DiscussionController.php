<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\DiscussionPost;
use App\DiscussionReply;
use App\DiscussionAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DiscussionController extends Controller
{
    private function isAdmin()
    {
        return in_array(Auth::user()->user_type, [
            'admin',
            'super_admin'
        ]);
    }

    private function validateAttachments(Request $request)
    {
        $request->validate([
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => [
                'file',
                'max:10240',
                'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,zip,rar'
            ],
        ]);
    }

    private function saveAttachments(Request $request, $parent, $type)
    {
        if (!$request->hasFile('attachments')) {
            return;
        }

        foreach ($request->file('attachments') as $file) {
            $path = $file->store('discussion-attachments', 'local');

            DiscussionAttachment::create([
                'post_id' => $type === 'post' ? $parent->id : null,
                'reply_id' => $type === 'reply' ? $parent->id : null,
                'user_id' => Auth::id(),
                'file_path' => $path,
                'original_name' => $this->sanitizeUploadFilename(
                    $file->getClientOriginalName()
                ),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    public function index()
    {
        $posts = DiscussionPost::with([
            'user',
            'attachments',
            'replies'
        ])
            ->withCount('replies')
            ->orderByDesc('is_announcement')
            ->latest()
            ->paginate(20);

        return view('discussion.index', compact('posts'));
    }

    public function store(Request $request)
    {

        if (!$this->canWrite()) {
            abort(403);
        }
        $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string|max:5000',
            'is_announcement' => 'nullable|boolean',
        ]);

        $this->validateAttachments($request);

        $announcement = $request->input('is_announcement') == '1';

        if ($announcement && !$this->isAdmin()) {
            abort(403);
        }

        $post = DiscussionPost::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
            'is_announcement' => $announcement,
        ]);

        $this->saveAttachments($request, $post, 'post');
        

        return redirect()
            ->route('discussion.index')
            ->with('flash_success', 'Publication envoyée avec succès.');
    }

    public function reply(Request $request, $postId)
    {
        if (!$this->canWrite()) {
            abort(403);
        }

        $request->validate([
            'content' => 'required|string|max:3000',
        ]);

        $this->validateAttachments($request);

        $post = DiscussionPost::findOrFail($postId);

        $reply = DiscussionReply::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        $this->saveAttachments($request, $reply, 'reply');

        return redirect()
            ->route('discussion.index')
            ->with('flash_success', 'Réponse envoyée avec succès.');
    }

    public function destroy($discussionPostId)
    {
        if (!$this->canWrite()) {
            abort(403);
        }
        $post = DiscussionPost::findOrFail($discussionPostId);

        $isOwner = $post->user_id == Auth::id();

        if (!$isOwner && !$this->isAdmin()) {
            abort(403);
        }

        foreach ($post->attachments as $attachment) {
            Storage::disk('local')->delete($attachment->file_path);
            $attachment->delete();
        }

        foreach ($post->replies as $reply) {
            foreach ($reply->attachments as $attachment) {
                Storage::disk('local')->delete($attachment->file_path);
                $attachment->delete();
            }
        }

        $post->delete();

        return redirect()
            ->route('discussion.index')
            ->with('flash_success', 'Publication supprimée.');
    }

    public function destroyReply($replyId)
    {
        if (!$this->canWrite()) {
            abort(403);
        }
        $reply = DiscussionReply::findOrFail($replyId);

        $isOwner = $reply->user_id == Auth::id();

        if (!$isOwner && !$this->isAdmin()) {
            abort(403);
        }

        foreach ($reply->attachments as $attachment) {
            Storage::disk('local')->delete($attachment->file_path);
            $attachment->delete();
        }

        $reply->delete();

        return redirect()
            ->route('discussion.index')
            ->with('flash_success', 'Réponse supprimée.');
    }

    public function previewAttachment($fileId)
    {
        $attachment = DiscussionAttachment::findOrFail($fileId);

        if (!Storage::disk('local')->exists($attachment->file_path)) {
            abort(404, 'Attachment file not found.');
        }

        $path = Storage::disk('local')->path($attachment->file_path);

        return response()->file($path);
    }

    public function downloadAttachment($fileId)
    {
        $attachment = DiscussionAttachment::findOrFail($fileId);

        if (!Storage::disk('local')->exists($attachment->file_path)) {
            abort(404, 'Attachment file not found.');
        }

        return Storage::disk('local')->download(
            $attachment->file_path,
            $attachment->original_name
        );
    }

    private function canWrite()
    {
        return in_array(Auth::user()->user_type, [
            'admin',
            'super_admin',
            'teacher'
        ]);
    }
    private function sanitizeUploadFilename($filename)
    {
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $name = pathinfo($filename, PATHINFO_FILENAME);

        $name = Str::ascii($name);

        $name = preg_replace('/[^A-Za-z0-9_-]+/', '_', $name);
        $name = preg_replace('/_+/', '_', $name);
        $name = trim($name, '_-');

        if ($name === '') {
            $name = 'file';
        }

        $extension = preg_replace('/[^A-Za-z0-9]/', '', $extension);

        return $name . ($extension ? '.' . strtolower($extension) : '');
    }
   
}
