<el-dialog>
   <dialog id="sidebar" class="backdrop:bg-transparent lg:hidden">
      <el-dialog-backdrop class="fixed inset-0 bg-gray-900/80 transition-opacity duration-300 ease-linear data-closed:opacity-0"></el-dialog-backdrop>

      <div tabindex="0" class="fixed inset-0 flex focus:outline-none">
         <el-dialog-panel class="group/dialog-panel relative mr-16 flex w-full max-w-xs flex-1 transform transition duration-300 ease-in-out data-closed:-translate-x-full">
            <div class="absolute top-0 left-full flex w-16 justify-center pt-5 duration-300 ease-in-out group-data-closed/dialog-panel:opacity-0">
               <button type="button" command="close" commandfor="sidebar" class="-m-2.5 p-2.5">
                  <span class="sr-only">Cerrar menú</span>
                  <x-heroicon-o-x-mark class="size-6 text-white" />
               </button>
            </div>

            <div class="relative flex grow flex-col gap-y-5 overflow-y-auto bg-white px-6 pb-2">
               <div class="relative flex h-16 shrink-0 items-center">
                  <img src="/media/logo/icon.png" alt="Rezerva.es" class="h-8 w-auto" />
               </div>

               <nav class="relative flex flex-1 flex-col">
                  <ul role="list" class="flex flex-1 flex-col gap-y-7">
                     <li>
                        <x-header.nav-items
                           item-class="hover:bg-base-200 group flex items-center gap-x-3 rounded-md p-2 text-md text-base-content/80"
                           icon-class="size-5.5" />
                     </li>
                  </ul>
               </nav>
            </div>
         </el-dialog-panel>
      </div>
   </dialog>
</el-dialog>

<div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-62 lg:flex-col">
   <div class="flex grow flex-col gap-y-5 overflow-y-auto border-r border-gray-200 bg-white px-6">
      <div class="flex h-16 shrink-0 items-center">
         <img src="/media/logo/icon.png" alt="Rezerva.es" class="h-8 w-auto" />
      </div>

      <nav class="flex flex-1 flex-col">
         <ul role="list" class="flex flex-1 flex-col gap-y-7">
            <li>
               <x-header.nav-items />
            </li>

            <li class="-mx-6 mt-auto">
               <a href="{{ route('panel.ajustes') }}" class="flex items-center gap-x-4 px-6 py-3 text-sm/6 font-semibold text-gray-900 hover:bg-gray-50">
                  <img src="@if (Auth::user()->avatar) {{ Storage::url(Auth::user()->avatar) }} @else /media/logo/logo.png @endif" alt="" class="size-8 rounded-full bg-gray-50 outline -outline-offset-1 outline-black/5" />
                  <span class="sr-only">Tu perfil</span>
                  <span aria-hidden="true">{{ ucfirst(Auth::user()->nombre) }} {{ ucfirst(Auth::user()->apellido) }}</span>
               </a>
            </li>
         </ul>
      </nav>
   </div>
</div>

<div class="fixed w-full top-0 z-40 flex items-center gap-x-6 bg-white px-4 py-4 shadow-xs sm:px-6 lg:hidden">
   <button type="button" command="show-modal" commandfor="sidebar" class="-m-2.5 p-2.5 text-gray-700 hover:text-gray-900 lg:hidden">
      <span class="sr-only">Abrir menú</span>
      <x-heroicon-o-bars-3 class="size-6" />
   </button>

   <div class="ml-auto">
      <a href="{{ route('panel.ajustes') }}">
         <span class="sr-only">Tu perfil</span>
         <img src="@if (Auth::user()->avatar) {{ Storage::url(Auth::user()->avatar) }} @else /media/logo/logo.png @endif" alt="" class="size-8 rounded-full bg-gray-50 outline -outline-offset-1 outline-black/5" />
      </a>
   </div>
</div>
