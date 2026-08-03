<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

use App\Models\Guide;
use App\Models\GuideReview;

class GuideReviewController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guide_id' => 'required|exists:guides,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        if ($validator->fails())
            return back()->withErrors($validator);

        GuideReview::create([
            'guide_id' => $request->guide_id,
            'user_id' => Auth::user()->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect('/guide/'.$request->guide_id)->with('success', 'Merci pour votre avis!');
    }
}
