<?php 
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExportContact;
use App\Mail\ExportContactFormMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class AgriExportController extends Controller
{
    public function index()
    {
        return view('frontend.agri_export');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|numeric|digits_between:10,15',
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'is_interested' => 'required',
            'g-recaptcha-response' => 'required',
            
        ]);

        $linkPattern = '/\b(?:https?:\/\/|www\.|[a-z0-9-]+\.[a-z]{2,})(?:\/\S*)?/i';

        if (preg_match($linkPattern, $request->city) || preg_match($linkPattern, $request->district) || preg_match($linkPattern, $request->state)) {
            // Pretend success but skip DB + Email
            return redirect()->route('agri.export')->with('success', 'Your message has been sent successfully!');
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if (!$response->json('success')) {
            return back()->withErrors(['captcha' => 'reCAPTCHA verification failed.'])->withInput();
        }

        $exportcontact = ExportContact::create($request->only('name', 'email', 'phone', 'city', 'district', 'state', 'is_interested'));

        session([
            'contact_data' => $request->only('name', 'email', 'phone', 'city', 'district', 'state', 'is_interested')
        ]);

        Mail::to('support@farmojo.com')->send(new ExportContactFormMail($exportcontact));

        return redirect()->route('agri.export')->with('success', 'Your message has been sent successfully!');
    }
}


