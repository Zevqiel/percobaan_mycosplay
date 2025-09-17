<div id="modalForm" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-opacity">
  <div id="modalContent" class="bg-white w-full max-w-lg rounded-2xl shadow-lg p-6 relative transform transition-all duration-300 scale-95 opacity-0">
    <button id="btnClose" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✖</button>
    <h3 class="text-lg font-semibold mb-4">Tambah Kostum Baru</h3>

    <!-- Tambahkan enctype multipart untuk upload file -->
    <form action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @csrf

      <div>
        <label class="block text-sm font-medium mb-1">Nama Series</label>
        <input type="text" name="nama_series" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200" placeholder="Misal: Saber Armor">
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <select name="kategori" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200">
          <option>Pilih karakter</option>
          <option>Saber</option>
          <option>Naruto</option>
          <option>Mikasa</option>
        </select>
      </div>

      <!-- Input Upload CSV -->
      <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Upload CSV</label>
        <input type="file" name="csv_file" accept=".csv" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200">
        <p class="text-xs text-gray-500 mt-1">Hanya file CSV yang diperbolehkan</p>
      </div>

      <div class="md:col-span-2 flex justify-end">
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Simpan</button>
      </div>
    </form>
  </div>
</div>
