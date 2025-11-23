<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | GoRenK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            transition: all 0.3s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to bottom right, #0f172a, #1e293b, #f1f5f9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-bg {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(8px);
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal-box {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            max-width: 420px;
            width: 100%;
            animation: fadeIn 0.5s ease-out;
        }

        .modal-box h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #eab308;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .modal-box h2 {
            text-align: center;
            font-size: 1.2rem;
            font-weight: 500;
            color: #1e293b;
            margin-bottom: 2rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #334155;
            font-weight: 600;
            font-size: 0.95rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            color: #1e293b;
            font-size: 1rem;
            outline: none;
        }

        input:focus {
            border-color: #eab308;
            box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.3);
        }

        button {
            width: 100%;
            padding: 0.75rem;
            background-color: #eab308;
            border: none;
            border-radius: 0.5rem;
            color: #000;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #facc15;
        }

        .login-text {
            text-align: center;
            margin-top: 1.5rem;
            color: #475569;
            font-size: 0.95rem;
        }

        .login-text a {
            color: #eab308;
            font-weight: 600;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="modal-bg">
        <section class="modal-box">
            <h1>GoRenK</h1>
            <h2>Buat Akun Baru</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" required
                        placeholder="Masukkan nama lengkap anda">
                </div>

                <div class="mb-4">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" required placeholder="Masukkan email anda">
                </div>

                <div class="mb-4">
                    <label for="password">Kata Sandi</label>
                    <input id="password" type="password" name="password" required placeholder="Masukkan kata sandi">
                </div>

                <div class="mb-4">
                    <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        placeholder="Ulangi kata sandi">
                </div>

                <button type="submit">Daftar</button>
            </form>

            <p class="login-text">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk Sekarang</a>
            </p>
            <br>
            <div style="text-align: center; margin-top: 1rem;">
                <a href="{{ url('/') }}"
                    style="
           color: #475569;
           font-weight: 600;
           text-decoration: none;
           transition: color 0.3s ease;
       "
                    onmouseover="this.style.color='#eab308'" onmouseout="this.style.color='#475569'">
                    Kembali ke Home
                </a>
            </div>
        </section>
        @if (session('success'))
            <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center" id="successModal">
                <div class="bg-white p-5 rounded-xl shadow-xl max-w-sm w-full animate-[fadeIn_0.3s]">
                    <h3 class="text-xl font-semibold text-green-600 mb-3">Berhasil</h3>

                    <p class="text-gray-700 text-sm mb-4">
                        {{ session('success') }}
                    </p>

                    <button onclick="document.getElementById('successModal').remove()"
                        class="w-full py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700">
                        Oke
                    </button>
                </div>
            </div>
        @endif
        @if ($errors->any())
            <div class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center" id="errorModal">
                <div class="bg-white p-5 rounded-xl shadow-xl max-w-sm w-full animate-[fadeIn_0.3s]">
                    <h3 class="text-xl font-semibold text-red-600 mb-3">Registrasi Gagal</h3>

                    <ul class="text-gray-700 text-sm mb-4">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>

                    <button onclick="document.getElementById('errorModal').remove()"
                        class="w-full py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700">
                        Mengerti
                    </button>
                </div>
            </div>
        @endif
    </div>
</body>

</html>
