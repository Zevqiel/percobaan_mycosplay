<div class="flex-1 px-2 bg-gray-100">
    <div class="px-4 py-4">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
  </div>
    <!-- CARD NAVIGASI -->
    <div class="container flex flex-col mx-auto gap-4 px-4 py-2">
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Card Series -->
            <a href="#" class="flex-1 min-w-0 bg-indigo-600 text-white rounded-2xl shadow p-6 flex flex-col justify-between hover:bg-indigo-700 transition">
                <h3 class="text-lg font-semibold">Series</h3>
                <p class="text-3xl font-bold mt-4">15</p>
            </a>
    
            <!-- Card Costum -->
            <a href="#" class="flex-1 min-w-0 bg-green-600 text-white rounded-2xl shadow p-6 flex flex-col justify-between hover:bg-green-700 transition">
                <h3 class="text-lg font-semibold">Costum</h3>
                <p class="text-3xl font-bold mt-4">120</p>
            </a>
    
            <!-- Card Character -->
            <a href="#" class="flex-1 min-w-0 bg-yellow-500 text-white rounded-2xl shadow p-6 flex flex-col justify-between hover:bg-yellow-600 transition">
                <h3 class="text-lg font-semibold">Character</h3>
                <p class="text-3xl font-bold mt-4">50</p>
            </a>
        </div>
        <!-- TABLE SERIES -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <section class="bg-white shadow rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-4">Series</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Nama Series</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <tr>
                                <td class="px-4 py-3">Fate/Stay Night</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">Naruto</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
    
            <!-- TABLE COSTUM -->
            <section class="bg-white shadow rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-4">Costum</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Nama Costum</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <tr>
                                <td class="px-4 py-3">Saber Armor</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">Naruto Outfit</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
    
            <!-- TABLE CHARACTER -->
            <section class="bg-white shadow rounded-2xl p-6">
                <h2 class="text-xl font-semibold mb-4">Character</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Nama Character</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            <tr>
                                <td class="px-4 py-3">Saber</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">Naruto</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>