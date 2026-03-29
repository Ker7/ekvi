@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="page-header">
      <h1>{{ __('Lehte ei leitud', 'ekvi') }}</h1>
    </div>
    <p>{{ __('Kahjuks ei leidnud me otsitud lehte.', 'ekvi') }}</p>
    <a href="{{ home_url('/') }}" class="btn">{{ __('Tagasi avalehele', 'ekvi') }}</a>
  </div>
@endsection
