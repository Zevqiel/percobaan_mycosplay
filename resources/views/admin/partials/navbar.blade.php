<!-- NAVBAR TOP (MOBILE) -->
<header class="md:hidden fixed top-0 left-0 right-0 z-50 bg-white shadow flex justify-between items-center px-4 py-3">
  <h1 class="font-bold text-indigo-600 text-lg">My-Cosplay</h1>
  <button id="btnMobileMenu" class="text-gray-700 focus:outline-none">
    ☰
  </button>
</header>

<!-- SIDEBAR / MOBILE MENU -->
<aside id="sidebar" class="w-64 h-screen bg-white shadow flex-col hidden md:flex md:relative fixed inset-y-0 left-0 z-40">
  <div class="h-16 flex items-center justify-center border-b font-bold text-indigo-600 text-lg">
    My-Cosplay
  </div>
  <nav class="flex-1 p-4 space-y-2">
    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-indigo-100 text-gray-700">Dashboard</a>
    <a href="{{ route('admin.bookingcontrol.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-100 text-gray-700">Booking</a>
    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-indigo-100 text-gray-700">Transaksi</a>
    <div class="">
      <button id="btnMasterDropdown" class="flex items-center justify-between w-full px-3 py-2 rounded hover:bg-indigo-100 text-gray-700 cursor-pointer">
        Data Master
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 9l-7 7-7-7" />
        </svg>
      </button>
      <div id="menuMasterDropdown" class="hidden ml-4 mt-2 space-y-1">
        <a href="#" class="block px-3 py-2 text-sm rounded hover:bg-gray-100">Costum</a>
        <a href="#" class="block px-3 py-2 text-sm rounded hover:bg-gray-100">Character</a>
        <a href="{{ route('admin.seriescontrol.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-100">Series</a>
        <a href="#" class="block px-3 py-2 text-sm rounded hover:bg-gray-100">User</a>
      </div>
    </div>
    <a href="{{ route('admin.about') }}" class="block px-3 py-2 rounded hover:bg-indigo-100 text-gray-700">Tentang</a>

    <!-- Dropdown akun -->
    <div class="mt-4">
      <button id="btnAkunDropdown" class="flex items-center justify-between w-full px-3 py-2 rounded hover:bg-indigo-100 text-gray-700 cursor-pointer">
        Akun
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 9l-7 7-7-7" />
        </svg>
      </button>
      <div id="menuAkunDropdown" class="hidden ml-4 mt-2 space-y-1">
        <a href="#" class="block px-3 py-2 text-sm rounded hover:bg-gray-100">Profil</a>
        <a href="#" class="block px-3 py-2 text-sm rounded hover:bg-gray-100">Pengaturan</a>
        <a href="#" class="block px-3 py-2 text-sm text-red-600 rounded hover:bg-gray-100">Keluar</a>
      </div>
    </div>
  </nav>
</aside>

<script>
  const btnMasterDropdown = document.getElementById('btnMasterDropdown');
  const menuMasterDropdown = document.getElementById('menuMasterDropdown');
  const btnAkunDropdown = document.getElementById('btnAkunDropdown');
  const menuAkunDropdown = document.getElementById('menuAkunDropdown');
  const btnMobileMenu = document.getElementById('btnMobileMenu');
  const sidebar = document.getElementById('sidebar');

  if (btnMasterDropdown) {
    btnMasterDropdown.addEventListener('click', () => {
      menuMasterDropdown.classList.toggle('hidden');
    });
  }

  // Toggle sidebar mobile
  if (btnMobileMenu) {
    btnMobileMenu.addEventListener('click', () => {
      sidebar.classList.toggle('hidden');
    });
  }
  
  if (btnAkunDropdown) {
    btnAkunDropdown.addEventListener('click', () => {
      menuAkunDropdown.classList.toggle('hidden');
    });
  }
</script>