<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Task;

class CommentController extends Controller
{
    // коментарі однієї задачі
    public function index(Task $task)
    {
        $comments = $task->comments()->paginate(10);

        return CommentResource::collection($comments);
    }

    // новий коментар до задачі
    public function store(StoreCommentRequest $request, Task $task)
    {
        $comment = $task->comments()->create($request->validated());

        return new CommentResource($comment);
    }

    // один коментар
    public function show(Comment $comment)
    {
        return new CommentResource($comment);
    }

    // оновлення коментаря
    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $comment->update($request->validated());

        return new CommentResource($comment);
    }

    // видалення коментаря
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return response()->noContent();
    }
}