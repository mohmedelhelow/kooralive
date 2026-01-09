<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f9f9f9; margin: 0; color: #333; }

        /* الهيدر البسيط */
        .navbar {
            background: #1a1a2e; padding: 15px 20px; color: white;
            display: flex; justify-content: space-between; align-items: center;
        }
        .home-btn { color: white; text-decoration: none; font-weight: bold; font-size: 14px; }
        .home-btn:hover { color: #27ae60; }

        /* حاوية الخبر */
        .container { max-width: 800px; margin: 30px auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }

        /* صورة الخبر */
        .post-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
        }

        /* المحتوى */
        .post-content { padding: 40px; }

        /* التصنيف والتاريخ */
        .meta-tags { display: flex; gap: 10px; margin-bottom: 15px; font-size: 13px; }
        .category { background: #27ae60; color: white; padding: 4px 10px; border-radius: 4px; font-weight: bold; }
        .date { color: #777; display: flex; align-items: center; gap: 5px; }

        /* العنوان */
        h1 { margin: 0 0 20px 0; font-size: 32px; line-height: 1.4; color: #1a1a2e; font-weight: 900; }

        /* جسم الخبر */
        .body-text {
            font-size: 18px;
            line-height: 1.8;
            color: #4a4a4a;
        }
        .body-text p { margin-bottom: 20px; }

        /* زرار العودة */
        .footer-actions {
            padding: 20px 40px; border-top: 1px solid #eee; background: #fcfcfc;
            text-align: center;
        }
        .back-btn {
            display: inline-block; padding: 10px 30px; border: 2px solid #1a1a2e;
            border-radius: 30px; text-decoration: none; color: #1a1a2e; font-weight: bold;
            transition: 0.2s;
        }
        .back-btn:hover { background: #1a1a2e; color: white; }

        @media (max-width: 600px) {
            .post-image { height: 250px; }
            h1 { font-size: 24px; }
            .post-content { padding: 20px; }
        }
    </style>
</head>
<body>

    <div class="container">
        <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://via.placeholder.com/800x400?text=News' }}" class="post-image" alt="{{ $post->title }}">

        <div class="post-content">
            <div class="meta-tags">
                <span class="category">أخبار الكرة</span>
                <span class="date">📅 {{ $post->created_at->format('Y-m-d') }}</span>
            </div>

            <h1>{{ $post->title }}</h1>

            <div class="body-text">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>

    </div>

</body>
</html>
