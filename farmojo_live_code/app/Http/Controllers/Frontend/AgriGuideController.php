<?php 
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AgriGuideController extends Controller
{
    public function index()
    {
        return view('frontend.agri_guide');
    }
}



