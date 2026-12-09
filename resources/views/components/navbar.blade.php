<div class="container my-5">
    <nav class="nav d-flex align-items-center justify-content-between">
        @auth
            <div class="d-flex align-items-center">
                <a class="nav-link active" aria-current="page" href="/">Home</a>
                <a class="nav-link" href="{{ route('index') }}">All Posts</a>
                <a class="nav-link" href="{{ route('products_index') }}">All Products</a>
                <div class="btn-group">
                    <button class="btn-text theme-inverse" type="button" data-bs-toggle="menu" data-bs-auto-close="true"
                        aria-expanded="false">
                        Menu
                    </button>
                    <div class="menu">
                        <a class="menu-item" href="{{ route('create') }}">Create a Post</a>
                        <div class="menu-divider"></div>
                        <a class="menu-item" href="{{ route('products_create') }}">Create a Product</a>
                    </div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-outline theme-danger">Logout</button>
            </form>
        @else
            <div class="d-flex align-items-center">
                <a class="nav-link active" aria-current="page" href="/">Home</a>
                <a class="nav-link" href="{{ route('index') }}">All Posts</a>
                <a class="nav-link" href="{{ route('products_index') }}">All Products</a>
            </div>
            <div class="d-flex align-items-center">
                <a class="nav-link" href="{{ route('login') }}">Log in</a>
                <a class="nav-link" href="{{ route('register') }}">Sign up</a>
            @endauth
        </div>
    </nav>
</div>
