<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — BFC Academy</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/bfc-logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        * { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
        body { background: #f5f6fa; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card {
            width: 100%; max-width: 410px;
            background: #fff;
            border: 1px solid #e2e5ea;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            padding: 36px 32px;
        }
        .login-brand {
            text-align: center; margin-bottom: 28px;
        }
        .login-brand img {
            width: 86px; height: 86px; border-radius: 12px; object-fit: cover;
            box-shadow: 0 4px 14px rgba(0,0,0,0.18);
            border: 1px solid #1a2332; margin-bottom: 14px;
        }
        .login-brand h1 {
            font-size: 1.35rem; font-weight: 700; color: #1a2332; margin: 0; letter-spacing: .5px;
        }
        .login-brand p { color: #6c757d; font-size: .85rem; margin-top: 4px; }
        .btn-accent { background: #2c5282; border-color: #2c5282; color: #fff; }
        .btn-accent:hover { background: #234a73; border-color: #234a73; color: #fff; }
        .form-label { font-size: .85rem; font-weight: 500; color: #495057; }
        
        .swal2-popup.swal2-toast {
            box-shadow: 0 4px 14px rgba(0,0,0,0.12) !important;
            border: 1px solid #e2e5ea !important;
            font-size: 0.9rem !important;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">
            <img src="{{ asset('images/bfc-logo.jpg') }}" alt="BFC Academy">
            <h1>BFC ACADEMY</h1>
            <p>Management System & Academy Portal</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2" style="font-size:.85rem;">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@bfcacademy.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Masukkan password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-accent w-100 py-2">Masuk</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if(session('info'))
            Toast.fire({
                icon: 'info',
                title: @json(session('info'))
            });
        @endif

        @if(session('warning'))
            Toast.fire({
                icon: 'warning',
                title: @json(session('warning'))
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: @json(session('error'))
            });
        @endif

        @if($errors->any())
            Toast.fire({
                icon: 'error',
                title: 'Login Gagal: Periksa kembali email dan password Anda.'
            });
        @endif
    </script>
</body>
</html>
