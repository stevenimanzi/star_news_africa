<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $subscriber = Subscriber::firstOrCreate(
            ['email' => $request->email],
            ['is_active' => true]
        );

        if (!$subscriber->wasRecentlyCreated) {
            $subscriber->update(['is_active' => true]);
        }

        return response()->json(['success' => true, 'message' => 'Murakoze kwiyandikisha ku makuru yacu!']);
    }

    public function unsubscribe(Request $request)
    {
        $email = $request->query('email');
        $token = $request->query('token');

        if (!$email) {
            return redirect('/')->with('info', 'Imeli ntiyabonetse.');
        }

        $expectedToken = sha1($email . config('app.key'));
        if ($token && !hash_equals($expectedToken, $token)) {
            abort(403, 'Ihuza ryo guhagarika amakuru si ryo.');
        }

        Subscriber::where('email', $email)->update(['is_active' => false]);

        return view('pages.unsubscribed', ['email' => $email]);
    }
}
