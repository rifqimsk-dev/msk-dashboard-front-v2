<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>
  </head>
  <body class="min-h-screen bg-gray-100">
    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">
      <!-- LEFT : BACKGROUND -->
      <div
        class="hidden md:flex relative items-center justify-center overflow-hidden"
      >
        <!-- Background Image -->
        <div
          class="absolute inset-0 bg-[url('https://recruitment.kemakmuran.com/assets/images/msk/MSK1.jpeg')] bg-cover bg-center"
        ></div>

        <!-- slate Gradient Overlay -->
        <div
          class="absolute inset-0 bg-gradient-to-br from-slate-950/90 via-slate-900/85 to-blue-950"
        ></div>

        <!-- DOF Glow (optional tapi cakep) -->
        <div
          class="absolute -top-32 -left-32 w-96 h-96 bg-slate-600/30 rounded-full blur-3xl"
        ></div>
        <div
          class="absolute bottom-0 right-0 w-96 h-96 bg-rose-500/20 rounded-full blur-3xl"
        ></div>

        <!-- Content -->
        <div class="relative z-10 text-white px-12 max-w-md">
          <h1 class="text-4xl font-bold leading-tight">Dashboard System</h1>
          <p class="mt-4 text-lg text-white/90">
            Login untuk mengakses dashboard dan monitoring data dengan aman dan
            cepat.
          </p>

          <div
            class="mt-10 border-t border-white/30 pt-6 text-sm text-white/80"
          >
            © 2025 PT Mitra Sendang Kemakmuran
          </div>
        </div>
      </div>

      <!-- RIGHT : LOGIN FORM -->
      <div class="flex items-center justify-center bg-white">
        <div class="w-full max-w-md px-8">
          <h2 class="text-3xl font-bold text-gray-800">Selamat Datang</h2>
          <p class="text-gray-500 mt-2 mb-8">Silakan login untuk melanjutkan</p>

          <form class="space-y-6" action="{{ route('login') }}" method="post">
            @csrf

            {{-- ALERT --}}
            @if (session('alert'))
            {{-- Akses ditolak --}}
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 shadow-sm">
                <!-- Icon -->
                <i class="fas fa-ban mt-0.5 text-red-600"></i>
                
                <!-- Content -->
                <div>
                    <h4 class="font-semibold leading-none">Akses Ditolak</h4>
                    <p class="mt-1 text-sm">Hak akses tidak ditemukan. Silakan hubungi administrator.</p>
                </div>
            </div>
            @endif

            @error('failed')
            {{-- Login Gagal --}}
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 shadow-sm">
                <!-- Icon -->
                <i class="fas fa-exclamation-triangle mt-0.5 text-red-600"></i>
                
                <!-- Content -->
                <div>
                    <h4 class="font-semibold leading-none">Login Gagal</h4>
                    <p class="mt-1 text-sm">Email atau Password yg anda masukkan salah</p>
                </div>
            </div>
            @enderror
            
            <!-- Username -->
            <div>
              <label class="block text-sm font-medium text-gray-600 mb-1">Username</label>
              <input type="text" name="email" autocomplete="off" placeholder="Masukkan username" class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"/>
              @error('email')
                <small class="text-red-600">{{ $message }}</small>
              @enderror
            </div>

            <!-- Password -->
            <div>
              <label class="block text-sm font-medium text-gray-600 mb-1">Password</label>
              <input type="password" name="password" autocomplete="off" placeholder="Masukkan password" class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition @error('password') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror"/>
              @error('password')
                <small class="text-red-600">{{ $message }}</small>
              @enderror
            </div>

            <div>
                <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <!-- Captcha Image -->
                    <div class="captcha">
                        <span class="inline-block overflow-hidden rounded-lg border">{!! captcha_img() !!}</span>
                    </div>

                    <!-- Reload Button -->
                    <button type="button" id="reload" class="flex items-center gap-2 rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition">
                        <i class="fas fa-undo"></i>
                        Reload
                    </button>
                </div>

                <!-- Input Captcha -->
                <input type="text" name="captcha" placeholder="Masukkan kode Captcha" class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition @error('captcha') border-slate-500 @enderror">
                </div>

                @error('captcha') <small class="text-red-600">Kode captcha tidak sesuai</small> @enderror
            </div>

            <!-- Remember -->
            <div class="flex items-center justify-between text-sm">
              <label class="flex items-center gap-2">
                <input type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                Ingat saya
              </label>

              <a href="#" class="text-indigo-600 hover:underline">Lupa password?</a>
            </div>

            <!-- Button -->
            <button type="submit" id="btn-login" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 rounded-lg shadow-lg shadow-slate-500/30 transition transform hover:-translate-y-0.5">
              Login
            </button>
          </form>
        </div>
      </div>
    </div>
    <script>
        document.getElementById('reload').addEventListener('click', function () {
            fetch('/reload-captcha')
            .then(res => res.json())
            .then(data => {
                document.querySelector('.captcha span').innerHTML = data.captcha;
            });
        });

        document.getElementById('btn-login').addEventListener('click', function() {
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sedang verifikasi...'; // opsional
            this.closest('form').submit();
        });
    </script>
  </body>
</html>
