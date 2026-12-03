<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Apex') }}</title>

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-[#0f172a] antialiased ">
  <x-navbar />
  <main>
    @yield('content')
  </main>
  <x-footer />

  @if (session('success'))
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      window.Swal.fire({
        // toast: true,
        // position: 'top-end',
        icon: 'success',
        title: @json(session('success')),
        showConfirmButton: false,
        timer: 4500,
        timerProgressBar: true
      });
    });
  </script>
  @endif

  @if (session('error'))
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      window.Swal.fire({
        icon: 'error',
        title: 'Une erreur est survenue',
        text: @json(session('error')),
        confirmButtonText: 'Compris',
        confirmButtonColor: '#172554'
      });
    });
  </script>
  @endif
</body>




</html>