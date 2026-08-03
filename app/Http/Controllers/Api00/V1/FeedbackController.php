<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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
        
        $fs=DB::table('feedback')
        ->leftJoin('users','users.id','=','feedback.feedback_user')
        ->select('users.lastname','users.firstname','feedback.*')
        ->where('users.id',Auth::user()->id)
        ->orderBy('feedback.id', 'desc')
        ->get();
        
        return response()->json(["data"=>['f' => $fs]],200);
    }

    public function form()
    {
        return response()->json(["data"=>['message' => 'Formulaire d\'ajout de réaction!']]);
    }

    public function add(Request $request)
    {
        $status="";
        $status='Pending';

        // INSERTION PROPREMENT DIT
        DB::insert('insert into feedback (feedback_content,feedback_user,feedback_status) values (?, ?, ?)', [$request->feedback_content, Auth::user()->id, $status]);
        // SAUVEGARDE
    
        $fs=DB::table('feedback')
        ->leftJoin('users','users.id','=','feedback.feedback_user')
        ->select('users.lastname','users.firstname','feedback.*')
        ->where('users.id',Auth::user()->id)
        ->orderBy('feedback.id', 'desc')
        ->get();
        // Retour a la liste des feedbacks
        return response()->json(["data"=>['f' => $fs,]],200);
    }
}
