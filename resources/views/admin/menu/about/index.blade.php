@include('admin.partials.header')
</style>

</head>
<body class="bg-gray-100 text-gray-800 h-screen flex flex-col md:flex-row">

  @include('admin.partials.navbar')
<main class="flex-1 h-full overflow-auto no-scrollbar">


    {{-- Content --}}
    @include('admin.menu.about.content')
  </main>

</body>
</html>
