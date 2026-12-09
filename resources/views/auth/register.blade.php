<x-layout>
    <x-navbar />
    <form method="POST" action="{{ route('register') }}" class="row g-3">
        @csrf
        <div class="md:col-12">
            <label for="email" class="form-label" @required(true)>Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email">
            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <label for="name" class="form-label" @required(true)>Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                name="name">
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="md:col-6">
            <label for="password" class="form-label" @required(true)>Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                name="password">
            @error('password')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="md:col-6">
            <label for="password_confirmation" class="form-label" @required(true)>Password Confirmation</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
        </div>
        <div class="col-12">
            <div class="form-field">
                <input type="checkbox" id="gridCheck" name="checkbox" class="check" @required(true)>
                <label for="checkbox">
                    Check me out
                </label>
            </div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn-solid theme-primary">Sign in</button>
        </div>
    </form>
</x-layout>
