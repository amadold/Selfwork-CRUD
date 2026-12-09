<x-layout>
    <x-navbar />
    <h2 class="text-center my-5">Create a Post</h2>
    <form method="POST" action="{{ route('stored') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title">
            @error('title')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <input type="text" class="form-control @error('author') is-invalid @enderror" id="author"
                name="author">
            @error('author')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-field">
            <label for="img" class="form-label">Default file input example</label>
            <input class="form-control" type="file" id="img" name="img">
        </div>
        <div class="form-field">
            <label for="content" class="form-label">Message</label>
            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="3"></textarea>
            <div class="form-text"></div>
            @error('content')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn-solid theme-primary">Submit</button>
    </form>
</x-layout>
