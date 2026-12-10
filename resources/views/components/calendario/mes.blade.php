@props([
    'size' => 'md',
   'fecha'          => null,   {{-- Carbon|string|null → día activo --}}
   'diasConEventos' => [],     {{-- array 'Y-m-d' --}}
])

@php
   $sizes = ['sm' => ['day' => 'size-7 text-[10px]', 'nav' => 'p-2 text-xs'], 'md' => ['day' => 'size-8.5 text-[11px]', 'nav' => 'p-2.5 text-sm'], 'lg' => ['day' => 'size-10 text-sm', 'nav' => 'p-3 text-base']];
   $sizing = $sizes[$size] ?? $sizes['md'];


   $activo    = $fecha ? \Carbon\Carbon::parse($fecha) : \Carbon\Carbon::today();
   $hoy       = \Carbon\Carbon::today();
   $primerDia = $activo->copy()->startOfMonth();
   $diasEnMes = $activo->daysInMonth;

   // Offset: cuántas celdas vacías antes del día 1
   // Carbon: 0=dom…6=sab → necesitamos 0=lun…6=dom
   $dowPrimero = $primerDia->dayOfWeek;            // 0=dom
   $offset     = $dowPrimero === 0 ? 6 : $dowPrimero - 1; // 0=lun

   $mesesPHP = [
      1=>'Enero', 2=>'Febrero', 3=>'Marzo', 4=>'Abril', 5=>'Mayo', 6=>'Junio',
      7=>'Julio', 8=>'Agosto', 9=>'Septiembre', 10=>'Octubre', 11=>'Noviembre', 12=>'Diciembre',
   ];
@endphp

<div
   data-calendario-mes
   data-day-classes="{{ $sizing['day'] }}"
   data-activo="{{ $activo->translatedFormat('Y-m-d') }}"
   data-eventos="{{ json_encode($diasConEventos) }}"
   {{ $attributes->class('select-none w-full') }}
>
   {{-- Navegación de mes --}}
   <div class="flex items-center justify-between mb-3">
      <button type="button" data-accion="prev"
              class="rounded-sm bg-base-100 {{ $sizing['nav'] }} font-semibold shadow-xs inset-ring inset-ring-gray-300 hover:bg-base-200">
         <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
         </svg>
      </button>

      <span data-titulo class="text-sm font-semibold">
         {{ $mesesPHP[$activo->month] }} {{ $activo->year }}
      </span>

      <button type="button" data-accion="next"
              class="rounded-sm bg-base-100 {{ $sizing['nav'] }} font-semibold shadow-xs inset-ring inset-ring-gray-300 hover:bg-base-200">
         <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
         </svg>
      </button>
   </div>

   {{-- Cabecera días de la semana --}}
   <div class="grid grid-cols-7 text-center mb-1">
      @foreach(['L','M','X','J','V','S','D'] as $i => $letra)
      <span class="text-[10px] font-medium py-1
         {{ $i >= 5 ? 'text-base-content/30' : 'text-base-content/40' }}">
         {{ $letra }}
      </span>
      @endforeach
   </div>

   {{-- Grid de días --}}
   <div data-grid class="grid grid-cols-7 text-center gap-y-0.5">
      {{-- Celdas vacías iniciales --}}
      @for($i = 0; $i < $offset; $i++)
      <div></div>
      @endfor

      {{-- Días del mes --}}
      @for($day = 1; $day <= $diasEnMes; $day++)
      @php
         $fecha_dia = $primerDia->copy()->addDays($day - 1);
         $fechaStr  = $fecha_dia->translatedFormat('Y-m-d');
         $esHoy     = $fecha_dia->isSameDay($hoy);
         $esActivo  = $fecha_dia->isSameDay($activo) && !$esHoy;
         $esFinde   = $fecha_dia->isWeekend();
         $tieneEv   = in_array($fechaStr, $diasConEventos);
      @endphp

      <button type="button"
              data-fecha="{{ $fechaStr }}"
              class="dayfetch relative flex flex-col items-center justify-center mx-auto {{ $sizing['day'] }} rounded-full transition-colors
                 @if($esHoy)    bg-primary text-primary-content font-bold
                 @elseif($esActivo) ring-1 ring-primary text-primary
                 @elseif($esFinde)  text-base-content/40 hover:bg-base-content/7
                 @else              text-base-content hover:bg-base-content/7
                 @endif">
         {{ $day }}
         @if($tieneEv && !$esHoy)
         <span class="absolute bottom-0.5 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-primary"></span>
         @endif
      </button>
      @endfor
   </div>
</div>

@once
<script>
(function () {
   const MESES  = ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
                   'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
   const LETRAS = ['L','M','X','J','V','S','D'];

   // ── Utilidades ────────────────────────────────────────────────
   function toYMD(d) {
      return d.getFullYear() + '-'
           + String(d.getMonth() + 1).padStart(2,'0') + '-'
           + String(d.getDate()).padStart(2,'0');
   }

   function parseLocal(ymd) {
      const [y, m, d] = ymd.split('-').map(Number);
      return new Date(y, m - 1, d);
   }

   function diasEnMes(anyo, mes) {
      return new Date(anyo, mes + 1, 0).getDate();
   }

   /** Offset (0=lun) del primer día del mes */
   function offsetMes(anyo, mes) {
      const dow = new Date(anyo, mes, 1).getDay(); // 0=dom
      return dow === 0 ? 6 : dow - 1;
   }

   // ── Render del grid ───────────────────────────────────────────
   function renderGrid(container, anyo, mes, activo, eventos) {
      const hoyStr    = toYMD(new Date());
      const activoStr = toYMD(activo);
      const grid      = container.querySelector('[data-grid]');
      const total     = diasEnMes(anyo, mes);
      const offset    = offsetMes(anyo, mes);

      grid.innerHTML = '';

      // Celdas vacías
      for (let i = 0; i < offset; i++) {
         grid.appendChild(document.createElement('div'));
      }

      // Días
      for (let day = 1; day <= total; day++) {
         const fecha     = new Date(anyo, mes, day);
         const fechaStr  = toYMD(fecha);
         const esHoy     = fechaStr === hoyStr;
         const esActivo  = fechaStr === activoStr && !esHoy;
         const esFinde   = fecha.getDay() === 0 || fecha.getDay() === 6;
         const tieneEv   = eventos.includes(fechaStr);

         let cls = 'dayfetch relative flex flex-col items-center justify-center mx-auto ' + container.dataset.dayClasses + ' rounded-full transition-colors ';
         if      (esHoy)    cls += 'bg-primary text-primary-content font-bold';
         else if (esActivo) cls += 'ring-1 ring-primary text-primary active';
         else if (esFinde)  cls += 'text-base-content/40 hover:bg-base-content/7';
         else               cls += 'text-base-content hover:bg-base-content/7';

         const btn = document.createElement('button');
         btn.type = 'button';
         btn.dataset.fecha = fechaStr;
         btn.className = cls;
         btn.innerHTML = day
            + (tieneEv && !esHoy
               ? '<span class="absolute bottom-0.5 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-primary pointer-events-none"></span>'
               : '');

         grid.appendChild(btn);
      }

      // Título
      container.querySelector('[data-titulo]').textContent =
         MESES[mes] + ' ' + anyo;
   }

   // ── Inicialización ────────────────────────────────────────────
   function init(container) {
      let activo  = parseLocal(container.dataset.activo);
      let eventos = JSON.parse(container.dataset.eventos || '[]');
      let anyo    = activo.getFullYear();
      let mes     = activo.getMonth();

      container.querySelector('[data-accion="prev"]').addEventListener('click', () => {
         mes--;
         if (mes < 0) { mes = 11; anyo--; }
         renderGrid(container, anyo, mes, activo, eventos);
      });

      container.querySelector('[data-accion="next"]').addEventListener('click', () => {
         mes++;
         if (mes > 11) { mes = 0; anyo++; }
         renderGrid(container, anyo, mes, activo, eventos);
      });

      // Delegación de clicks en días
      container.querySelector('[data-grid]').addEventListener('click', e => {
         const btn = e.target.closest('[data-fecha]');
         if (!btn) return;
         activo = parseLocal(btn.dataset.fecha);
         container.dataset.activo = toYMD(activo);
         // Aseguramos que la vista se queda en el mes del día clicado
         anyo = activo.getFullYear();
         mes  = activo.getMonth();
         renderGrid(container, anyo, mes, activo, eventos);
         container.dispatchEvent(new CustomEvent('calendario:seleccion', {
            bubbles: true,
            detail: { fecha: toYMD(activo) }
         }));
      });

      // API pública para sincronización externa
      container._mesUpdate = function(fechaStr) {
         activo = parseLocal(fechaStr);
         anyo   = activo.getFullYear();
         mes    = activo.getMonth();
         container.dataset.activo = fechaStr;
         renderGrid(container, anyo, mes, activo, eventos);
      };
   }

   function initAll() {
      document.querySelectorAll('[data-calendario-mes]:not([data-init])').forEach(el => {
         el.dataset.init = 'true';
         init(el);
      });
   }

   if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initAll);
   } else {
      initAll();
   }

   // Sincronización: cuando la tira semanal selecciona un día, actualizar este calendario
   document.addEventListener('tira:seleccion', e => {
      document.querySelectorAll('[data-calendario-mes]').forEach(el => {
         if (el !== e.target && el._mesUpdate) el._mesUpdate(e.detail.fecha);
      });
   });
})();
</script>
@endonce
