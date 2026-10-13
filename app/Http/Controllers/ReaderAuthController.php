<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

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
            'email.unique'    => 'Iyo imeyili isanzwe ifite konti. Injira kurubuga.',
            'password.min'    => 'Ijambo banga rigomba kuba rigufi nibura inyuguti 8.',
            'password.confirmed' => 'Amagambo banga ntahuje.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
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

        if (Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']], true)) {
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
            'message' => 'Imeyili cyangwa ijambo banga si ryo. Ongera ugerageze.',
        ], 401);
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
