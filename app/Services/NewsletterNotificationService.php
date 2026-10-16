<?php

namespace App\Services;

use App\Mail\NewArticleNotificationMail;
use App\Models\Article;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewsletterNotificationService
{
    /**
     * Notify all active subscribers about a newly published article.
     * Prevents duplicate sends by checking and updating subscribers_notified_at.
     */
    public static function notifySubscribers(Article $article): int
    {
        // Only published articles get notified
        if ($article->status !== 'published') {
            return 0;
        }

        // Avoid duplicate notification if already sent
        if (!is_null($article->subscribers_notified_at)) {
            return 0;
        }

        // Fetch all active subscribers
        $subscribers = Subscriber::where('is_active', true)->pluck('email');
        if ($subscribers->isEmpty()) {
            // Mark as notified so we don't recheck when no subscribers exist
            $article->update(['subscribers_notified_at' => now()]);
            return 0;
        }

        // Ensure category and author relationships are loaded for email view
        $article->loadMissing(['category', 'author']);

        $sentCount = 0;
        foreach ($subscribers as $email) {
            $email = trim((string) $email);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            try {
                Mail::to($email)->send(new NewArticleNotificationMail($article, $email));
                $sentCount++;
            } catch (\Throwable $e) {
                Log::warning("Failed to send article newsletter to {$email}: " . $e->getMessage());
            }
        }

        // Update timestamp after attempting sends
        $article->update(['subscribers_notified_at' => now()]);

        return $sentCount;
    }
}
