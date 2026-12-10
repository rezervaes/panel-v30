<!DOCTYPE html>
<html lang="en" class="h-full bg-white">

   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <title>{{ env('APP_NAME') }}</title>

      @vite(['resources/js/app.js', 'resources/css/app.css'])
   </head>

   <body class="h-dvh w-full overflow-hidden">
      @include('asset.header.header')

      <main class="lg:pl-62 h-full">
         <div class="px-0 sm:px-0 lg:px-0 h-full">

            <section class="lg:w-full h-full">
               <div class="flex h-full min-h-0 flex-col">
                  @if (filled($panel_name ?? null))
                     <div class="caja my-7 shrink-0">
                        <h1 class="font-medium text-xl">
                           {{ ucfirst($panel_name) }}
                        </h1>
                     </div>
                  @endif

                  @yield('contenido')
               </div>
            </section>

         </div>
      </main>

      @yield('modales')
      @yield('scripts')
   </body>

</html>
