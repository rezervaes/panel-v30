@extends('asset.template.blank')

@section('contenido')
   <!DOCTYPE html>
   <html lang="en" dir="ltr" class="relative min-h-full">

      <body class="bg-base-100">
         <!-- ========== MAIN CONTENT ========== -->
         <main class="flex min-h-full">
            <!-- Sidebar -->
            <div class="hidden min-h-screen lg:w-100 xl:w-107.5 bg-base-200 lg:flex flex-col justify-between p-6">
               <!-- Header -->
               <div class="flex flex-wrap justify-between items-center gap-2">
                  <a class="flex-none rounded-md text-xl inline-block font-semibold focus:outline-hidden focus:opacity-80" href="#" aria-label="Preline">
                     <svg class="w-[31px] h-auto" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                           d="M18.0835 3.23358C9.88316 3.23358 3.23548 9.8771 3.23548 18.0723V35.5832H0.583496V18.0723C0.583496 8.41337 8.41851 0.583252 18.0835 0.583252C27.7485 0.583252 35.5835 8.41337 35.5835 18.0723C35.5835 27.7312 27.7485 35.5614 18.0835 35.5614H16.7357V32.911H18.0835C26.2838 32.911 32.9315 26.2675 32.9315 18.0723C32.9315 9.8771 26.2838 3.23358 18.0835 3.23358Z"
                           class="fill-primary" fill="currentColor" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                           d="M18.0833 8.62162C12.8852 8.62162 8.62666 12.9245 8.62666 18.2879V35.5833H5.97468V18.2879C5.97468 11.5105 11.3713 5.97129 18.0833 5.97129C24.7954 5.97129 30.192 11.5105 30.192 18.2879C30.192 25.0653 24.7954 30.6045 18.0833 30.6045H16.7355V27.9542H18.0833C23.2815 27.9542 27.54 23.6513 27.54 18.2879C27.54 12.9245 23.2815 8.62162 18.0833 8.62162Z"
                           class="fill-primary" fill="currentColor" />
                        <path d="M24.8225 18.1012C24.8225 21.8208 21.8053 24.8361 18.0833 24.8361C14.3614 24.8361 11.3442 21.8208 11.3442 18.1012C11.3442 14.3815 14.3614 11.3662 18.0833 11.3662C21.8053 11.3662 24.8225 14.3815 24.8225 18.1012Z" class="fill-primary" fill="currentColor" />
                     </svg>
                  </a>
               </div>
               <!-- End Header -->

               <!-- Body -->
               <div>
                  <span class="text-2xl font-medium text-base-content">
                     La mejor suite del mercado para la gestión de negocios online.
                  </span>

                  <img class="dark:hidden" src="https://preline.co/assets/svg/pro/authentication-charts.svg" alt="Charts Mockups">
                  <img class="hidden dark:block" src="https://preline.co/assets/svg/pro/authentication-charts.svg" alt="Charts Mockups">
               </div>

               <div></div>
               <!-- End Body -->
            </div>
            <!-- End Sidebar -->

            <!-- Content -->
            <div class="grow px-5">
               <div class="h-full min-h-screen sm:w-md flex flex-col justify-center mx-auto space-y-5">
                  <!-- Title -->
                  <div>
                     <h1 class="text-xl sm:text-2xl font-semibold text-base-content">
                        Inicia sesión en
                     </h1>
                     <p class="mt-1 text-sm text-base-content/60">
                        Empieza a gestionar tu negocio online.
                     </p>
                  </div>
                  <!-- End Title -->

                  <form id="login" method="post" action="{{ route('auth.login') }}">
                     @csrf
                     <div class="space-y-5">
                        <div>
                           <x-forms.input label="Correo electrónico" name="email" />
                        </div>

                        <div>
                           <x-forms.input label="Contraseña" type="password" name="password" />
                        </div>

                        <fieldset hidden data-two-factor-challenge data-form-field="secret">
                           <legend class="mb-2 text-sm font-medium">Código de doble factor</legend>
                           <p class="mb-3 text-sm text-base-content/60">Introduce los seis dígitos de tu aplicación autenticadora.</p>
                           <div class="flex gap-2" data-hs-pin-input>
                              @for ($digit = 1; $digit <= 6; $digit++)
                                 <input type="text" name="secret[]" inputmode="numeric" pattern="[0-9]" maxlength="1" required disabled
                                    aria-label="Dígito {{ $digit }}" aria-describedby="login-secret-error" data-form-control data-hs-pin-input-item
                                    class="min-w-0 w-full rounded-lg border border-base-300 bg-base-100 py-3 text-center text-base-content focus:border-primary focus:ring-primary">
                              @endfor
                           </div>
                           <p id="login-secret-error" data-form-error aria-hidden="true" class="mt-2 hidden text-sm text-error"></p>
                        </fieldset>

                        <button type="submit" class="py-2.5 px-3 w-full inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg bg-primary border border-primary text-primary-content hover:bg-primary disabled:opacity-50 disabled:pointer-events-none">
                           Iniciar sesión
                        </button>
                     </div>
                  </form>

                  <p class="text-sm text-base-content/60">
                     ¿Nuevo en ?
                     <a class="inline-flex items-center gap-x-1 text-sm text-primary decoration-2 hover:underline font-medium focus:outline-hidden focus:underline" href="{{ route('registro') }}">
                        Registrarse
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <path d="m9 18 6-6-6-6" />
                        </svg>
                     </a>
                  </p>
               </div>
            </div>
            <!-- End Content -->
         </main>
         <!-- ========== END MAIN CONTENT ========== -->
      </body>

   </html>
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#login', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            if (response.redirect) {
               window.location.href = response.redirect;
            }
         },
      });
   </script>
@endsection
