<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Laravel\Socialite\Facades\Socialite; 
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request; 

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    // Función auxiliar para obtener la configuración de GitHub
    private function getGithubConfig()
    {
        return [
            'client_id' => 'Ov23liHw1W7S8fQbDYoa',
            'client_secret' => '0a1256403a841aeafcc2dd4ecba0e643fd557fac',
            'redirect' => 'http://127.0.0.1:8000/login/github/callback',
        ];
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // --- MÉTODOS PARA GOOGLE ---

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $googleUser = Socialite::driver('google')->stateless()->user();
        $user = User::updateOrCreate(['email' => $googleUser->getEmail()], [
            'name' => $googleUser->getName(),
            'password' => bcrypt('password_google'),
        ]);
        Auth::login($user);
        return redirect($this->redirectTo);
    }

    // --- MÉTODOS PARA GITHUB ---

    public function redirectToGithub()
    {
        return Socialite::buildProvider(\Laravel\Socialite\Two\GithubProvider::class, $this->getGithubConfig())->redirect();
    }

    public function handleGithubCallback(Request $request)
    {
        // Usamos la misma configuración manual aquí también
        $githubUser = Socialite::buildProvider(\Laravel\Socialite\Two\GithubProvider::class, $this->getGithubConfig())->stateless()->user();

        $user = User::updateOrCreate(['email' => $githubUser->getEmail()], [
            'name' => $githubUser->getName() ?? $githubUser->getNickname(),
            'password' => bcrypt('password_github'),
        ]);

        Auth::login($user);
        return redirect($this->redirectTo);
    }
}