<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMS Dashboard - LogisticPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col shadow-xl">
            <div class="p-6 text-white flex items-center gap-3 border-b border-slate-800">
                <i class="fas fa-warehouse text-yellow-400 text-2xl"></i>
                <span class="text-xl font-bold tracking-wider">LOGISTIC<span class="text-yellow-400">PRO</span></span>
            </div>
            
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <p class="text-xs font-semibold text-slate-500 uppercase px-4 mb-2">Main Menu</p>
                <a href="#" class="flex items-center gap-3 py-3 px-4 rounded-lg bg-blue-600 text-white shadow-lg transition">
                    <i class="fas fa-th-large w-5"></i> Dashboard
                </a>
                <a href="#" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-slate-800 hover:text-white transition">
                    <i class="fas fa-box w-5"></i> Inventory Stock
                </a>
            </nav>

            <div class="p-4 bg-slate-800 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-yellow-500 flex items-center justify-center text-slate-900 font-bold">AD</div>
                <div>
                    <p class="text-sm font-medium text-white">Administrator</p>
                    <p class="text-xs text-slate-400">Online</p>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-8 shadow-sm">
                <div class="flex items-center gap-4 text-gray-500">
                    <i class="fas fa-bars cursor-pointer hover:text-gray-800"></i>
                    <span class="font-medium">Dashboard Overview</span>
                </div>
                <div class="flex items-center gap-6">
                    <button class="flex items-center gap-2 text-gray-700 font-medium hover:text-red-600 transition">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            </header>

            <main class="p-8 overflow-y-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Total Books</p>
                                <h3 class="text-2xl font-bold text-gray-800">{{ count($books ?? []) }}</h3>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                    <div class="flex justify-between items-center p-6 border-b border-gray-50">
                        <h3 class="text-lg font-bold text-gray-800">Stock Inventory Detail</h3>
                        <div class="flex gap-3">
                            <button onclick="openModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                                <i class="fas fa-plus mr-2"></i> Add Item
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold">
                                <tr>
                                    <th class="px-6 py-4">Title</th>
                                    <th class="px-6 py-4">Author</th>
                                    <th class="px-6 py-4">Date Added</th>
                                    <th class="px-6 py-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($books ?? [] as $book)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-800">{{ $book->title }}</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $book->author }}</td>
                                    <td class="px-6 py-4 text-gray-500 text-sm">{{ $book->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-blue-500 hover:text-blue-700 mr-3"><i class="fas fa-edit"></i></button>
                                        <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-400">No books found in inventory.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div id="itemModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center z-50">
        <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">Add New Book</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>
            
            <form action="{{ route('item.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Book Title</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Author</label>
                    <input type="text" name="author" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg shadow-lg hover:bg-blue-700">Save Book</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() { document.getElementById('itemModal').classList.remove('hidden'); }
        function closeModal() { document.getElementById('itemModal').classList.add('hidden'); }
    </script>
</body>
</html>