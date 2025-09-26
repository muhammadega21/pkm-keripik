<x-auth-layout :title="$title ?? 'Login'">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="card-title mb-4 text-center">Login</h4>
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    value="{{ old('email') }}" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Login</button>
                            </div>
                            <div class="d-grid mt-3">
                                <a href="{{ route('google.login') }}" class="btn btn-danger">
                                    <i class="bi bi-google"></i> Login dengan Google
                                </a>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <small>Belum punya akun?
                                <a href="{{ route('register') }}">Daftar di sini</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-auth-layout>
