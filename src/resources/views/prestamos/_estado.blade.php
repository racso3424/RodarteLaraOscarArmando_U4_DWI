@php
    $color = ['Activo' => 'warning', 'Vencido' => 'danger', 'Devuelto' => 'success'][$prestamo->estado];
@endphp
<span class="badge text-bg-{{ $color }}">{{ $prestamo->estado }}</span>
