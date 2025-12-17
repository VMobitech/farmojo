<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AgriNews;
use App\Models\AppUser;

class PostController extends Controller
{
    public function show(Request $request)
    {
        
        $id = $request->query('id');
        // // echo $id;die;
        // $post = AgriNews::findOrFail($id);

        // print_r($post);die;
        // $user = null;
        // if ($post->user_id != 0) {
        //     $user = AppUser::find($post->user_id);
        // }

        return view('frontend.post', compact('id'));
    }
}
