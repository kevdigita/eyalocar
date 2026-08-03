<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Feedback;




class FeedbackController extends Controller
{
    public function list()
    {
        if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
        {
            $fs=DB::table('feedback')
            ->leftJoin('users','users.id','=','feedback.feedback_user')
            ->select('users.lastname','users.firstname','feedback.*')
            ->orderBy('feedback.id', 'desc')
            ->get();
        }
        else
        {
            $fs=DB::table('feedback')
            ->leftJoin('users','users.id','=','feedback.feedback_user')
            ->select('users.lastname','users.firstname','feedback.*')
            ->where('users.id',Auth::user()->id)
            ->orderBy('feedback.id', 'desc')
            ->get();
        }
        return view('pages.list-feedbacks',['f' => $fs]);
    }

    public function form()
    {
        return view('pages.form-feedbacks');
    }

    public function add(Request $request)
    {
        
        $status="";

        if(auth()->user()->role=="admin" or auth()->user()->role=="commercial")
        $status='Published';
        else
        $status='Pending';

        // INSERTION PROPREMENT DIT
        DB::insert('insert into feedback (feedback_content,feedback_user,feedback_status) values (?, ?, ?)', [$request->feedback_content, Auth::user()->id, $status]);
        // SAUVEGARDE
        

        if(Auth::user()->role=="admin" or auth()->user()->role=="commercial")
        {
            $fs=DB::table('feedback')
            ->leftJoin('users','users.id','=','feedback.feedback_user')
            ->select('users.lastname','users.firstname','feedback.*')
            ->orderBy('feedback.id', 'desc')
            ->get();
        }
        else
        {
            $fs=DB::table('feedback')
            ->leftJoin('users','users.id','=','feedback.feedback_user')
            ->select('users.lastname','users.firstname','feedback.*')
            ->where('users.id',Auth::user()->id)
            ->orderBy('feedback.id', 'desc')
            ->get();
        }
        return view('pages.list-feedbacks',['f' => $fs]);
    }

    
    public function publish(Request $request)
    {
        // INSERTION PROPREMENT DIT
        $feedback=Feedback::find($request->feedback_id);

        if(auth()->user()->role=="admin" or auth()->user()->role=="commercial")
        $feedback->feedback_status='Published';  
        $feedback->save();
        
        if(Auth::user()->role=="admin" or auth()->user()->role=="commercial")
        {
            $fs=DB::table('feedback')
            ->leftJoin('users','users.id','=','feedback.feedback_user')
            ->select('users.lastname','users.firstname','feedback.*')
            ->orderBy('feedback.id', 'desc')
            ->get();
        }
        else
        {
            $fs=DB::table('feedback')
            ->leftJoin('users','users.id','=','feedback.feedback_user')
            ->select('users.lastname','users.firstname','feedback.*')
            ->where('users.id',Auth::user()->id)
            ->orderBy('feedback.id', 'desc')
            ->get();
        }
        return view('pages.list-feedbacks',['f' => $fs]);
        
        
    }

}
