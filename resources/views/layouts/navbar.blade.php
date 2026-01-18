<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
            @if (auth()->user()->role === 'user')
            <a class="nav-link active" aria-current="page" href="{{ route('home') }}">User Dashboard</a>
            @elseif (auth()->user()->role === 'admin')
            <a class="nav-link active" aria-current="page" href="{{ route('home') }}">{{ __('admin.dashboard') }}</a>
            @endif
        </li>
        <li class="nav-item">
            @if (auth()->user()->role === 'user')
            <a class="nav-link" href="{{ route('cart.index') }}">Cart</a>
            @elseif (auth()->user()->role === 'admin')
            <a class="nav-link" href="{{ route('product.create') }}">{{ __('admin.administration') }}</a>
            @endif
        </li>
        <li>
          <a href="{{ route('lang.change', 'en') }}">{{ __('admin.change_english') }}</a>
          <a href="{{ route('lang.change', 'id') }}">{{ __('admin.change_indo') }}</a>
        </li>
        <li class="nav-item">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </li>
      </ul>
    </div>
  </div>
</nav>