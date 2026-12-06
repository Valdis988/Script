<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
])
    <title>@yield('title', 'Ветклініка "Лапи та Хвости"')</title>
    <style>

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f4f7f6;
            color: #333;
        }


        header {
            background-color: #20b2aa;
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 8px 25px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 5px 10px;
            border-radius: 5px;
        }

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* Кнопка «Вийти» оформлена як пункт меню */
        nav form {
            margin: 0;
        }

        .nav-logout {
            background: none;
            border: none;
            color: white;
            font-family: inherit;
            font-size: 16px;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-logout:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        main {
            flex: 1;
            padding: 40px 20px;
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
        }


        footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            text-align: center;
            padding: 25px 20px;
            margin-top: auto;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        }

        footer p {
            margin: 5px 0;
        }

        .footer-credits {
            font-size: 14px;
            color: #bdc3c7;
            margin-top: 10px;
        }


        nav[role="navigation"] > .flex.justify-between {
            display: none;
        }


        nav[role="navigation"] span.relative.inline-flex.items-center,
        nav[role="navigation"] a.relative.inline-flex.items-center {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 40px;
            height: 40px;
            margin: 0 4px;
            background-color: #333;
            color: #fff;
            border: 1px solid #555;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }


        nav[role="navigation"] svg {
            width: 20px;
            height: 20px;
        }

        .vet-grid { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .vet-card { width: 300px; border: 1px solid #e3e3ee; border-radius: 8px; padding: 20px; text-align: center; background: #fff; }
        .vet-position { color: #20b2aa; font-weight: 700; }
        .vet-card .actions { display: flex; gap: 10px; justify-content: center; align-items: center; }
        .form-group { margin-bottom: 15px; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; }
        .error { color: #d9534f; font-size: 14px; }
        .success { color: #2e7d32; background: #e8f5e9; padding: 10px; border-radius: 6px; }
        .filter { margin: 15px 0; }


        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin: 24px 0;
        }

        .blog-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .blog-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }

        .blog-card-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .blog-card-body {
            padding: 16px;
        }

        .blog-category {
            font-size: 13px;
            color: #2563eb;
        }

        .blog-meta {
            font-size: 13px;
            color: #666;
        }

        /* Додатково: форми, помилки та пагінація */
        .form-row { margin-bottom: 16px; }
        .form-row label { display: block; margin-bottom: 4px; }
        .form-row input,
        .form-row textarea,
        .form-row select { width: 100%; padding: 8px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 13px; margin: 4px 0 0; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }

        .pagination { display: flex; gap: 16px; align-items: center; margin: 20px 0; }
        .pagination .disabled { color: #999; }



        nav[role="navigation"] svg { width: 1.25rem; height: 1.25rem; }


        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin: 24px 0;
        }
        .service-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        .service-card h3 { margin-top: 0; color: #20b2aa; }
        .service-price { font-weight: 600; }
        .muted { color: #888; }

    </style>
</head>
<body>

<!-- Головне меню -->
<header>
    <a href="{{ url('/') }}" class="logo">🐾 Вуса, Лапи, Хвіст</a>
    <    <nav>
        <a href="{{ url('/') }}">Головна</a>
        <a href="{{ url('/about') }}">Про нас</a>
        <a href="{{ route('services') }}">Послуги</a>
        <a href="{{ route('veterinarians.index') }}">Ветеринари</a>
        <a href="{{ url('/booking') }}">Запис</a>
        <a href="{{ url('/contact') }}">Контакти</a>
        <a href="{{ route('country.index') }}">Країни</a>

        @can('viewStats')
            <a href="{{ route('stats.pages') }}">Статистика</a>
        @endcan

        @auth
            <a href="{{ route('cabinet') }}">Кабінет</a>

            @can('viewAny', App\Models\Veterinarian::class)
                <a href="{{ route('veterinarians.admin') }}">Керування ветеринарами</a>
            @endcan

            @can('create', App\Models\Blog::class)
                <a href="{{ route('blog.admin') }}">Керування блогом</a>
            @endcan

            @can('viewAny', App\Models\User::class)
                <a href="{{ route('users.index') }}">Користувачі</a>
            @endcan

            <a href="{{ route('profile.edit') }}">Мій профіль</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-logout">
                    Вийти ({{ auth()->user()->name }})
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Увійти</a>
            <a href="{{ route('register') }}">Реєстрація</a>
        @endguest
    </nav>
</header>


<main>
    @yield('content')
</main>

<!-- Нижня частина сайту -->
<footer>
    <p>&copy; {{ date('Y') }} Ветеринарна клініка "Вуса, Лапи, Хвіст". </p>
    <p class="footer-credits">Розробив: Зуй Владислав Васильович РС-31, КПІ ім. Ігоря Сікорського</p>
</footer>

</body>
</html>
