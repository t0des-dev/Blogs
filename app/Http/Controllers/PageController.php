<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class PageController extends Controller
{
    public function about()
    {
        return view('about');
    }
        public function contact()
    {
        return view('contact');
    }

    public function sendContact(ContactRequest $request)
    {
       
        Contact::create([
             'name' => $request->name,
             'message' => $request->message
        ]);
       


    
        
        return redirect()->back()->with('success', 'save avec success');
    }
}
