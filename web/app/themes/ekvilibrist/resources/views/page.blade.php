@extends('layouts.app')

@section('content')
  <div class="container">
    @while(have_posts()) @php(the_post())
      <div class="page-header">
        <h1>{{ get_the_title() }}</h1>
      </div>
      <div class="entry-content">
        @php(the_content())
      </div>
    @endwhile
  </div>
@endsection
