{{--
  Template Name: Contact
--}}

@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="page-header">
      <h1>{{ get_the_title() }}</h1>
    </div>

    <div class="contact-info">
      <p>{{ __('Võta ühendust fotosessiooni broneerimiseks või küsimuste korral.', 'ekvi') }}</p>
      <p>
        <strong>E-post:</strong> <a href="mailto:info@ekvilibrist.ee">info@ekvilibrist.ee</a>
      </p>
    </div>

    @php(the_content())
  </div>
@endsection
