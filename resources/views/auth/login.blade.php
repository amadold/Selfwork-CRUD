<x-layout>
    <x-navbar />
    <form class="row g-3" method="POST" action="{{ route('login') }}">
        @csrf
        <div class="md:col-12">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email">
        </div>
        <div class="md:col-12">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password">
        </div>
        <div class="col-12">
            <button type="submit" class="btn-solid theme-primary">Login</button>
        </div>
    </form>
</x-layout>
