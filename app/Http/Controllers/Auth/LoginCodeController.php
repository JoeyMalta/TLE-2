<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginCodeMail;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

// Inloggen zonder wachtwoord (#45, #57):
// 1. je vult je e-mail in, 2. je krijgt een code van 6 cijfers, 3. met die code ben je ingelogd.
class LoginCodeController extends Controller
{
    // Hoe vaak je een verkeerde code mag invullen voordat je 10 minuten moet wachten.
    const MAX_ATTEMPTS = 5;

    public function create()
    {
        // Kom je van de betaalpagina? Dan ga je na het inloggen terug naar je donatie (met je diertje en naam).
        if (str_starts_with(url()->previous(), route('payment'))) {
            redirect()->setIntendedUrl(url()->previous());
        }

        return view('auth.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = User::where('email', strtolower($request->email))->first();

        if (! $user) {
            return back()->withInput()->withErrors([
                'email' => 'There is no account with this email yet. Create one below.',
            ]);
        }

        if ($user->is_blocked) {
            return back()->withInput()->withErrors(['email' => 'This account is blocked.']);
        }

        $this->sendCode($user);

        return redirect()->route('login.code');
    }

    public function createRegister()
    {
        return view('auth.register');
    }

    // Registreren gaat ook met een code: eerst het account aanmaken, dan inloggen met de code.
    public function storeRegister(Request $request)
    {
        // Een hoofdletter of spatie in je e-mail is geen fout: bij inloggen maakt het ook niet uit.
        $request->merge(['email' => strtolower(trim((string) $request->email))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'lowercase', 'max:255', 'unique:users,email'],
        ]);

        $user = User::create($data);

        $this->sendCode($user);

        return redirect()->route('login.code');
    }

    public function showCode()
    {
        if (! session('login_email')) {
            return redirect()->route('login');
        }

        return view('auth.login-code', ['email' => session('login_email')]);
    }

    public function checkCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = User::where('email', session('login_email'))->first();

        if (! $user) {
            return redirect()->route('login');
        }

        // Rate limit per account: na 5 foute pogingen 10 minuten wachten.
        $key = 'login-code:' . $user->id;

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = ceil(RateLimiter::availableIn($key) / 60);

            return back()->withErrors(['code' => "Too many wrong codes. Try again in $minutes minutes."]);
        }

        $loginCode = $user->loginCodes()->whereNull('used_at')->latest('id')->first();

        // hash_equals vergelijkt veilig, zodat je niet aan de tijd kan zien hoeveel cijfers goed zijn.
        if (! $loginCode || ! $loginCode->isValid() || ! hash_equals($loginCode->code, $request->code)) {
            RateLimiter::hit($key, 600);

            return back()->withErrors(['code' => 'This code is wrong or has expired.']);
        }

        // Een code werkt maar één keer.
        $loginCode->update(['used_at' => now()]);
        RateLimiter::clear($key);

        // Je hebt de code uit je mail gebruikt, dus je e-mailadres klopt.
        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        // Eerder als gast gedoneerd met dit e-mailadres? Dan horen die donaties nu bij jou.
        $this->koppelGastDonaties($user);

        Auth::login($user, true);
        $request->session()->regenerate();
        $request->session()->forget(['login_email', 'demo_code']);

        return redirect()->intended(route('dashboard'));
    }

    public function resend()
    {
        $user = User::where('email', session('login_email'))->first();

        if (! $user) {
            return redirect()->route('login');
        }

        $this->sendCode($user);

        return redirect()->route('login.code')->with('status', 'We sent you a new code.');
    }

    // Donaties die je als gast met dit e-mailadres hebt gedaan aan je account hangen.
    // Dit gebeurt pas na de code uit je mail, dus we weten zeker dat het jouw e-mailadres is.
    private function koppelGastDonaties(User $user): void
    {
        $donaties = Donation::whereNull('user_id')
            ->where('email', $user->email)
            ->where('status', 'betaald')
            ->get();

        foreach ($donaties as $donatie) {
            $donatie->update(['user_id' => $user->id]);

            // Was het een diertje? Dan komt hij nu alsnog in je aquarium.
            if ($donatie->item_id) {
                $user->aquariumItems()->create([
                    'item_id' => $donatie->item_id,
                    'pet_name' => $donatie->pet_name,
                ]);
            }
        }
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function sendCode(User $user): void
    {
        // Oude codes die nog open staan werken niet meer, alleen de nieuwste telt.
        $user->loginCodes()->whereNull('used_at')->update(['used_at' => now()]);

        // random_int is cryptografisch veilig (rand() niet). Altijd 6 cijfers, ook als hij met 0 begint.
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->loginCodes()->create([
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)->send(new LoginCodeMail($code));

        session(['login_email' => $user->email]);

        // We versturen nog geen echte mails (MAIL_MAILER=log). Voor de demo laten we de code dan op het scherm zien.
        if (config('mail.default') === 'log') {
            session(['demo_code' => $code]);
        }
    }
}
