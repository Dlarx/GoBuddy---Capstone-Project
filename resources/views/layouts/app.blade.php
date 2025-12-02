<!DOCTYPE html>
<html lang="en">
  <head>
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <meta charset="UTF-8">
    <title>GoBuddy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    
  </head>

  <body class="min-h-screen flex flex-col bg-gray-50">

    @livewire('navbar')
    
    <main class="flex-grow px-0 py-0">
      @yield('content')
    </main>

    @include('layouts.footer')

    <livewire:sign-in-modal />
    <livewire:sign-up-modal />
    <livewire:user-sign-up-modal />
    <livewire:business-sign-up-modal />
    
    @livewireScripts
    @stack('scripts')
  </body>
</html>
