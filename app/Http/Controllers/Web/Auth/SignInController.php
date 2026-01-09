<?php

namespace App\Http\Controllers\Web\Auth;

use App\Exceptions\ResponseException;
use App\Http\Controllers\Controller;
use App\Models\User\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SignInController extends Controller
{
    /**
     * Sign-in view Handler
     * 
     * @return \Illuminate\View\View
     */
    public function index() :View
    {
        return view('pages.auth.signIn.index');
    }

    /**
     * Sign-in data store handler
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request) :RedirectResponse
    {
        try {
            $username   = $request->username;
            $password   = $request->password;

            Auth::attempt(['employee_id' => $username, 'password' => $password]);
            Auth::attempt(['username' => $username, 'password' => $password]);

            if(!Auth::check())
                throw new ResponseException('Account did not match', 404);

            $user = User::with(['roles'])->find(Auth::id());
            session()->put('user', $user);

            return redirect()->route('dashboard');
        }catch(ResponseException $err) {
            return back()
                ->withErrors(['error' => $err->getErrors()]);
        }

    }
}
