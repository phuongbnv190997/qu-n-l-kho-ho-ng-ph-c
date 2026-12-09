<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý kho - Hoàng Phúc</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <nav class="bg-slate-900 text-white px-6 py-4 shadow">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-wide">CÔNG TY HOÀNG PHÚC</a>

            @auth
                <div class="flex flex-wrap items-center gap-6 text-sm">
                    <a href="{{ route('dashboard') }}" class="hover:text-sky-300">Tổng quan</a>
                    <a href="{{ route('categories.index') }}" class="hover:text-sky-300">Danh mục</a>
                    <a href="{{ route('products.index') }}" class="hover:text-sky-300">Sản phẩm & Tồn kho</a>
                    <a href="{{ route('transactions.create') }}" class="hover:text-sky-300">Nhập / Xuất kho</a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('users.index') }}" class="hover:text-sky-300">Tài khoản</a>
                    @endif

                    <div class="flex items-center gap-3 pl-3 border-l border-slate-700">
                        <span class="text-slate-300">
                            {{ auth()->user()->name }}
                            <span class="text-xs px-1.5 py-0.5 rounded bg-slate-800 text-sky-300 uppercase">
                                {{ auth()->user()->role }}
                            </span>
                        </span>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs bg-rose-600 hover:bg-rose-500 px-2.5 py-1 rounded">
                                Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('login') }}" class="hover:text-sky-300">Đăng nhập</a>
                    {{-- <a href="{{ route('register') }}" class="bg-sky-600 hover:bg-sky-500 px-3 py-1.5 rounded">Đăng ký</a> --}}
                </div>
            @endauth
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        @if(session('success'))
            <div class="mb-4 p-4 rounded bg-emerald-100 text-emerald-800 border border-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-4 rounded bg-rose-100 text-rose-800 border border-rose-300">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>