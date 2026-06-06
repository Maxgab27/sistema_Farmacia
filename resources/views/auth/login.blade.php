@extends('layouts.app')

@section('content')

<style>
    body {
        min-height: 100vh;
        background:
            linear-gradient(
                rgba(15, 23, 42, 0.80),
                rgba(15, 23, 42, 0.85)
            ),
            url('{{ asset('img/imagensenati.jpg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    .login-card {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255,255,255,0.18);
        box-shadow: 0 20px 40px rgba(0,0,0,.35);
        border-radius: 25px;
    }

    .login-title {
        color: white;
        font-weight: 700;
    }

    .login-subtitle {
        color: rgba(255,255,255,.8);
    }

    .form-control {
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.15);
        color: white;
        padding: 12px;
        border-radius: 12px;
    }

    .form-control:focus {
        background: rgba(255,255,255,.18);
        color: white;
        border-color: #38bdf8;
        box-shadow: 0 0 15px rgba(56,189,248,.4);
    }

    .form-control::placeholder {
        color: rgba(255,255,255,.6);
    }

    .form-check-label,
    label {
        color: white;
    }

    .btn-login {
        background: linear-gradient(135deg,#2563eb,#0ea5e9);
        border: none;
        border-radius: 12px;
        font-weight: 600;
    }

    .btn-google {
        background: #dc3545;
        color: white;
        border-radius: 12px;
        font-weight: 600;
    }

    .btn-github {
        background: #212529;
        color: white;
        border-radius: 12px;
        font-weight: 600;
    }

    .social-btn {
        transition: .3s;
    }

    .social-btn:hover {
        transform: translateY(-3px);
    }

    .hospital-icon {
        font-size: 4rem;
        color: #38bdf8;
    }
</style>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">

```
    <div class="col-lg-5 col-md-7">

        <div class="login-card p-5">

            <div class="text-center mb-4">

                <i class="fas fa-hospital hospital-icon"></i>

                <h2 class="login-title mt-3">
                    Sistema Hospitalario
                </h2>

                <p class="login-subtitle">
                    Accede a la plataforma de gestión médica
                </p>

            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label>Email</label>

                    <input id="email"
                           type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Ingrese su correo"
                           required
                           autofocus>

                    @error('email')
                        <span class="invalid-feedback d-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Contraseña</label>

                    <input id="password"
                           type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password"
                           placeholder="Ingrese su contraseña"
                           required>

                    @error('password')
                        <span class="invalid-feedback d-block">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input"
                           type="checkbox"
                           name="remember"
                           id="remember">

                    <label class="form-check-label" for="remember">
                        Recordarme
                    </label>
                </div>

                <button type="submit"
                        class="btn btn-login btn-lg text-white w-100 mb-3">
                    Iniciar Sesión
                </button>

                <hr class="text-light">

                <a href="{{ route('login.google') }}"
                   class="btn btn-google social-btn w-100 mb-2">
                    <i class="fab fa-google me-2"></i>
                    Continuar con Google
                </a>

                <a href="{{ route('login.github') }}"
                   class="btn btn-github social-btn w-100">
                    <i class="fab fa-github me-2"></i>
                    Continuar con GitHub
                </a>

                @if (Route::has('password.request'))
                    <div class="text-center mt-4">
                        <a href="{{ route('password.request') }}"
                           class="text-info text-decoration-none">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>
                @endif

            </form>

        </div>

    </div>

</div>
```

</div>

@endsection
