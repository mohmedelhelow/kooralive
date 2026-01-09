<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>كورة لايف | Kora Live</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* إعدادات عامة */
        body {
            background-color: #f0f2f5; /* لون رمادي فاتح مريح */
            margin: 0;
            font-family: 'Cairo', sans-serif; /* تفعيل الخط */
        }

        /* تنسيق الحاوية الرئيسية */
        .main-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
            min-height: 80vh;
        }

        /* تنسيق الفواصل */
        .separator {
            border: 0;
            height: 1px;
            background: #e0e0e0;
            margin: 40px 0;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div id="app">
        <app-header></app-header>

<home-page></home-page>


        <app-footer></app-footer>
    </div>

</body>
</html>
