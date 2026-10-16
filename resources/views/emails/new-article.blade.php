<!DOCTYPE html>
<html lang="rw">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $article->title }} - Star News Africa</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f1f5f9;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      color: #1e293b;
      -webkit-font-smoothing: antialiased;
    }
    .wrapper {
      width: 100%;
      table-layout: fixed;
      background-color: #f1f5f9;
      padding: 36px 14px;
    }
    .container {
      max-width: 600px;
      margin: 0 auto;
      background-color: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
      border: 1px solid #e2e8f0;
    }
    .header {
      background-color: #0f2b5c;
      padding: 24px 32px;
      text-align: center;
    }
    .brand-title {
      color: #ffffff;
      font-size: 22px;
      font-weight: 850;
      letter-spacing: 1px;
      margin: 0;
      text-transform: uppercase;
    }
    .brand-subtitle {
      color: #93c5fd;
      font-size: 12px;
      margin-top: 4px;
      letter-spacing: 0.5px;
    }
    .article-hero {
      width: 100%;
      max-height: 320px;
      object-fit: cover;
      display: block;
    }
    .body {
      padding: 32px 30px;
    }
    .category-badge {
      display: inline-block;
      background-color: #dc2626;
      color: #ffffff;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      padding: 4px 12px;
      border-radius: 20px;
      margin-bottom: 14px;
    }
    .article-title {
      font-size: 22px;
      font-weight: 800;
      line-height: 1.35;
      color: #0f172a;
      margin-top: 0;
      margin-bottom: 14px;
      text-decoration: none;
      display: block;
    }
    .article-meta {
      font-size: 13px;
      color: #64748b;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .excerpt {
      font-size: 15px;
      line-height: 1.65;
      color: #475569;
      margin-bottom: 28px;
    }
    .btn-read-more {
      display: inline-block;
      background-color: #0f2b5c;
      color: #ffffff !important;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      padding: 14px 28px;
      border-radius: 50px;
      text-decoration: none;
      box-shadow: 0 4px 14px rgba(15, 43, 92, 0.25);
    }
    .footer {
      background-color: #f8fafc;
      border-top: 1px solid #e2e8f0;
      padding: 24px 30px;
      text-align: center;
      font-size: 12px;
      color: #64748b;
      line-height: 1.7;
    }
    .unsubscribe-link {
      color: #94a3b8;
      text-decoration: underline;
    }
    .unsubscribe-link:hover {
      color: #dc2626;
    }
  </style>
</head>
<body>
  <table class="wrapper" role="presentation" cellpadding="0" cellspacing="0" width="100%">
    <tr>
      <td align="center">
        <table class="container" role="presentation" cellpadding="0" cellspacing="0" width="100%">
          
          <!-- Header -->
          <tr>
            <td class="header">
              <a href="{{ url('/') }}" style="text-decoration: none;">
                <h1 class="brand-title">Star News Africa</h1>
              </a>
              <div class="brand-subtitle">Amakuru yihuse kandi yizewe</div>
            </td>
          </tr>

          <!-- Featured Image if available -->
          @if(!empty($article->featured_image))
          <tr>
            <td>
              <a href="{{ url('/article/' . $article->slug) }}">
                <img src="{{ url('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="article-hero">
              </a>
            </td>
          </tr>
          @endif

          <!-- Content -->
          <tr>
            <td class="body">
              @if($article->category)
                <span class="category-badge">{{ $article->category->name }}</span>
              @endif

              <a href="{{ url('/article/' . $article->slug) }}" class="article-title">
                {{ $article->title }}
              </a>

              <div class="article-meta">
                <span>{{ $article->published_rwanda_date ?? date('d/m/Y') }}</span>
                @if($article->author)
                  <span>&bull; {{ $article->author->name }}</span>
                @endif
              </div>

              <div class="excerpt">
                {{ Str::limit(strip_tags($article->content), 220) }}
              </div>

              <div style="text-align: center; margin: 26px 0 10px;">
                <a href="{{ url('/article/' . $article->slug) }}" class="btn-read-more" target="_blank">
                  SOMA INKURU YOSE &rarr;
                </a>
              </div>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td class="footer">
              Uhawe iyi baruwa kubera ko wiyandikishije ku makuru y'igihe cyose ya <strong>Star News Africa</strong>.<br>
              Niba udashaka gukomeza kubona ubutumwa nk'ubu, ushobora 
              <a href="{{ route('newsletter.unsubscribe', ['email' => $subscriberEmail, 'token' => sha1($subscriberEmail . config('app.key'))]) }}" class="unsubscribe-link">guhagarika kwakira amakuru hano</a>.<br>
              &copy; 2026 Star News Africa. Kigali, Rwanda. Uburenganzira bwose burabitswe.
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
