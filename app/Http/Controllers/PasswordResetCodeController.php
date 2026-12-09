<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PasswordResetCode;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class PasswordResetCodeController extends Controller
{
    // Étape 1 — Afficher le formulaire email
    public function showEmailForm()
    {
        return view('auth.forgot-password-code');
    }

    // Étape 2 — Envoyer le code
    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Supprimer les anciens codes
        PasswordResetCode::where('email', $request->email)->delete();

        // Générer un code à 6 chiffres
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Enregistrer le code en BDD (expire dans 15 minutes)
        PasswordResetCode::create([
            'email' => $request->email,
            'code' => $code,
            'expires_at' => now()->addMinutes(15),
        ]);

        // Envoyer l'email
        Mail::send('emails.reset-code', ['code' => $code], function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Code de réinitialisation - Trip Planner');
        });

        return redirect()->route('password.code.verify')->with([
            'email' => $request->email,
            'status' => 'Un code à 6 chiffres a été envoyé à votre adresse email.'
        ]);
    }

    // Étape 3 — Afficher le formulaire de vérification du code
    public function showVerifyForm()
    {
        return view('auth.verify-code');
    }

    // Étape 4 — Vérifier le code
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|size:6',
        ]);

        $resetCode = PasswordResetCode::where('email', $request->email)
            ->where('code', $request->code)
            ->first();

        if (!$resetCode || $resetCode->isExpired()) {
            return back()->withErrors(['code' => 'Code invalide ou expiré.']);
        }

        return redirect()->route('password.code.reset')->with([
            'email' => $request->email,
            'code' => $request->code,
        ]);
    }

    // Étape 5 — Afficher le formulaire nouveau mot de passe
    public function showResetForm()
    {
        return view('auth.reset-password-code');
    }

    // Étape 6 — Réinitialiser le mot de passe
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|size:6',
            'password' => 'required|min:8|confirmed',
        ]);

        $resetCode = PasswordResetCode::where('email', $request->email)
            ->where('code', $request->code)
            ->first();

        if (!$resetCode || $resetCode->isExpired()) {
            return back()->withErrors(['code' => 'Code invalide ou expiré.']);
        }

        // Mettre à jour le mot de passe
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        // Supprimer le code utilisé
        $resetCode->delete();

        return redirect()->route('login')->with('status', 'Mot de passe réinitialisé avec succès !');
    }
}