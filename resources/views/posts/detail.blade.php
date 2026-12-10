<x-layout>
    <x-navbar />
    <h2 class="text-center my-5">Post Details</h2>
    <div class="card-custom">
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <img src="{{ Storage::url($post->img) }}" class="card-img" alt="...">
                <h5 class="mt-2 mb-0">{{ $post->title }}</h5>
                <p class="card-text fg-2">{{ $post->content }}</p>
                <p class="card-text fg-2">{{ $post->price }}</p>
                @auth
                    @if (Auth::id() == $post->user_id)
                        <button class="btn-outline theme-warning"><a class="text-decoration-none"
                                href="{{ route('edit_post', compact('post')) }}">Update</a></button>

                        <form method="POST" action="{{ route('delete_post', compact('post')) }}">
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
