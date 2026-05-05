<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Password Baru - QuickDine</title>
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

<body class="bg-[#F3EFE9] min-h-screen flex items-center justify-center p-4 font-sans text-secondary">

    <div class="bg-white rounded-[2.5rem] p-10 lg:p-14 shadow-2xl relative w-full max-w-md border border-[#EAE3D9]">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-14 h-14 rounded-2xl bg-green-500 flex items-center justify-center text-white text-2xl font-black shadow-lg shadow-green-500/30">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div>
                <h1 class="text-2xl font-black tracking-tight text-secondary">Password Baru</h1>
            </div>
        </div>

        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-2xl mb-6 text-sm font-bold shadow-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf

            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-[#A69C94] ml-1">Akun (Email)</label>
                <div class="relative opacity-70">
                    <i class="fas fa-user-check absolute left-4 top-1/2 transform -translate-y-1/2 text-green-500"></i>
                    <input type="email" name="email" value="{{ $email }}" readonly class="w-full bg-[#FDFBF7] border border-[#EAE3D9] text-secondary rounded-2xl pl-12 pr-4 py-3 font-bold cursor-not-allowed">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-[#A69C94] ml-1">Password Baru</label>
                <div class="relative">
                    <i class="fas fa-key absolute left-4 top-1/2 transform -translate-y-1/2 text-[#D0C8BF]"></i>
                    <input type="password" name="password" required minlength="6" class="w-full bg-[#FDFBF7] border border-[#EAE3D9] text-secondary rounded-2xl pl-12 pr-4 py-3.5 font-bold focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm" placeholder="Minimal 6 karakter">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-widest text-[#A69C94] ml-1">Konfirmasi Password</label>
                <div class="relative">
                    <i class="fas fa-check-double absolute left-4 top-1/2 transform -translate-y-1/2 text-[#D0C8BF]"></i>
                    <input type="password" name="password_confirmation" required minlength="6" class="w-full bg-[#FDFBF7] border border-[#EAE3D9] text-secondary rounded-2xl pl-12 pr-4 py-3.5 font-bold focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm" placeholder="Ketik ulang password baru">
                </div>
            </div>

            <button type="submit" class="w-full bg-secondary hover:bg-black text-white font-bold py-4 rounded-2xl transition-all shadow-xl active:scale-95 flex justify-center items-center gap-2 mt-4">
                <i class="fas fa-save"></i> Simpan & Login
            </button>
        </form>
    </div>

</body>

</html>