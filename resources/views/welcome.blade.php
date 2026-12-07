<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EkstraKita</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-sky-airy min-h-screen overflow-hidden">

    <!-- SPLASH SCREEN -->
    <div id="splash-screen" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-sky-airy px-4">
        <div class="relative flex flex-col items-center text-center">
            <!-- Subtle Glow Ring behind Logo -->
            <div id="splash-ring" class="absolute -top-4 w-28 h-28 rounded-full bg-[#3B82F6]/20 blur-xl opacity-0 pointer-events-none"></div>

            <!-- Logo Icon -->
            <div id="splash-logo" class="relative w-20 h-20 bg-white border border-[#E2EEF9] rounded-3xl flex items-center justify-center shadow-[0_12px_32px_rgba(14,116,204,0.12)] mb-6 opacity-0">
                <span class="text-4xl font-extrabold text-[#111827]">E<span class="text-[#3B82F6]">.</span></span>
            </div>
            
            <!-- Logo Text -->
            <h1 id="splash-title" class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] tracking-wide mb-2 opacity-0">
                EkstraKita
            </h1>
            
            <!-- Subtitle -->
            <p id="splash-subtitle" class="text-[#64748B] text-xs sm:text-sm font-medium tracking-widest uppercase opacity-0">
                Kelola Ekstrakurikuler &amp; Seni Budaya
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loginUrl = "{{ route('login') }}";

            // Selalu jadwalkan redirect di awal agar tidak pernah macet
            setTimeout(() => {
                window.location.href = loginUrl;
            }, 2500);

            const showImmediately = () => {
                ['#splash-logo', '#splash-title', '#splash-subtitle'].forEach(sel => {
                    const el = document.querySelector(sel);
                    if (el) el.style.opacity = '1';
                });
            };

            if (window.Motion && window.Motion.animate) {
                try {
                    const { animate } = window.Motion;

                    // 1. Subtle glow ring
                    animate('#splash-ring',
                        { opacity: [0, 0.4], scale: [0.6, 1.15] },
                        { duration: 0.8, ease: 'easeOut' }
                    );

                    // 2. Logo Spring Pop (Motion v14 syntax: type: 'spring')
                    animate('#splash-logo',
                        { opacity: [0, 1], scale: [0.4, 1], y: [24, 0] },
                        { type: 'spring', stiffness: 260, damping: 18 }
                    );

                    // 3. Staggered Title & Subtitle Reveal
                    animate('#splash-title',
                        { opacity: [0, 1], y: [18, 0] },
                        { delay: 0.25, duration: 0.55, ease: [0.22, 1, 0.36, 1] }
                    );

                    animate('#splash-subtitle',
                        { opacity: [0, 1], y: [14, 0] },
                        { delay: 0.42, duration: 0.55, ease: [0.22, 1, 0.36, 1] }
                    );

                    // 4. Smooth Exit Fade-Out before redirect
                    setTimeout(() => {
                        animate('#splash-screen',
                            { opacity: [1, 0], scale: [1, 1.03] },
                            { duration: 0.4, ease: 'easeIn' }
                        );
                    }, 2100);
                } catch (e) {
                    showImmediately();
                }
            } else {
                showImmediately();
            }
        });
    </script>
</body>
</html>
