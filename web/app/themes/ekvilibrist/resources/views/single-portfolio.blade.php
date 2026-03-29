@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="page-header">
      <h1>{{ get_the_title() }}</h1>
      @php
        $location = get_field('location');
        $date = get_field('shoot_date');
        $categories = get_the_terms(get_the_ID(), 'portfolio_category');
      @endphp
      <p>
        @if ($location)
          {{ $location }}
        @endif
        @if ($date)
          &middot; {{ date_i18n('d.m.Y', strtotime($date)) }}
        @endif
      </p>
      @if ($categories && !is_wp_error($categories))
        <p>
          @foreach ($categories as $cat)
            <a href="{{ get_term_link($cat) }}">{{ $cat->name }}</a>{{ !$loop->last ? ', ' : '' }}
          @endforeach
        </p>
      @endif
    </div>

    @php($gallery = get_field('gallery'))
    @if ($gallery)
      <div class="gallery-grid">
        @foreach ($gallery as $image_id)
          {!! wp_get_attachment_image($image_id, 'large') !!}
        @endforeach
      </div>
    @endif

    <nav class="post-navigation">
      {!! get_previous_post_link('%link', '&larr; ' . __('Eelmine', 'ekvi')) !!}
      <a href="{{ get_post_type_archive_link('portfolio') }}">{{ __('Kõik projektid', 'ekvi') }}</a>
      {!! get_next_post_link('%link', __('Järgmine', 'ekvi') . ' &rarr;') !!}
    </nav>
  </div>
@endsection
