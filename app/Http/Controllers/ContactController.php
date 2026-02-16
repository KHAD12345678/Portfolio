<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // GET
    public function index(){
        return view('contact');
    }

    // POST
    public function send(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'message'=>'required'
        ]);

        $data = $request->only('name','email','message');

        Mail::to('khadija90gougou@gmail.com')->send(new ContactFormMail($data));

        return back()->with('success','Message envoyé avec succès !');
    }
}