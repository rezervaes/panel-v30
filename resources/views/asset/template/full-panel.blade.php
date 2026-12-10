<!DOCTYPE html>
<html data-theme="light" lang="en" class="h-full bg-base-100">

   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <title>{{ env('APP_NAME') }}</title>

      @vite(['resources/js/app.js', 'resources/css/app.css'])
   </head>

   <body class="h-dvh w-full overflow-hidden bg-base-300 dark:bg-neutral">
      @include('asset.header.header')

      <x-panel-frame class="space-y-5 h-full" full>
         @yield('heder')
         <div class="space-y-3 p-3 h-full">
            @yield('contenido')
         </div>
      </x-panel-frame>

      @yield('modales')
      @yield('scripts')
   </body>

</html>
