<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - KostPay</title>
    <link rel="icon" href="{{ asset('image/logo-kostpay.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #eef6fd; color: #16233b; }
        .kartu { max-width: @yield('lebar', '480px'); border: 0; border-radius: 20px; }
        .btn { min-height: 44px; border-radius: 10px; }
        .btn-kost { background: #0a7a73; color: #fff; }
        .btn-kost:hover { background: #086059; color: #fff; }
        :focus-visible { outline: 3px solid #f59e0b !important; outline-offset: 2px; }
    </style>
</head>
<body>
    <main class="container py-4">
        <div class="card kartu shadow-sm mx-auto">
            <div class="card-body p-4">
                <div class="text-center mb-3">
                    <img src="{{ asset('image/logo-kostpay.png') }}" alt="" height="56">
                    <h1 class="h4 fw-bold mt-2 mb-0">@yield('title')</h1>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    </main>
</body>
</html>
