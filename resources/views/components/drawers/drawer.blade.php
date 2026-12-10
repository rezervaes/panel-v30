@props(['subid' => null, 'id', 'title', 'description' => null, 'anchura' => null, 'size' => 'md', 'closeLabel' => 'Cerrar panel', 'abrir' => false])

@php
   $widths = [
       'sm' => '24rem',
       'md' => '28rem',
       'lg' => '32rem',
       'xl' => '36rem',
       '2xl' => '42rem',
       'full' => '100%',
   ];

   $titleId = "{$id}-title";
   $descriptionId = "{$id}-description";
   $requestedWidth = (string) ($anchura ?? $size);
   $shouldOpen = filter_var($abrir, FILTER_VALIDATE_BOOLEAN);

   if (isset($widths[$requestedWidth])) {
       $maxWidth = $widths[$requestedWidth];
   } elseif (preg_match('/^\d+(?:\.\d+)?(?:px|rem|em|vw|vh|%)$/', $requestedWidth)) {
       $maxWidth = $requestedWidth;
   } elseif (ctype_digit($requestedWidth)) {
       $maxWidth = "{$requestedWidth}px";
   } else {
       $maxWidth = $widths['md'];
   }
@endphp

<el-dialog id="{{ $subid }}" @if ($shouldOpen) open @endif>
   <dialog
      id="{{ $id }}"
      aria-labelledby="{{ $titleId }}"
      @if ($description) aria-describedby="{{ $descriptionId }}" @endif
      {{ $attributes->class('fixed inset-0 size-auto max-h-none max-w-none overflow-hidden bg-transparent not-open:hidden backdrop:bg-transparent') }}>
      <el-dialog-backdrop class="absolute inset-0 bg-black/50 transition-opacity duration-500 ease-in-out data-closed:opacity-0"></el-dialog-backdrop>

      <div tabindex="0" class="absolute inset-0 pl-10 focus:outline-none sm:pl-16">
         <el-dialog-panel
            style="max-width: {{ $maxWidth }}"
            class="lg:p-3 ml-auto block size-full transform transition duration-500 ease-in-out data-closed:translate-x-full sm:duration-500">
            <div class="relative flex h-full flex-col overflow-hidden lg:rounded-2xl bg-base-100 shadow-xl">
               <header class="shrink-0 px-5 py-4 border-b">
                  <div class="flex items-start justify-between gap-4">
                     <div>
                        <h2 id="{{ $titleId }}" class="text-base font-semibold text-base-content">
                           {{ $title }}
                        </h2>

                        @if ($description)
                           <p id="{{ $descriptionId }}" class="mt-2 text-sm text-base-content/60">
                              {{ $description }}
                           </p>
                        @endif
                     </div>

                     <div class="flex h-6 shrink-0 items-center">
                        <button
                           type="button"
                           command="close"
                           commandfor="{{ $id }}"
                           class="relative rounded-md text-base-content/60 outline-none hover:text-base-content/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                           <span class="absolute -inset-1.5"></span>
                           <span class="sr-only">{{ $closeLabel }}</span>
                           <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                              <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                           </svg>
                        </button>
                     </div>
                  </div>
               </header>

               <div class="relative flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                  {{ $slot }}
               </div>

               @isset($footer)
                  <footer class="flex shrink-0 items-center justify-end gap-3 border-t border-base-400 bg-base-200 px-4 py-4 sm:px-6">
                     {{ $footer }}
                  </footer>
               @endisset
            </div>
         </el-dialog-panel>
      </div>
   </dialog>
</el-dialog>
