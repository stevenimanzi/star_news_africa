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

        return response()->json(['success' => true, 'message' => 'Thank you for subscribing to our newsletter!']);
    }
}
