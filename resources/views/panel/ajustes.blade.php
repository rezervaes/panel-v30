@extends('asset.template.panel')

@php
   $avatar = Auth::user()->avatar ? Storage::disk('s3')->url(Auth::user()->avatar) : null;
@endphp

@section('contenido')
   <div class="space-y-20 max-w-md mx-auto">

      {{-- Sección --}}
      <section class="space-y-6">
         <h6 class="font-medium">
            Ajustes del usuario
         </h6>

         <form id="act_usuario" action="{{ route('auth.act.usuario') }}">
            <div class="grid lg:grid-cols-2 grid-cols-1 gap-4">
               <x-forms.input rows="lg:1 df:1" name="nombre" label="Nombre" value="{{ Auth::user()->nombre }}" />
               <x-forms.input rows="lg:1 df:1" name="apellido" label="Apellido" value="{{ Auth::user()->apellido }}" />
               <x-forms.input disabled rows="lg:2 df:1" name="email" label="Correo electrónico" value="{{ Auth::user()->email }}" />

               <x-forms.avatar-input
                  name="avatar"
                  label="Avatar"
                  size="sm"
                  preview="{{ $avatar }}"
                  :max-size="2" />

               <div class="col-span-full">
                  <x-buttons.button type="submit" class="mt-5 w-full max-w-[90px]" size="sm" color="primary">
                     Guardar
                  </x-buttons.button>
               </div>
            </div>
         </form>
      </section>

      {{-- Sección --}}
      <section class="space-y-6">
         <h6 class="font-medium">
            Cambiar contraseña
         </h6>

         <form method="post" id="act_pass" action="{{ route('auth.act.pass') }}">
            <div class="grid lg:grid-cols-2 grid-cols-1 gap-4">
               <x-forms.input rows="lg:2 df:1" type="password" name="old-password" label="Contraseña actual" />
               <x-forms.strong-password rows="lg:2 df:1" type="password" name="password" label="Nueva contraseña" placeholder="" />
               <x-forms.input rows="lg:2 df:1" type="password" name="password_confirmation" label="Correo electrónico" />

               <div class="col-span-full">
                  <x-buttons.button type="submit" class="mt-5" size="sm" color="primary">
                     Cambiar contraseña
                  </x-buttons.button>
               </div>
            </div>
         </form>
      </section>

      {{-- Sección --}}
      <section class="space-y-6">
         <form method="post" id="cerrar_sesion" action="{{ route('auth.logout') }}">
            <div class="grid lg:grid-cols-2 grid-cols-1 gap-4">
               <div class="col-span-full">
                  <x-buttons.button type="submit" class="mt-5" size="sm" color="red">
                     Cerrar sesión
                  </x-buttons.button>
               </div>
            </div>
         </form>
      </section>

   </div>
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#act_usuario', {
         loadingText: 'Guardando...',
         success(response) {
            window.location.reload();
         },
      });
   </script>

   <script type="module">
      FormRequest.create('#act_pass', {
         loadingText: 'Guardando...',
         success(response) {
            window.location.reload();
         },
      });
   </script>

   <script type="module">
      FormRequest.create('#cerrar_sesion', {
         loadingText: 'Guardando...',
         success(response) {
            window.location.reload();
         },
      });
   </script>
@endsection
