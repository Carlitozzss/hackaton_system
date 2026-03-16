<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        return view('dashboard');
    }

    public function showSignIn() { 
        return view('admin.signIn_form'); 
    }

    public function showSignUp()
    {
        return view('admin.signUp_form'); 
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // 1. Validate based on the templated table columns
        $attributes = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        // 2. Create the user using the Model
        $user = User::create([
            'name' => explode('@', $attributes['email'])[0],
            'email' => $attributes['email'],
            'password' => Hash::make($attributes['password']),
        ]);

        // 3. Log them in
        Auth::login($user);

        return redirect('/signUp')->with('success', 'Account Created! Sign In Now!.');

    }


    public function authenticate(Request $request)
    {
        // 1. Validate the input from the Sign In form
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Auth::attempt does the heavy lifting:
        // It finds the user by email, grabs the salt/hash, 
        // and verifies if the password matches.
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Security best practice

            return redirect('/dashboard')->with('success', 'Welcome back!');
        }

        // 3. If it fails, send them back with an error
        return back()->withErrors([
            'password' => 'The provided credentials do not match our records.',
        ]);
    }
    public function uploadDocu(){
        return view('upload_docu');
    }

    public function liveTracking(){
        return view('live_tracking');
    }

    public function liveTrackingProcess(){
        return view('live_tracking_process');
    }
    
    public function archiveCategory(){
        return view('archive_category');
    }
            
    public function settings(){
        return view('settings');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function logout(Request $request)
    {
        // 1. Log the user out of the application
        Auth::logout();

        // 2. Invalidate the user's session (clears all data)
        $request->session()->invalidate();

        // 3. Regenerate the CSRF token (prevents session fixation attacks)
        $request->session()->regenerateToken();

        // 4. Send them back to the login/landing page with a message
        return redirect('/')->with('success', 'You have been logged out safely.');
    }
}