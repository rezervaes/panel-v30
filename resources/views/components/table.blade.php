<div {{ $attributes->class('min-w-full rounded-md') }}>
   <div class="overflow-x-auto [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb">
      <table class="min-w-full divide-y divide-table-line">
         @if (isset($header) && $header->isNotEmpty())
            <thead class="bg-base-200">
               <tr>{{ $header }}</tr>
            </thead>
         @endif
         <tbody class="divide-y divide-table-line">
            {{ $slot }}
         </tbody>
      </table>
   </div>
</div>
