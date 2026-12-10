<el-dialog>
   <dialog id="sidebar" class="backdrop:bg-transparent lg:hidden">
      <el-dialog-backdrop class="fixed inset-0 bg-black/60 transition-opacity duration-300 ease-linear data-closed:opacity-0"></el-dialog-backdrop>

      <div tabindex="0" class="fixed inset-0 flex focus:outline-none">
         <el-dialog-panel class="group/dialog-panel relative mr-16 flex w-full max-w-xs flex-1 transform transition duration-300 ease-in-out data-closed:-translate-x-full">
            <div class="absolute top-0 left-full flex w-16 justify-center pt-5 duration-300 ease-in-out group-data-closed/dialog-panel:opacity-0">
               <button type="button" command="close" commandfor="sidebar" class="-m-2.5 p-2.5">
                  <span class="sr-only">Cerrar menú</span>
                  <x-heroicon-o-x-mark class="size-6 text-white" />
               </button>
            </div>

            <div class="relative flex grow flex-col bg-base-300 text-base-content dark:bg-neutral dark:text-neutral-content gap-y-5 overflow-y-auto px-6 pb-2">
               <div class="relative flex h-16 shrink-0 items-center">
                  <img src="/media/logo/icon.png" alt="" class="h-8 w-auto" />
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

<div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-62 lg:flex-col bg-base-300 dark:bg-neutral dark:text-neutral-content">
   <div class="flex grow flex-col gap-y-5 overflow-y-auto px-6">
      <div class="flex h-16 shrink-0 items-center">
         <img src="/media/logo/icon.png" alt="" class="h-8 w-auto" />
      </div>

      <nav class="flex flex-1 flex-col">
         <ul role="list" class="flex flex-1 flex-col gap-y-7">
            <li>
               <x-header.nav-items />
            </li>

            <li class="-mx-6 mt-auto p-2">
               <a href="{{ route('panel.ajustes') }}" class="flex items-center gap-3 p-3 text-sm/6 font-semibold bg-base-200 rounded-lg hover:bg-base-400">
                  <img src="@if (Auth::user()->avatar) {{ Storage::url(Auth::user()->avatar) }} @else /media/logo/logo.png @endif" alt="" class="size-7 rounded-lg bg-base-100 outline -outline-offset-1 outline-base-content/5" />
                  <span class="sr-only">Tu perfil</span>
                  <span aria-hidden="true">{{ ucfirst(Auth::user()->nombre) }} {{ ucfirst(Auth::user()->apellido) }}</span>
               </a>
            </li>
         </ul>
      </nav>
   </div>
</div>

<div class="fixed w-full top-0 z-40 flex h-16 items-center gap-x-6 bg-base-300 px-4 dark:bg-neutral sm:px-6 lg:hidden">
   <button type="button" command="show-modal" commandfor="sidebar" class="-m-2.5 p-2.5 text-base-content/80 hover:text-base-content lg:hidden">
      <span class="sr-only">Abrir menú</span>
      <x-heroicon-o-bars-3 class="size-6" />
   </button>

   <div class="ml-auto">
      <a href="{{ route('panel.ajustes') }}">
         <span class="sr-only">Tu perfil</span>
         <img src="@if (Auth::user()->avatar) {{ Storage::url(Auth::user()->avatar) }} @else /media/logo/logo.png @endif" alt="" class="size-8 rounded-full bg-base-200 outline -outline-offset-1 outline-base-content/5" />
      </a>
   </div>
</div>
