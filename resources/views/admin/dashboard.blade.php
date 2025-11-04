<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Tailwind CSS CDN (or your own CSS) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen bg-gray-100">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white flex flex-col">
        <div class="p-6 text-xl font-bold">
            Admin Panel
        </div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 rounded hover:bg-gray-700">Dashboard</a>
            <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Users</a>
            <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Products</a>
            <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Orders</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Navbar -->
        <header class="bg-white shadow flex justify-between items-center px-6 py-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Profile Dropdown -->
                <div class="relative">
                    <button id="profileButton" class="flex items-center space-x-2 focus:outline-none">
                        <img src="https://i.pravatar.cc/40?u={{ Auth::user()->id }}" alt="Profile" class="w-8 h-8 rounded-full">
                        <span>{{ Auth::user()->name }}</span>
                    </button>
                    <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border rounded shadow-lg py-2">
                        <a href="#" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                        <a href="#" class="block px-4 py-2 hover:bg-gray-100">Settings</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 p-6">
            <div class="grid grid-cols-3 gap-6">
                <div class="bg-white p-4 rounded shadow">
                    <h2 class="text-lg font-semibold">Users</h2>
                    <p class="text-gray-600">Total: 123</p>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <h2 class="text-lg font-semibold">Orders</h2>
                    <p class="text-gray-600">Total: 45</p>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <h2 class="text-lg font-semibold">Revenue</h2>
                    <p class="text-gray-600">$12,345</p>
                </div>
            </div>
        </main>

    </div>

    <!-- Script for Profile Dropdown -->
    <script>
        const profileButton = document.getElementById('profileButton');
        const profileDropdown = document.getElementById('profileDropdown');

        profileButton.addEventListener('click', () => {
            profileDropdown.classList.toggle('hidden');
        });

        // Click outside to close dropdown
        window.addEventListener('click', function(e) {
            if (!profileButton.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
