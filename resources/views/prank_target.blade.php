<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Wifi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black flex flex-col items-center justify-center min-h-screen p-4 text-white">

    <div class="text-center">
        <img src="{{ asset('images/hantu.jpeg') }}" alt="Lolucon" class="max-w-xs md:max-w-md rounded-2xl shadow-2xl mx-auto mb-6 border-4 border-red-500">
        
        <h1 class="text-2xl font-bold animate-bounce text-red-500">KAMU KENA PRANK! 🤪</h1>
        <p class="text-zinc-400 text-sm mt-2">Menuju halaman utama dalam <span id="countdown" class="font-bold text-white text-lg">3</span> detik...</p>
    </div>

    <script>
        // Logika hitung mundur dan otomatis pindah ke TikTok
        let seconds = 3;
        const countdownEl = document.getElementById('countdown');
        
        // Ganti URL di bawah ini dengan link video atau profil TikTok target Anda
        const tiktokUrl = "https://www.tiktok.com/"; 

        const timer = setInterval(() => {
            seconds--;
            countdownEl.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(timer);
                window.location.href = tiktokUrl; // Otomatis pindah halaman
            }
        }, 1000);
    </script>

</body>
</html>