<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|min:3|max:1000',
        ]);
        
        $comment = new Comment();
        $comment->user_id = auth()->id();
        $comment->exhibit_id = $id;
        $comment->content = $request->content;
        $comment->status = 'pending';
        $comment->save();
        
        return redirect()->back()->with('success', 'Комментарий отправлен на модерацию');
    }
}