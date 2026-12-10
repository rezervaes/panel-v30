<!DOCTYPE html>
<html class="bg-base-100 h-full" data-theme="light" lang="en">

<head>
   <meta charset="UTF-8">
   <meta content="width=device-width, initial-scale=1.0" name="viewport">
   <meta content="ie=edge" http-equiv="X-UA-Compatible">
   <meta content="{{ csrf_token() }}" name="csrf-token">
   <title>{{ env('APP_NAME') }}</title>

   @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class="bg-base-300 dark:bg-neutral h-dvh w-full overflow-hidden">
   @include('asset.header.header')

   <x-panel-frame class="space-y-5">
      @yield('heder')

      <div class="h-full w-full space-y-5 overflow-y-auto py-5">
         <div class="mx-auto w-full max-w-4xl space-y-5 px-4">
            @yield('contenido')
         </div>
      </div>
   </x-panel-frame>

   @yield('modales')
   @yield('scripts')
</body>

</html>
