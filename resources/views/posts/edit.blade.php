<x-layout>
    <x-navbar />
    <h2 class="text-center my-5">Edit the Post</h2>
    <form method="POST" action="{{ route('update_post', compact('post')) }}" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $post->title }}">
        </div>
        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" class="form-control" id="author" name="author" value="{{ $post->author }}">
        </div>
        <div class="form-field">
            <label for="img" class="form-label">Default file input example</label>
            <input class="form-control" type="file" id="img" name="img">
        </div>
        <div class="form-field">
            <label for="content" class="form-label">Message</label>
            <textarea class="form-control" id="content" name="content" rows="3">{{ $post->content }}</textarea>
            <div class="form-text">
            </div>
        </div>
        <button type="submit" class="btn-solid theme-primary">Submit</button>
    </form>
</x-layout>
