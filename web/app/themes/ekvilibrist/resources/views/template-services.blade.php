{{--
  Template Name: Services
--}}

@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="page-header">
      <h1>{{ get_the_title() }}</h1>
    </div>

    @php
      $services = get_field('services');
    @endphp

    @if ($services)
      @foreach ($services as $service)
        <div class="service-card">
          <h3>{{ $service['service_title'] }}</h3>

          @if ($service['service_price_from'])
            <p class="price-from">{{ __('Al', 'ekvi') }} {{ $service['service_price_from'] }}€</p>
          @endif

          @if ($service['service_description'])
            <p>{{ $service['service_description'] }}</p>
          @endif

          @if (!empty($service['service_includes']))
            <ul>
              @foreach ($service['service_includes'] as $include)
                <li>{{ $include['item'] }}</li>
              @endforeach
            </ul>
          @endif

          @if ($service['linked_product'])
            <a href="{{ get_permalink($service['linked_product']) }}" class="btn">
              {{ __('Broneeri', 'ekvi') }}
            </a>
          @endif
        </div>
      @endforeach
    @endif
  </div>
@endsection
