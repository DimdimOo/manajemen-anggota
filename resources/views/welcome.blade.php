<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
    @vite('resources/css/app.css') 
    
    <style>
        /* 2. DEFINISIKAN FONT MONTSERRAT SEBAGAI FONT UTAMA BODY */
        body {
            font-family: 'Montserrat', sans-serif; 
            /* Warna default gelap (untuk kontras dengan teks putih) */
            /* background-color: #0d1117;  */
            background-image: url('/images/background.jpg');
            background-size: cover;
            /* Tambahkan background image Anda di sini */
        }
        /* Efek shadow teks yang kuat agar menonjol di atas gambar */
        .text-shadow-custom {
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
        }
    </style>
</head>
<body class="min-h-screen">
    
    <header class="absolute top-0 right-0 p-6 sm:p-8 z-10">
        @guest
            <div class="space-x-4 text-white text-lg ">
                <a href="{{ route('login') }}" 
                   class="font-semibold hover:text-indigo-400 transition duration-150">
                    Login
                </a>
                {{-- <a href="{{ route('register') }}" 
                   class="font-semibold hover:text-indigo-400 transition duration-150">
                    Register
                </a> --}}
            </div>
        @endguest

        @auth
            <div class="space-x-4 text-white text-lg ">
                <span class="font-semibold text-indigo-400">Halo, {{ Auth::user()->name }}</span>
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="font-semibold hover:text-red-400 transition duration-150">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        @endauth
    </header>

    <main class="min-h-screen flex items-center justify-center p-4 text-white">
        
        <div class="max-w-4xl text-center p-8 ">

            <h1 class="text-7xl sm:text-8xl md:text-9xl font-extrabold mb-4 tracking-tighter text-shadow-custom leading-none">
                SEKBER PAB
            </h1>
            
            <p class="text-2xl sm:text-3xl font-medium mt-4 text-indigo-200 text-shadow-custom">
                Sekretariat Bersama Pecinta Alam Banjarnegara
            </p>
            
        </div>
    </main>

</body>
</html>