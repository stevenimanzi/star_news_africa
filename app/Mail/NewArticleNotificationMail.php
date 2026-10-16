<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewArticleNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Article $article;
    public string $subscriberEmail;

    public function __construct(Article $article, string $subscriberEmail)
    {
        $this->article = $article;
        $this->subscriberEmail = $subscriberEmail;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Amakuru Mashya: ' . mb_substr($this->article->title, 0, 70, 'UTF-8') . ' - Star News Africa',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-article',
            with: [
                'article' => $this->article,
                'subscriberEmail' => $this->subscriberEmail,
            ],
        );
    }
}
