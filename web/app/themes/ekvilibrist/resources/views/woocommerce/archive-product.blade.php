{{--
  WooCommerce product archive / shop page
--}}

@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="page-header">
      @if (apply_filters('woocommerce_show_page_title', true))
        <h1>{!! woocommerce_page_title(false) !!}</h1>
      @endif
    </div>

    @php(woocommerce_content())
  </div>
@endsection
