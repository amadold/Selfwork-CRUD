<x-layout>
    <x-navbar />
    <h2 class="text-center my-5">All Products</h2>
    <div class="container">
        <div class="d-flex align-items-center justify-content-around flex-wrap">
            @foreach ($products as $product)
                <div class="card my-5" style="width: 18rem;">
                    <div class="card-body">
                        <img src="{{ Storage::url($product->img) }}" class="card-img" alt="...">
                        <h5 class="mt-2 mb-0">{{ $product->title }}</h5>
                        <p class="card-text fg-2">{{ $product->content }}</p>
                        <p class="card-text fg-2">{{ $product->price }}€</p>
                        @auth
                            <button class="btn-outline theme-primary"><a class="text-decoration-none"
                                    href="{{ route('show_product', compact('product')) }}">Details</a></button>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
