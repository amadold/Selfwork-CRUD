<x-layout>
    <x-navbar />
    <h2 class="text-center my-5">Publish a Product</h2>
    <form method="POST" action="{{ route('store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title">
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" id="price" name="price">
        </div>
        <div class="form-field">
            <label for="img" class="form-label">Default file input example</label>
            <input class="form-control" type="file" id="img" name="img">
        </div>
        <div class="form-field">
            <label for="content" class="form-label">Message</label>
            <textarea class="form-control" id="content" name="content" rows="3"></textarea>
            <div class="form-text">
            </div>
        </div>
        <button type="submit" class="btn-solid theme-primary">Submit</button>
    </form>
</x-layout>
