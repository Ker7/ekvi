{{--
  Template Name: About
--}}

@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="page-header">
      <h1>{{ get_the_title() }}</h1>
    </div>

    @php
      $bio = get_field('bio_text');
      $photo = get_field('profile_photo');
      $years = get_field('experience_years');
      $equipment = get_field('equipment');
    @endphp

    @if ($photo)
      {!! wp_get_attachment_image($photo, 'medium_large') !!}
    @endif

    @if ($bio)
      <div class="bio">{!! $bio !!}</div>
    @endif

    @if ($years)
      <p>{{ sprintf(__('%d aastat kogemust', 'ekvi'), $years) }}</p>
    @endif

    @if ($equipment)
      <h2>{{ __('Varustus', 'ekvi') }}</h2>
      <ul>
        @foreach ($equipment as $item)
          <li>{{ $item['camera_body'] }} — {{ $item['lens'] }}</li>
        @endforeach
      </ul>
    @endif
  </div>
@endsection
