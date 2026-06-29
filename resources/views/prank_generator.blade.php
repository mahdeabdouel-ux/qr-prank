<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Prank Generator - Laravel 11</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white-900 text-white flex items-center justify-center min-h-screen p-4">

    <div class="bg-white-800 p-8 rounded-2xl shadow-2xl max-w-md w-full text-center border border-zinc-700">
        <h1 class="text-3xl font-extrabold text-black mb-2">Scan Qr Code </h1>

        <form action="{{ route('prank.generate') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition duration-200 shadow-lg shadow-red-900/40">
                Bikin QR Code Sekarang!
            </button>
        </form>

        @if(isset($qrCode))
            <div class="mt-8 pt-6 border-t border-zinc-700 flex flex-col items-center">
                <div class="bg-white p-4 rounded-xl shadow-inner">
                    {!! $qrCode !!}
                </div>
                {{-- <p class="text-xs text-zinc-500 mt-4">Scan QR di atas menggunakan kamera HP target.</p>
                <p class="text-xs text-zinc-600 break-all mt-1">Target Link: {{ $targetUrl }}</p> --}}
            </div>
        @endif
    </div>

</body>
</html>