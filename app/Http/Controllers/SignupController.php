<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use App\Models\User;

class SignupController extends Controller
{
     public function index()
    {
        return view ('signup');
    }
    public function signup(Request $request)
{
    $validator = Validator::make($request->all(), [
        'full_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'address' => 'required|string|max:255',
        'password' => 'required|string|min:8|confirmed',
        'application_letter' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    $applicationLetterPath = $request->file('application_letter')->store('application_letters', 'public');
    $resumePath = $request->file('resume')->store('resumes', 'public');

    $user = User::create([
        'full_name' => $request->input('full_name'),
        'email' => $request->input('email'),
        'address' => $request->input('address'),
        'password' => bcrypt($request->input('password')),
        'role_as' => 'job_seeker',
        'status' => 'inactive',
        'application_letter' => $applicationLetterPath,
        'resume' => $resumePath,
    ]);

    if ($user) {
        event(new Registered($user));
        return redirect()->route('signin')->with('success', 'You are registered! Please verify your email.');
    }

    return redirect()->route('signup')->with('error', 'Failed to create user.');
}

}
