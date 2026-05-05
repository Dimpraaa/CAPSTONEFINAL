<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - QuickDine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    colors: {
                        primary: '#B27C44',
                        primaryDark: '#8B5A2B',
                        secondary: '#352214',
                        bgLight: '#FDFBF7'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-[#F3EFE9] min-h-screen flex items-center justify-center p-4 font-sans text-secondary relative overflow-hidden">

    <div class="bg-white rounded-[2.5rem] p-10 lg:p-14 shadow-2xl relative w-full max-w-md z-10 border border-[#EAE3D9]">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-14 h-14 rounded-2xl bg-primary flex items-center justify-center text-white text-2xl font-black shadow-lg shadow-primary/30">
                <i class="fas fa-lock"></i>
            </div>
            <div>
                <h1 class="text-2xl font-black tracking-tight text-secondary">Lupa Password?</h1>
                <p class="text-sm font-bold text-[#A69C94] mt-1"></p>
            </div>
        </div>

        <div id="error-alert" class="bg-red-50 border border-red-200 text-red-600 px-5 py-3 rounded-2xl mb-6 text-sm font-bold shadow-sm hidden">
            <i class="fas fa-exclamation-triangle mr-2"></i> <span id="error-text"></span>
        </div>

        <form id="simulate-form" onsubmit="processSimulate(event)" class="space-y-6">
            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-[#A69C94] ml-1">Email Anda</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-[#D0C8BF]"></i>
                    <input type="email" name="email" required class="w-full bg-[#FDFBF7] border border-[#EAE3D9] text-secondary rounded-2xl pl-12 pr-4 py-3.5 font-bold focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm" placeholder="Masukkan alamat email">
                </div>
            </div>

            <button type="submit" id="btn-submit" class="w-full bg-primary hover:bg-primaryDark text-white font-bold py-4 rounded-2xl transition-all shadow-xl shadow-primary/30 active:scale-95 flex justify-center items-center gap-2">
                Kirim Tautan Reset <i class="fas fa-arrow-right text-sm"></i>
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-sm font-bold text-[#A69C94] hover:text-primary transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Login
            </a>
        </div>
    </div>

    <div id="loading-overlay" class="fixed inset-0 bg-secondary/90 z-50 hidden opacity-0 transition-opacity duration-500 flex flex-col items-center justify-center backdrop-blur-sm">
        <div class="w-20 h-20 border-4 border-primary border-t-transparent rounded-full animate-spin mb-6"></div>
        <h2 class="text-2xl font-black text-white tracking-widest uppercase mb-2">Memverifikasi</h2>
    </div>

    <script>
        const urlSimulate = "{{ route('password.simulate') }}";
        const urlReset = "{{ route('password.reset') }}";
        const csrfToken = "{{ csrf_token() }}";

        async function processSimulate(e) {
            e.preventDefault();
            const form = e.target;
            const btn = document.getElementById('btn-submit');
            const overlay = document.getElementById('loading-overlay');
            const errorAlert = document.getElementById('error-alert');
            const errorText = document.getElementById('error-text');

            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> Memproses...';
            btn.disabled = true;
            errorAlert.classList.add('hidden');

            try {
                // Gunakan variabel urlSimulate yang sudah aman
                const res = await fetch(urlSimulate, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        email: form.email.value
                    })
                });
                const data = await res.json();

                if (!res.ok) {
                    btn.innerHTML = 'Kirim Tautan Reset <i class="fas fa-arrow-right text-sm"></i>';
                    btn.disabled = false;
                    errorText.innerText = data.errors ? data.errors.email[0] : data.message;
                    errorAlert.classList.remove('hidden');
                    return;
                }

                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);

                setTimeout(() => {
                    window.location.href = urlReset;
                }, 5000);

            } catch (err) {
                btn.innerHTML = 'Kirim Tautan Reset <i class="fas fa-arrow-right text-sm"></i>';
                btn.disabled = false;
                errorText.innerText = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                errorAlert.classList.remove('hidden');
            }
        }
    </script>
</body>

</html>