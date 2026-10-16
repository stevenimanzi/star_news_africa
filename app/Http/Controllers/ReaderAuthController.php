<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class ReaderAuthController extends Controller
{
    /**
     * Handle reader registration (AJAX).
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:80'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique'       => 'Iyo imeli isanzwe ifite konti. Injira kurubuga.',
            'password.min'       => 'Ijambo banga rigomba kuba rigufi nibura inyuguti 8.',
            'password.confirmed' => 'Amagambo banga ntahuje.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role'     => 'reader',
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'user'    => ['name' => $user->name, 'initial' => mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'))],
            'message' => 'Murakaza neza, ' . $user->name . '!',
        ]);
    }

    /**
     * Handle reader login (AJAX).
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = [
            'email'    => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
        ];

        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // If admin/journalist, redirect them to admin panel instead
            if ($user->isAdmin()) {
                return response()->json([
                    'success'  => true,
                    'redirect' => route('admin.dashboard'),
                    'user'     => ['name' => $user->name, 'initial' => mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'))],
                ]);
            }

            return response()->json([
                'success' => true,
                'user'    => ['name' => $user->name, 'initial' => mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'))],
                'message' => 'Murakaza neza, ' . $user->name . '!',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Imeli cyangwa ijambo banga si ryo. Ongera ugerageze.',
        ], 401);
    }

    /**
     * Send 4-digit OTP to user's email for password reset.
     */
    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Nyamuneka andika imeli yawe.',
            'email.email'    => 'Imeli wanditse ntabwo yemewe.',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::where('email', $email)->first();

        if (!$user) {
            $msg = 'Nta konti ifite iyi meli yabonetse. Nyamuneka banza wiyandikishe.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 404);
            }
            return back()->withErrors(['email' => $msg])->withInput();
        }

        // Generate a 4-digit numeric OTP (1000 - 9999)
        $otp = (string) random_int(1000, 9999);

        // Store OTP in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token'      => $otp,
                'created_at' => now(),
            ]
        );

        // Dispatch Email with 4-digit OTP
        try {
            Mail::to($email)->send(new PasswordResetOtpMail($otp, $user->name));
        } catch (\Throwable $e) {
            Log::error("Failed to send OTP to {$email}: " . $e->getMessage());
            $errorMsg = 'Habaye ikosa mu kohereza imeli. Ongera ugerageze mu kanya.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 500);
            }
            return back()->withErrors(['email' => $errorMsg])->withInput();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'email'   => $email,
                'message' => 'Kode y\'imibare 4 yoherejwe kuri ' . $email . '. Reba muri inbox cyangwa spam.',
            ]);
        }

        return redirect()->route('password.reset.form', ['email' => $email])
            ->with('status', 'Kode y\'imibare 4 yoherejwe kuri ' . $email . '. Reba muri inbox cyangwa spam.');
    }

    /**
     * Verify 4-digit OTP code before displaying new password fields.
     */
    public function verifyResetOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp'   => ['required', 'string', 'size:4'],
        ], [
            'email.required' => 'Imeli irakenewe.',
            'otp.required'   => 'Andika kode y\'imibare 4 wahawe kuri imeli.',
            'otp.size'       => 'Kode igomba kuba igizwe n\'imibare 4 neza.',
        ]);

        $email = strtolower(trim($request->email));
        $otp = trim($request->otp);

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record || trim((string)$record->token) !== $otp) {
            return response()->json([
                'success' => false,
                'message' => 'Kode wanditse si yo. Ongera urebe neza imibare 4 yo muri imeli yawe.',
            ], 422);
        }

        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return response()->json([
                'success' => false,
                'message' => 'Iyi kode yarengeje igihe cyayo cy\'iminota 15. Nyamuneka saba indi nshya.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kode yemejwe neza! Ubu ushobora gushyiraho ijambo banga rishya.',
        ]);
    }

    /**
     * Verify 4-digit OTP and reset password.
     */
    public function resetPasswordWithOtp(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'otp'      => ['required', 'string', 'size:4'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.required'     => 'Imeli irakenewe.',
            'otp.required'       => 'Andika kode y\'imibare 4 wahawe kuri imeli.',
            'otp.size'           => 'Kode igomba kuba igizwe n\'imibare 4 neza.',
            'password.required'  => 'Andika ijambo banga rishya.',
            'password.min'       => 'Ijambo banga rigomba kuba rifite nibura inyuguti 8.',
            'password.confirmed' => 'Amagambo banga yombi ntabwo ahuye.',
        ]);

        $email = strtolower(trim($request->email));
        $otp = trim($request->otp);

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record || trim((string)$record->token) !== $otp) {
            $msg = 'Kode wanditse si yo. Ongera urebe neza imibare 4 yo muri imeli yawe.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->withErrors(['otp' => $msg])->withInput();
        }

        // Expire after 15 minutes
        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            $msg = 'Iyi kode yarengeje igihe cyayo cy\'iminota 15. Saba indi nshya.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->withErrors(['otp' => $msg])->withInput();
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            $msg = 'Nta konti yabonetse kuri iyi meli.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 404);
            }
            return back()->withErrors(['email' => $msg])->withInput();
        }

        // Update user password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Consume OTP token
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        // Log user in automatically
        Auth::login($user, true);
        $request->session()->regenerate();

        $redirectUrl = $user->isAdmin() ? route('admin.dashboard') : url('/');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Ijambo banga ryahinduwe neza! Ubu winjiye muri konti yawe.',
                'redirect' => $redirectUrl,
                'user'     => ['name' => $user->name, 'initial' => mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'))],
            ]);
        }

        return redirect($redirectUrl)->with('success', 'Ijambo banga ryahinduwe neza!');
    }

    /**
     * Show standalone forgot password page.
     */
    public function showForgotPasswordForm(Request $request)
    {
        return view('auth.forgot-password', [
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Handle reader logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
