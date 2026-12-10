@props([
    'size' => 'md',
    'mainItems' => config('navigation.main', []),
    'sections' => config('navigation.sections', []),
    'itemClass' => null,
    'iconClass' => null,
])

@php
   $sizes = ['sm' => ['item' => 'p-1 text-xs', 'icon' => 'size-4'], 'md' => ['item' => 'p-1.5 lg:text-[14px] text-md', 'icon' => 'size-4.5'], 'lg' => ['item' => 'p-3 text-base', 'icon' => 'size-5']];
   $sizing = $sizes[$size] ?? $sizes['md'];
   $itemClass ??= 'hover:bg-blue-200/50 group flex items-center gap-x-2.5 rounded-md duration-300 ' . $sizing['item'];
   $iconClass ??= $sizing['icon'];
   $href = function (array $item) {
       if (!empty($item['url'])) {
           return $item['url'];
       }

       if (!empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route'])) {
           return route($item['route'], $item['params'] ?? []);
       }

       return '#';
   };

   $availableAt = function (array $item) {
       if (empty($item['available_from'])) {
           return null;
       }

       try {
           return \Carbon\Carbon::parse($item['available_from'])->startOfDay();
       } catch (\Throwable) {
           return null;
       }
   };

   $isLocked = fn(array $item) => $availableAt($item)?->isFuture() ?? false;

   $isHidden = fn(array $item) => $isLocked($item) && !($item['show_countdown'] ?? false);

   $counter = function (array $item) use ($availableAt) {
       $date = $availableAt($item);

       if (!$date || !$date->isFuture()) {
           return null;
       }

       $days = now()->startOfDay()->diffInDays($date, false);

       return $days <= 1 ? 'mañana' : $days . ' días';
   };

   $isActive = function (array $item) use (&$isActive) {
       if (!empty($item['active'])) {
           return request()->routeIs((array) $item['active']);
       }

       foreach ($item['items'] ?? [] as $child) {
           if ($isActive($child)) {
               return true;
           }
       }

       if (!empty($item['route'])) {
           return request()->routeIs($item['route']);
       }

       if (!empty($item['url'])) {
           return url()->current() === url($item['url']);
       }

       return false;
   };

   $classes = fn(array $item) => trim($itemClass . ' ' . ($isActive($item) ? 'font-medium text-blue-600 bg-primary/15 pl-3 hover:pl-3' : '') . ' ' . ($isLocked($item) ? 'pointer-events-none opacity-55' : ''));

   $groups = [
       [
           'items' => $mainItems,
           'class' => '-mx-2 space-y-0',
       ],
       ...array_map(
           fn(array $section) => [
               'label' => $section['label'] ?? null,
               'items' => $section['items'] ?? [],
               'class' => '-mx-2 mt-3 space-y-0',
           ],
           $sections,
       ),
   ];

   $navigationId = 'nav-' . Illuminate\Support\Str::lower(Illuminate\Support\Str::random(8));
@endphp

@foreach ($groups as $groupIndex => $group)
   <ul role="list" class="{{ $group['class'] }}">
      @if (!empty($group['label']))
         <li class="mb-1">
            <span class="font-medium text-xs text-base-content/60">
               {{ ucfirst($group['label']) }}
            </span>
         </li>
      @endif

      @foreach ($group['items'] as $itemIndex => $item)
         @continue($isHidden($item))
         <li>
            @if (!empty($item['items']))
               @php
                  $collapseOpen = $isActive($item);
                  $collapseToggleId = $navigationId . '-collapse-toggle-' . $groupIndex . '-' . $itemIndex;
                  $collapseId = $navigationId . '-collapse-' . $groupIndex . '-' . $itemIndex;
               @endphp
               <div class="w-full">
                  <button
                     id="{{ $collapseToggleId }}"
                     type="button"
                     class="hs-collapse-toggle {{ $collapseOpen ? 'open' : '' }} {{ $classes($item) }} w-full cursor-pointer"
                     aria-expanded="{{ $collapseOpen ? 'true' : 'false' }}"
                     aria-controls="{{ $collapseId }}"
                     data-hs-collapse="#{{ $collapseId }}"
                     aria-label="Abrir {{ $item['label'] }}">
                     @if (!empty($item['icon']))
                        <x-dynamic-component :component="$item['icon']" :class="$iconClass" />
                     @endif
                     <span>{{ ucfirst($item['label']) }}</span>
                     <x-heroicon-o-chevron-down class="hs-collapse-open:rotate-180 ml-auto size-4 transition-transform duration-300" />
                  </button>

                  <div
                     id="{{ $collapseId }}"
                     class="hs-collapse {{ $collapseOpen ? 'open' : 'hidden' }} w-full overflow-hidden transition-[height] duration-300"
                     role="region"
                     aria-labelledby="{{ $collapseToggleId }}">
                     <ul role="list" class="mt-1 space-y-0.5 ps-4">
                        @foreach ($item['items'] as $child)
                           @continue($isHidden($child))
                           <li>
                              <a
                                 href="{{ $isLocked($child) ? '#' : $href($child) }}"
                                 class="{{ $classes($child) }}"
                                 @if ($isLocked($child)) aria-disabled="true" title="Disponible en {{ $counter($child) }}" @endif>
                                 @if (!empty($child['icon']))
                                    <x-dynamic-component :component="$child['icon']" :class="$iconClass" />
                                 @endif
                                 <span>{{ $child['label'] }}</span>
                                 @if ($counter($child))
                                    <span class="ml-auto rounded-md bg-base-200 px-1.5 py-0.5 text-[10px] font-medium text-base-content/60">
                                       {{ $counter($child) }}
                                    </span>
                                 @endif
                              </a>
                           </li>
                        @endforeach
                     </ul>
                  </div>
               </div>
            @else
               <a href="{{ $isLocked($item) ? '#' : $href($item) }}" class="{{ $classes($item) }}" @if ($isLocked($item)) aria-disabled="true" title="Disponible en {{ $counter($item) }}" @endif>
                  @if (!empty($item['icon']))
                     <x-dynamic-component :component="$item['icon']" :class="$iconClass" />
                  @endif
                  <span>{{ ucfirst($item['label']) }}</span>
                  @if ($counter($item))
                     <span class="ml-auto rounded-md bg-base-200 px-1.5 py-0.5 text-[10px] font-medium text-base-content/60">
                        {{ $counter($item) }}
                     </span>
                  @endif
               </a>
            @endif
         </li>
      @endforeach
   </ul>
@endforeach
