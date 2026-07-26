<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $provider)
    {
        config([
            "services.{$provider}.client_id" => config("services.{$provider}.client_id"),
            "services.{$provider}.client_secret" => config("services.{$provider}.client_secret"),
            "services.{$provider}.redirect" => config("services.{$provider}.redirect"),
        ]);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            $user = User::updateOrCreate(
                [
                    'email' => $socialUser->getEmail(),
                ],
                [
                    'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? $socialUser->getEmail(),
                    'email' => $socialUser->getEmail(),
                    'password' => null,
                    'email_verified_at' => now(),
                    'avatar' => $socialUser->getAvatar(),
                ]
            );

            Auth::login($user, remember: true);

            if ($user->is_admin) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('home'));
        } catch (\Exception $e) {
            \Log::error("Social auth error ({$provider}): " . $e->getMessage());

            return redirect()->route('login')
                ->with('error', "Could not authenticate with {$provider}. Please try again.");
        }
    }
}
