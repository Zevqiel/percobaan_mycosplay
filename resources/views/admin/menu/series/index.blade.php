@include('admin.partials.header')
<body class="bg-gray-100 text-gray-800 flex flex-col md:flex-row">

  {{-- Navbar --}}
  @include('admin.partials.navbar')

  {{-- Konten --}}
  <main class="flex-1 overflow-y-auto no-scrollbar">
    @include('admin.menu.series.table')
  </main>

  {{-- Modal --}}
  @include('admin.menu.series.create')

  <script>
    const modal = document.getElementById('modalForm');
    const modalContent = document.getElementById('modalContent');
    const btnTambah = document.getElementById('btnTambah');
    const btnClose = document.getElementById('btnClose');

    // Buka modal
    if(btnTambah){
      btnTambah.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
          modalContent.classList.remove('scale-95', 'opacity-0');
          modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
      });
    }

    // Tutup modal
    if(btnClose){
      btnClose.addEventListener('click', () => {
        modalContent.classList.add('scale-95', 'opacity-0');
        modalContent.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }, 300);
      });
    }

  </script>
</body>
</html>
