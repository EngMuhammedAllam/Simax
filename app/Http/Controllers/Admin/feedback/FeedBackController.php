<?php

namespace App\Http\Controllers\Admin\feedback;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\FeedBack;
use Illuminate\Http\Request;


class FeedBackController extends Controller
{
    public function index(){
        $feedbacks = FeedBack::latest('id')->get();
        $comments = Comment::latest('id')->get();
        return view('pages.Admin.feedback.index',compact('feedbacks','comments'));
    }

    public function update(Request $request){
        try {
            $feedback = FeedBack::findOrfail($request->id);
            $feedback->update([
                "status" => true
            ]);
            return  redirect()->back()->with('info', "rate Accepted Successfully");
        }catch (\Exception $ex){
            return redirect()->back()->with('error','there are error on data');
        }
    }

    public function UpdateComment(Request $request){
        try {
            $comment = Comment::findOrFail($request->id);
            $comment->update([
                "status" => true
            ]);
            return  redirect()->back()->with('info', "Comment Accepted Successfully");
        }catch (\Exception $ex){
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    public function delete(Request $request){
        try {
            $comment = Comment::findOrfail($request->id);
            $comment->delete();
            return redirect()->back()->with('info','Commented Deleted');
        }catch (\Exception $ex){
            return redirect()->back()->with('error','there are error on data');
        }
    }
}
