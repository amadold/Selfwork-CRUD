<x-layout>
    <x-navbar />
    <h2 class="text-center my-5">Product Details</h2>
    <div class="card-custom">
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <img src="{{ Storage::url($product->img) }}" class="card-img" alt="...">
                <h5 class="mt-2 mb-0">{{ $product->title }}</h5>
                <p class="card-text fg-2">{{ $product->content }}</p>
                <p class="card-text fg-2">{{ $product->price }}€</p>
                @auth
                    @if (Auth::id() == $product->user_id)
                        <button class="btn-outline theme-warning"><a class="text-decoration-none"
                                href="{{ route('edit_product', compact('product')) }}">Update</a></button>

                        <form method="POST" action="{{ route('delete_product', compact('product')) }}">
                            @csrf
                            @method('delete')
                            <button class="btn-outline theme-danger">Delete</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</x-layout>
