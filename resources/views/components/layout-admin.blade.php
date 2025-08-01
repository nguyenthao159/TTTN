<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Trang Quản Trị' }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite('resources/css/app.css')
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fef6f8;
            color: #5a5a5a;
        }

        aside {
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            color: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        a {
            transition: all 0.3s ease-in-out;
        }

        a:hover {
            color: #ff758c;
        }

        button {
            transition: all 0.3s ease-in-out;
            border-radius: 25px;
        }

        footer {
            background: #fad0c4;
            color: #6d6875;
        }
    </style>
</head>

<body class="flex flex-col min-h-screen">
    <div class="flex flex-1">
        <aside class="w-64 min-h-screen p-6 rounded-r-xl shadow-lg">
            <div class="text-center mb-6">
                <a href="/admin" class="text-2xl font-bold">🌸 Admin</a>
            </div>
            <nav>
                <ul class="space-y-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Dashboard</a></li>
                    <li><a href="{{ route('admin.banner.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Banner</a>
                    </li>
                    <li><a href="{{ route('admin.brand.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Brand</a>
                    </li>
                    <li><a href="{{ route('admin.category.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Category</a></li>
                    <li><a href="{{ route('admin.contact.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Contact</a></li>
                    <li><a href="{{ route('admin.menu.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Menu</a></li>
                    <li><a href="{{ route('admin.order.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Order</a>
                    </li>
                    <li><a href="{{ route('admin.product.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Product</a></li>
                    <li><a href="{{ route('admin.topic.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Topic</a>
                    </li>
                    <li><a href="{{ route('admin.post.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">Post</a></li>
                    <li><a href="{{ route('admin.user.index') }}"
                            class="block p-3 rounded-lg hover:bg-pink-200">User</a></li>
                </ul>
                <form action="#" method="POST" class="mt-6">
                    @csrf
                    <button class="w-full bg-pink-500 hover:bg-pink-400 text-white p-3 rounded-full">Logout</button>
                </form>
            </nav>
        </aside>

        <main class="flex-1 p-6 bg-white shadow rounded-lg m-4">
            {{ $slot ?? '' }}
        </main>
    </div>

    <footer class="py-4 w-full text-center mt-auto rounded-t-xl">
        <p>&copy; {{ date('Y') }} Trang quản trị.</p>
        <p>Designed by NguyenThiThuThao</p>
    </footer>
</body>

</html>
