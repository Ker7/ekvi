{{--
  Template Name: Homepage
--}}

@extends('layouts.app')

@section('content')
  @php
    $hero_image = get_field('hero_image');
    $hero_heading = get_field('hero_heading');
    $hero_subheading = get_field('hero_subheading');
    $hero_cta_text = get_field('hero_cta_text');
    $hero_cta_link = get_field('hero_cta_link');
    $about_intro = get_field('about_intro');
    $about_photo = get_field('about_photo');
  @endphp

  <section class="hero">
    @if ($hero_image)
      {!! wp_get_attachment_image($hero_image, 'full') !!}
    @endif
    <div class="hero-content">
      @if ($hero_heading)
        <h1>{{ $hero_heading }}</h1>
      @endif
      @if ($hero_subheading)
        <p>{{ $hero_subheading }}</p>
      @endif
      @if ($hero_cta_text && $hero_cta_link)
        <a href="{{ $hero_cta_link }}" class="btn">{{ $hero_cta_text }}</a>
      @endif
    </div>
  </section>

  @if ($about_intro)
    <section class="section">
      <div class="container">
        <div class="about-intro">
          @if ($about_photo)
            {!! wp_get_attachment_image($about_photo, 'medium_large') !!}
          @endif
          <div>{!! $about_intro !!}</div>
        </div>
      </div>
    </section>
  @endif

  @php
    $featured = get_posts([
      'post_type' => 'portfolio',
      'meta_key' => 'featured',
      'meta_value' => '1',
      'posts_per_page' => 6,
    ]);
  @endphp

  @if ($featured)
    <section class="section">
      <div class="container">
        <h2>{{ __('Valitud tööd', 'ekvi') }}</h2>
        <div class="portfolio-grid">
          @foreach ($featured as $project)
            <a href="{{ get_permalink($project) }}" class="portfolio-card">
              @if (has_post_thumbnail($project))
                {!! get_the_post_thumbnail($project, 'medium_large') !!}
              @endif
              <h3>{{ get_the_title($project) }}</h3>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @php
    $testimonials = get_posts([
      'post_type' => 'testimonial',
      'meta_key' => 'featured',
      'meta_value' => '1',
      'posts_per_page' => 3,
    ]);
  @endphp

  @if ($testimonials)
    <section class="section">
      <div class="container">
        <h2>{{ __('Klientide tagasiside', 'ekvi') }}</h2>
        @foreach ($testimonials as $testimonial)
          <blockquote class="testimonial">
            <p>{{ get_field('testimonial_text', $testimonial->ID) }}</p>
            <cite>— {{ get_field('client_name', $testimonial->ID) }}</cite>
          </blockquote>
        @endforeach
      </div>
    </section>
  @endif
@endsection
