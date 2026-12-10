<x-layout>
    <x-navbar />
    <h2 class="text-center my-5">All Posts</h2>
    <div class="container">
        <div class="d-flex aling-items-center justify-content-around flex-wrap">
            @foreach ($posts as $post)
                <div class="card my-5" style="width: 18rem;">
                    <div class="card-body">
                        <img src="{{ Storage::url($post->img) }}" class="card-img" alt="...">
                        <h5 class="mt-2 mb-0">{{ $post->title }}</h5>
                        <p class="card-text fg-2">{{ $post->author }}</p>
                        <p class="card-text fg-2">{{ $post->content }}</p>
                        @if ($post->user_id != null)
                            <p class="card-text fg-2">Created by: {{ $post->user->name }}</p>
                        @endif
                        <button class="btn-outline theme-primary"><a class="text-decoration-none"
                                href="{{ route('show_post', compact('post')) }}">Details</a></button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
