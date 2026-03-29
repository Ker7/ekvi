<footer class="site-footer">
  <div class="container">
    <p>&copy; {{ date('Y') }} {{ get_bloginfo('name') }}. {{ __('Kõik õigused kaitstud.', 'ekvi') }}</p>
    <p>
      <a href="{{ get_privacy_policy_url() }}">{{ __('Privaatsuspoliitika', 'ekvi') }}</a>
      &middot;
      <a href="{{ get_permalink(get_option('woocommerce_terms_page_id')) }}">{{ __('Tingimused', 'ekvi') }}</a>
    </p>
  </div>
</footer>
