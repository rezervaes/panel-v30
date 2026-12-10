@props (['id', 'title', 'description' => null, 'size' => 'md', 'closeLabel' => 'Cerrar modal', 'abrir' => false, 'close' => null])

@php
   $sizes = [
       'sm' => 'sm:max-w-sm',
       'md' => 'sm:max-w-lg',
       'lg' => 'sm:max-w-2xl',
       'xl' => 'sm:max-w-4xl',
       'full' => 'sm:max-w-[calc(100%-2rem)]',
   ];

   $modalSize = $sizes[$size] ?? $sizes['md'];
   $titleId = $id . '-title';
   $descriptionId = $id . '-description';
   $shouldOpen = filter_var($abrir, FILTER_VALIDATE_BOOLEAN);
@endphp

<el-dialog @if ($shouldOpen) open @endif>
   <dialog id="{{ $id }}" aria-labelledby="{{ $titleId }}" @if ($description) aria-describedby="{{ $descriptionId }}" @endif {{ $attributes->class('fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent') }}>
      <el-dialog-backdrop class="fixed inset-0 bg-gray-500/75 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

      <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
         <el-dialog-panel @class ([
             'relative w-full transform overflow-hidden rounded-xl bg-layer p-0 text-left shadow-xl transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 data-closed:sm:translate-y-0 data-closed:sm:scale-95',
             $modalSize,
         ])>
            <div class="w-full text-left">
               <div class="w-full">
                  <h3 id="{{ $titleId }}" class="border-b text-base font-semibold text-foreground p-5">{{ $title }}</h3>

                  @if ($description)
                     <p id="{{ $descriptionId }}" class="mt-2 text-sm text-muted-foreground-1">{{ $description }}</p>
                  @endif

                  @if (!$slot->isEmpty())
                     <div class="w-full text-sm text-foreground">{{ $slot }}</div>
                  @endif
               </div>
            </div>

            @isset ($footer)
               <div class="p-5 gap-3 sm:flex border-t">{{ $footer }}</div>
            @endisset
         </el-dialog-panel>
      </div>
   </dialog>
</el-dialog>
