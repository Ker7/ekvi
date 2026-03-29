<header class="site-header">
  <div class="container">
    <a class="site-logo" href="{{ home_url('/') }}">
      {{ get_bloginfo('name') }}
    </a>

    @if (has_nav_menu('primary_navigation'))
      <nav class="primary-nav" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
        {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]) !!}
      </nav>
    @endif
  </div>
</header>
