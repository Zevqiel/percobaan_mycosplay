@include('admin.partials.header')
<body class="bg-gray-100 text-gray-800 h-screen flex flex-col md:flex-row">

  {{-- Navbar --}}
  @include('admin.partials.navbar')

  <main class="flex-1 h-full md:overflow-auto no-scrollbar">
    {{-- Content --}}
    @include('admin.menu.dashboard.content')
  </main>

  <script>
    

    // Toggle dropdown
    
  </script>
</body>
</html>
