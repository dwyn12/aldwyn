<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private array $common = ['password', 'password123', 'password123!', 'qwerty123456!', '123456789012!', 'welcome123!', 'letmein123!', 'changeme123!'];

    private function passwordRules(): array
    {
        return [
            'required',
            'string',
            'min:14',
            'max:72',
            'regex:/[a-z]/',
            'regex:/[A-Z]/',
            'regex:/\d/',
            'regex:/[^A-Za-z0-9\s]/',
            'different:name',
            'different:email',
            function ($attribute, $value, $fail) {
                $normalized = strtolower($value);

                if (in_array($normalized, $this->common, true)) {
                    $fail('This password is too common.');
                }

                if (preg_match('/(?:password|admin|xpend|welcome|login|qwerty|letmein|changeme)/', $normalized)) {
                    $fail('Choose a more unique password.');
                }
            },
            'confirmed',
        ];
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        if (! Auth::attempt($data, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
        } $request->session()->regenerate();
        if ($request->user()->status !== 'active') {
            Auth::logout();

            return back()->withErrors(['email' => 'This account is inactive.']);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        abort_unless(SystemSetting::value('registration_enabled', '1') === '1', 403);

        return view('auth.register');
    }

    public function register(Request $request)
    {
        abort_unless(SystemSetting::value('registration_enabled', '1') === '1', 403);
        $data = $request->validate(['name' => ['required', 'string', 'max:100'], 'email' => ['required', 'email', 'max:255', 'unique:users'], 'usage_mode' => ['required', 'in:individual,partner,family'], 'password' => $this->passwordRules()]);
        $usageMode = in_array($data['usage_mode'], ['partner', 'family'], true) ? 'partner' : $data['usage_mode'];
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'usage_mode' => $usageMode, 'password' => $data['password']]);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Welcome to Xpend. Start by setting a budget or adding an expense.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        $status = Password::sendResetLink($request->only('email'));

        return back()->with($status === Password::RESET_LINK_SENT ? 'success' : 'error', __($status));
    }

    public function showReset(string $token)
    {
        return view('auth.reset', ['token' => $token]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate(['token' => ['required'], 'email' => ['required', 'email'], 'password' => $this->passwordRules()]);
        $status = Password::reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
        });

        return $status === Password::PASSWORD_RESET ? redirect()->route('login')->with('success', __($status)) : back()->withErrors(['email' => __($status)]);
    }
}
