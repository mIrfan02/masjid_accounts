<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Masjid & Madrassa Accounts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1a472a 0%, #2d6a4f 50%, #1b4332 100%); min-height: 100vh; display: flex; align-items: center; }
        .login-card { border-radius: 16px; box-shadow: 0 25px 50px rgba(0,0,0,0.3); overflow: hidden; }
        .login-header { background: linear-gradient(135deg, #1a472a, #2d6a4f); padding: 2rem; text-align: center; }
        .login-header h1 { font-size: 1.5rem; font-weight: 700; color: white; margin-bottom: 0.25rem; }
        .login-header p { color: rgba(255,255,255,0.8); font-size: 0.875rem; margin: 0; }
        .login-body { padding: 2rem; background: white; }
        .form-control:focus { border-color: #2d6a4f; box-shadow: 0 0 0 0.25rem rgba(45,106,79,0.25); }
        .btn-login { background: linear-gradient(135deg, #1a472a, #2d6a4f); border: none; padding: 0.75rem; font-size: 1rem; font-weight: 600; }
        .btn-login:hover { background: linear-gradient(135deg, #0f2d1a, #1b5e40); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="login-card">
                    <div class="login-header">
                        <div class="mb-2"><i class="fas fa-mosque fa-2x text-white"></i></div>
                        <h1>Masjid & Madrassa</h1>
                        <p>Funding Management System</p>
                    </div>
                    <div class="login-body">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                @foreach($errors->all() as $error)
                                    <div><i class="fas fa-exclamation-circle me-1"></i>{{ $error }}</div>
                                @endforeach
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="admin@masjid.local" required autofocus>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            <button type="submit" class="btn btn-success btn-login w-100 text-white">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-center text-white mt-3 opacity-75 small">© {{ date('Y') }} Masjid & Madrassa Accounts</p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
