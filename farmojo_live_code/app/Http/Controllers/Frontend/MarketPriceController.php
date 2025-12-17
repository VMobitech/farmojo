<?php 
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MarketPriceController extends Controller
{
    public function index()
    {
        return view('frontend.market_price');
    }
}





