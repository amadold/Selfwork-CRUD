<x-layout>
    <x-navbar />
    <form method="POST" action="{{ route('update_product', compact('product')) }}" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $product->title }}">
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">price</label>
            <input type="number" class="form-control" id="price" name="price" value="{{ $product->price }}">
        </div>
        <div class="form-field">
            <label for="img" class="form-label">Default file input example</label>
            <input class="form-control" type="file" id="img" name="img">
        </div>
        <div class="form-field">
            <label for="content" class="form-label">Message</label>
            <textarea class="form-control" id="content" name="content" rows="3">{{ $product->content }}</textarea>
            <div class="form-text">
            </div>
        </div>
        <button type="submit" class="btn-solid theme-primary">Submit</button>
    </form>
</x-layout>
