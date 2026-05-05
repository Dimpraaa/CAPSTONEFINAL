<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="10">
    <title>Status Pesanan - QuickDine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans antialiased pb-10">

    <header class="bg-white sticky top-0 z-10 shadow-sm">
        <div class="max-w-md mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800"><i class="fas fa-satellite-dish text-orange-500 mr-2"></i>Status Pesanan</h1>
            <div class="bg-orange-100 text-orange-600 px-3 py-1.5 rounded-full text-sm font-bold flex items-center gap-1.5">
                @if($order->order_type == 'take_away')
                <i class="fas fa-shopping-bag"></i> Take Away
                @else
                Meja {{ $order->table->table_number ?? '-' }}
                @endif
            </div>
        </div>
    </header>

    <div class="max-w-md mx-auto p-4 space-y-5">
        @if($order->payment_status == 'unpaid')
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center">
            <i class="fas fa-cash-register text-5xl text-orange-500 mb-4"></i>
            <h2 class="text-xl font-bold text-gray-800">Menunggu Pembayaran</h2>
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mt-4 text-left">
                <p class="text-sm text-gray-600">Pesanan belum diproses. Silakan ke kasir untuk membayar tunai sebesar <b>Rp {{ number_format($order->total_price, 0, ',', '.') }}</b>.</p>
            </div>
        </div>
        @else
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            @php
            $status = $order->status;
            $step2 = in_array($status, ['preparing', 'served']);
            $step3 = $status == 'served';
            @endphp
            <style>
                @keyframes sweep-line {
                    0% {
                        transform: translateX(-100%);
                    }

                    100% {
                        transform: translateX(100%);
                    }
                }

                .animate-sweep-line {
                    animation: sweep-line 1.5s infinite linear;
                }
            </style>

            <div class="w-full mt-4 mb-10 px-1">
                <div class="flex items-center justify-between w-full relative">

                    <div class="relative flex flex-col items-center z-20 shrink-0">
                        <div class="w-12 h-12 rounded-full border-4 border-white flex items-center justify-center bg-green-500 text-white shadow-md relative transition-colors duration-500">
                            <i class="fas fa-receipt"></i>
                            @if(!$step2 && !$step3)
                            <div class="absolute inset-0 rounded-full border-2 border-orange-400 animate-ping opacity-75 -m-1"></div>
                            @endif
                        </div>
                        <span class="absolute top-14 left-1/2 -translate-x-1/2 text-[10px] font-bold text-green-600 uppercase tracking-wider text-center w-max min-w-[5rem]">Diterima</span>
                    </div>

                    <div class="flex-1 h-1.5 mx-1.5 rounded-full overflow-hidden flex bg-gray-200">
                        @if($step3)
                        <div class="h-full w-full bg-green-500 transition-colors duration-500"></div>
                        @elseif($step2)
                        <div class="h-full w-full bg-orange-500 transition-colors duration-500"></div>
                        @else
                        <div class="h-full w-full relative overflow-hidden bg-orange-100 flex-1">
                            <div class="absolute inset-0 bg-gradient-to-r from-orange-100 via-orange-500 to-orange-100 animate-sweep-line opacity-90"></div>
                        </div>
                        @endif
                    </div>

                    <div class="relative flex flex-col items-center z-20 shrink-0">
                        @php
                        $step2Bg = $step3 ? 'bg-green-500 text-white' : ($step2 ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-400');
                        $step2Text = $step3 ? 'text-green-600' : ($step2 ? 'text-orange-500' : 'text-gray-400');
                        @endphp
                        <div class="w-12 h-12 rounded-full border-4 border-white flex items-center justify-center {{ $step2Bg }} shadow-md relative transition-colors duration-500">
                            <i class="fas fa-fire {{ ($step2 && !$step3) ? 'animate-pulse' : '' }}"></i>
                            @if($step2 && !$step3)
                            <div class="absolute inset-0 rounded-full border-2 border-orange-400 animate-ping opacity-75 -m-1"></div>
                            @endif
                        </div>
                        <span class="absolute top-14 left-1/2 -translate-x-1/2 text-[10px] font-bold {{ $step2Text }} uppercase tracking-wider text-center w-max min-w-[5rem] transition-colors duration-500">Diproses</span>
                    </div>

                    <div class="flex-1 h-1.5 mx-1.5 rounded-full overflow-hidden flex bg-gray-200">
                        @if($step3)
                        <div class="h-full w-full bg-green-500 transition-colors duration-500"></div>
                        @elseif($step2)
                        <div class="h-full w-full relative overflow-hidden bg-orange-100 flex-1">
                            <div class="absolute inset-0 bg-gradient-to-r from-orange-100 via-orange-500 to-orange-100 animate-sweep-line opacity-90"></div>
                        </div>
                        @endif
                    </div>

                    <div class="relative flex flex-col items-center z-20 shrink-0">
                        <div class="w-12 h-12 rounded-full border-4 border-white flex items-center justify-center {{ $step3 ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-400' }} shadow-md relative transition-colors duration-500">
                            <i class="fas {{ $order->order_type == 'take_away' ? 'fa-shopping-bag' : 'fa-check-double' }}"></i>
                        </div>
                        <span class="absolute top-14 left-1/2 -translate-x-1/2 text-[10px] font-bold {{ $step3 ? 'text-green-600' : 'text-gray-400' }} uppercase tracking-wider text-center w-max min-w-[5rem] leading-tight transition-colors duration-500">
                            @if($order->order_type == 'take_away')
                            Siap<br>Diambil
                            @else
                            Disajikan
                            @endif
                        </span>
                    </div>

                </div>
            </div>
        </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gray-50 p-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 text-sm">Ringkasan Pesanan</h3>
                <span class="text-xs font-mono text-gray-500 bg-white px-2 py-1 border rounded-md">ID: {{ substr($order->transaction_id, -6) }}</span>
            </div>
            <div class="p-4 space-y-3">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center text-sm">
                    <div class="flex gap-2">
                        <span class="font-bold bg-gray-100 px-2 py-0.5 rounded text-xs">{{ $item->quantity }}x</span>
                        <span class="font-semibold text-gray-700">{{ $item->menu->name }}</span>
                    </div>
                    <span class="font-bold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
            <div class="bg-gray-50 p-4 border-t border-gray-100">
                <div class="flex justify-between items-center font-bold text-gray-800 text-lg">
                    <span>Total Bayar</span>
                    <span class="text-orange-500">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-xs mt-3 text-gray-500">
                    <span>Metode Pembayaran:</span>
                    <span class="font-bold px-2 py-1 rounded uppercase {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ strtoupper($order->payment_method ?? 'TUNAI') }}
                        ({{ $order->payment_status == 'paid' ? 'LUNAS' : 'BELUM BAYAR' }})
                    </span>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            @php
            // Jika take away, gunakan session atau default angka meja sebelumnya agar tombol tidak error
            $fallbackTable = session('last_scanned_table', $order->table->table_number ?? '1');
            @endphp

            {{-- Cek apakah user sudah login --}}
            @auth
            <a href="/history/{{ $fallbackTable }}" class="w-full bg-gray-800 text-white font-bold py-3.5 rounded-xl flex justify-center items-center gap-2 shadow-sm active:scale-95 transition-transform">
                <i class="fas fa-history"></i> Riwayat Pesanan
            </a>
            @else
            {{-- Jika belum login, tampilkan pesan peringatan atau arahkan ke halaman login --}}
            <button onclick="alert('Silakan login terlebih dahulu untuk melihat riwayat pesanan Anda.')" class="w-full bg-gray-300 text-gray-600 font-bold py-3.5 rounded-xl flex justify-center items-center gap-2 shadow-sm cursor-not-allowed">
                <i class="fas fa-history"></i> Riwayat Pesanan (Perlu Login)
            </button>

            {{-- Opsi tambahan: tampilkan link login kecil di bawahnya --}}
            <p class="text-[10px] text-center text-gray-400 font-medium italic">
                Punya akun? <a href="{{ route('login') }}" class="text-orange-500 underline">Masuk di sini</a> untuk simpan riwayat.
            </p>
            @endauth

            <a href="{{ route('menu.index', $fallbackTable) }}" class="w-full bg-white text-gray-700 font-bold py-3.5 rounded-xl flex justify-center items-center gap-2 border border-gray-200 shadow-sm active:scale-95 transition-transform">
                <i class="fas fa-plus"></i> Pesan Menu Lain
            </a>
        </div>
    </div>
</body>

</html>