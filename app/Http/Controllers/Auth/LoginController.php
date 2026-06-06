<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Redirección después del login.
     */
    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /*
    |--------------------------------------------------------------------------
    | GOOGLE
    |--------------------------------------------------------------------------
    */

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->user();

        $user = User::updateOrCreate(
            [
                'email' => $googleUser->getEmail(),
            ],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt('google_user'),
            ]
        );

        Auth::login($user);

        return redirect($this->redirectTo);
    }

    /*
    |--------------------------------------------------------------------------
    | GITHUB
    |--------------------------------------------------------------------------
    */

    public function redirectToGithub()
    {
        return Socialite::driver('github')->redirect();
    }

    public function handleGithubCallback()
    {
        $githubUser = Socialite::driver('github')
            ->stateless()
            ->user();

        $email = $githubUser->getEmail();

        if (!$email) {
            return redirect('/login')
                ->with('error', 'GitHub no proporcionó un correo electrónico.');
        }

        $user = User::updateOrCreate(
            [
                'email' => $email,
            ],
            [
                'name' => $githubUser->getName()
                    ?? $githubUser->getNickname()
                    ?? 'Usuario GitHub',

                'password' => bcrypt('github_user'),
            ]
        );

        Auth::login($user);

        return redirect($this->redirectTo);
    }
}