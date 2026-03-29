@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="page-header">
      <h1>{{ __('Portfolio', 'ekvi') }}</h1>
    </div>

    @php
      $terms = get_terms(['taxonomy' => 'portfolio_category', 'hide_empty' => true]);
    @endphp

    @if ($terms && !is_wp_error($terms))
      <nav class="portfolio-filters">
        @foreach ($terms as $term)
          <a href="{{ get_term_link($term) }}">{{ $term->name }}</a>
        @endforeach
      </nav>
    @endif

    <div class="portfolio-grid">
      @while (have_posts())
        @php(the_post())
        <a href="{{ get_permalink() }}" class="portfolio-card">
          @if (has_post_thumbnail())
            {!! get_the_post_thumbnail(get_the_ID(), 'medium_large') !!}
          @endif
          <h2>{{ get_the_title() }}</h2>
          @php($desc = get_field('short_description'))
          @if ($desc)
            <p>{{ $desc }}</p>
          @endif
        </a>
      @endwhile
    </div>

    {!! get_the_posts_pagination() !!}
  </div>
@endsection
