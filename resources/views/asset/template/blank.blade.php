<!DOCTYPE html>
<html data-theme="dark" lang="en" class="h-full w-full bg-base-100 text-base-content">

   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <title>{{ env('APP_NAME') }}</title>

      @vite(['resources/js/app.js', 'resources/css/app.css'])
   </head>

   <body class="h-full w-full">
      @yield('contenido')
      @yield('scripts')
   </body>

</html>
