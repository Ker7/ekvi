{{--
  WooCommerce single product
--}}

@extends('layouts.app')

@section('content')
  <div class="container">
    @php(woocommerce_content())
  </div>
@endsection
