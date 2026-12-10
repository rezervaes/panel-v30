<!DOCTYPE html>
<html lang="en" class="h-full bg-white">

   <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <meta http-equiv="X-UA-Compatible" content="ie=edge" />
      <meta name="csrf-token" content="{{ csrf_token() }}" />
      <title>{{ env('APP_NAME') }}</title>

      <script src="https://preline.co/assets/js/hs-shared-helpers.js"></script>
      <script src="https://preline.co/assets/js/hs-apexcharts-helpers.js"></script>

      @vite (['resources/js/app.js', 'resources/css/app.css'])
   </head>

   <body class="relative flex h-dvh w-full flex-col overflow-hidden">
      {{-- Alertas del sistema --}}
      <div class="sticky z-500 top-0 w-full shrink-0">
         @include ('components.alertas')
      </div>

      {{-- Main --}}
      <section class="relative min-h-0 w-full min-w-0 flex-1">
         @include ('asset.header.header')

         <main class="h-full overflow-y-auto lg:pl-62">
            <div class="px-4 sm:px-6 lg:px-8 pb-10 lg:pt-0 pt-20">
               <section class="lg:w-full max-w-4xl mx-auto">
                  <div class="lg:pt-10 space-y-8">
                     @if (filled($panel_name ?? null))
                        <div class="caja mb-7 mt-2">
                           <h1 class="font-medium lg:text-xl text-md">{{ ucfirst($panel_name) }}</h1>
                        </div>
                     @endif

                     @yield ('contenido')
                  </div>
               </section>
            </div>
         </main>
      </section>

      @yield ('modales')
      @yield ('scripts')
   </body>

</html>
