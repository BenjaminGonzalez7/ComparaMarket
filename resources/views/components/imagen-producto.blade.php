@props(['producto', 'carga' => 'lazy'])

@php($url = \App\Services\ImagenProducto::url($producto->imagen_clave))

@if ($url)
    <img src="{{ $url }}" alt="{{ $producto->nombre }}" loading="{{ $carga }}" decoding="async"
        style="width: 100%; height: 100%; object-fit: contain; border-radius: inherit;">
@else
    {{ $slot }}
@endif
