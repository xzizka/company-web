<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TwoFactorController extends Controller
{
    public function showEnableForm()
    {
        $user = Auth::user();
        if ($user->is_two_factor_enabled) {
            return redirect()->route('admin.dashboard');
        }

        $secret = Str::random(32);
        session(['2fa_secret' => $secret]);

        return view('auth.two-factor-enable', [
            'secret' => $secret,
            'qrUrl' => 'otpauth://totp/NexusCore:' . urlencode($user->email) . '?secret=' . $secret . '&issuer=NexusCore',
        ]);
    }

    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $secret = session('2fa_secret');
        $code = $request->input('code');

        $validCode = substr(hash_hmac('sha1', floor(time() / 30) . $secret, $secret), 0, 6);
        $prevCode = substr(hash_hmac('sha1', (floor(time() / 30) - 1) . $secret, $secret), 0, 6);

        if ($code !== $validCode && $code !== $prevCode) {
            return back()->withErrors(['code' => 'Invalid verification code. Please try again.']);
        }

        $user = Auth::user();
        $recoveryCodes = collect(range(1, 8))->map(fn () => Str::random(10))->toArray();

        $user->update([
            'is_two_factor_enabled' => true,
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => json_encode($recoveryCodes),
        ]);

        session()->forget('2fa_secret');

        return view('auth.two-factor-codes', ['recoveryCodes' => $recoveryCodes]);
    }

    public function showVerifyForm()
    {
        return view('auth.two-factor-verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = Auth::user();
        $code = $request->input('code');

        $recoveryCodes = json_decode($user->two_factor_recovery_codes, true) ?? [];
        if (in_array($code, $recoveryCodes)) {
            $recoveryCodes = array_values(array_diff($recoveryCodes, [$code]));
            $user->update(['two_factor_recovery_codes' => json_encode($recoveryCodes)]);
            session(['2fa_verified' => true]);
            return redirect()->intended(route('admin.dashboard'));
        }

        $secret = $user->two_factor_secret;
        $validCode = substr(hash_hmac('sha1', floor(time() / 30) . $secret, $secret), 0, 6);
        $nextCode = substr(hash_hmac('sha1', (floor(time() / 30) + 1) . $secret, $secret), 0, 6);

        if ($code === $validCode || $code === $nextCode) {
            session(['2fa_verified' => true, '2fa_verified_at' => now()]);
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['code' => 'Invalid verification code.']);
    }

    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        $user->update([
            'is_two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Two-factor authentication has been disabled.');
    }
}
