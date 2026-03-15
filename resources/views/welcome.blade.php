<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Red Cell | Technical & Physical Surveillance</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
        <style>
            body {
                font-family: 'Instrument Sans', sans-serif;
            }
            .bg-dark {
                background-color: #0a0a0a;
            }
            .text-red {
                color: #FF4433;
            }
            .border-red {
                border-color: #FF4433;
            }
            html {
                scroll-behavior: smooth;
            }
        </style>
    </head>
    <body class="bg-[#0a0a0a] text-[#EDEDEC] min-h-screen">
        <header class="fixed top-0 w-full z-50 bg-[#0a0a0a]/80 backdrop-blur-md border-b border-[#3E3E3A]">
            <nav class="max-w-7xl mx-auto px-6 lg:px-8 h-40 flex items-center justify-between">
                <a href="/" class="flex items-center gap-2">
                    <img src="{{ Vite::logo('logoGrayHat.png') }}" alt="Red Cell Logo" class="h-32 w-auto">
                </a>
                <div class="hidden md:flex gap-8 text-sm font-medium items-center">
                    @foreach($categories as $category)
                        <a href="#category-{{ $category->id }}" class="hover:text-[#FF4433] transition-colors whitespace-nowrap">{{ $category->category }}</a>
                    @endforeach
                    <button onclick="toggleModal()" class="px-4 py-2 bg-[#FF4433] hover:bg-red-700 text-white rounded-md font-medium transition-all cursor-pointer">
                        Contact Us
                    </button>
                </div>
                @if (Route::has('login'))
                    <div class="flex gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm hover:text-[#FF4433] transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm hover:text-[#FF4433] transition-colors">Log in</a>
                        @endauth
                    </div>
                @endif
            </nav>
        </header>

        <main>
            <!-- Hero Section -->
            <section class="pt-48 pb-20 px-6 lg:px-8 max-w-7xl mx-auto flex flex-col items-center text-center">
                <div class="w-full mb-12 aspect-[21/9] bg-[#161615] rounded-xl border border-[#3E3E3A] overflow-hidden flex items-center justify-center">
                    <img src="{{ Vite::bannerImg('siteBanner.png') }}" alt="Site Banner" class="max-w-full max-h-full object-contain opacity-90">
                </div>
                <h1 class="text-4xl lg:text-6xl font-bold mb-6 tracking-tight">
                    Securing the <span class="text-[#FF4433]">Unseen</span>
                </h1>
                <p class="text-[#A1A09A] max-w-2xl text-lg mb-10 leading-relaxed">
                    Specialized solutions in Red Cell operations, advanced Technical Surveillance, and discreet Physical Surveillance. We identify vulnerabilities before they are exploited.
                </p>
                <div class="flex gap-4">
                    @if($categories->first())
                        <a href="#category-{{ $categories->first()->id }}" class="px-6 py-3 bg-[#161615] hover:bg-[#1E1E1C] text-white border border-[#3E3E3A] rounded-md font-medium transition-all">
                            Explore Services
                        </a>
                    @endif
                    <button onclick="toggleModal()" class="px-6 py-3 bg-[#FF4433] hover:bg-red-700 text-white rounded-md font-medium transition-all cursor-pointer">
                        Contact Us
                    </button>
                </div>
            </section>

            <!-- Categories Sections -->
            @foreach($categories as $index => $category)
                <section id="category-{{ $category->id }}" class="py-24 px-6 lg:px-8 border-t border-[#3E3E3A] {{ $index % 2 == 0 ? 'bg-[#161615]' : '' }} scroll-mt-40">
                    <div class="max-w-7xl mx-auto">
                        <div class="grid lg:grid-cols-2 gap-16 items-center">
                            <div class="{{ $index % 2 != 0 ? 'lg:order-last' : '' }}">
                                @php
                                    $titleParts = explode(' ', $category->category, 2);
                                @endphp
                                <h2 class="text-3xl font-bold mb-6">
                                    @if(count($titleParts) > 1)
                                        {{ $titleParts[0] }} <span class="text-[#FF4433]">{{ $titleParts[1] }}</span>
                                    @else
                                        <span class="text-[#FF4433]">{{ $category->category }}</span>
                                    @endif
                                </h2>

                                @if($category->category == 'Red Cell')
                                    <p class="text-[#A1A09A] text-lg mb-8 leading-relaxed">
                                        Our Red Cell team simulates sophisticated adversarial attacks to test your defenses. We go beyond traditional security audits to identify critical gaps in your physical, technical, and human infrastructure.
                                    </p>
                                    <ul class="space-y-4 text-[#EDEDEC]">
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>Adversarial Simulation & Penetration Testing</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>Security Posture Assessment</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>Vulnerability Discovery & Remediation</span>
                                        </li>
                                    </ul>
                                @elseif($category->category == 'Technical Surveillance')
                                    <p class="text-[#A1A09A] text-lg mb-8 leading-relaxed">
                                        Deploying state-of-the-art technical measures for monitoring and data collection. Our technical surveillance counter-measures (TSCM) ensure your privacy is maintained in a digital world.
                                    </p>
                                    <ul class="space-y-4 text-[#EDEDEC]">
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>Advanced Monitoring Systems</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>TSCM & Electronic Sweeps</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>Digital Intelligence Gathering</span>
                                        </li>
                                    </ul>
                                @elseif($category->category == 'Physical Surveillance')
                                    <p class="text-[#A1A09A] text-lg mb-8 leading-relaxed">
                                        Expert on-the-ground surveillance teams providing actionable intelligence. We maintain low profiles and high standards to deliver results in the most challenging environments.
                                    </p>
                                    <ul class="space-y-4 text-[#EDEDEC]">
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>Mobile & Static Surveillance</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>Asset Protection & Monitoring</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 text-[#FF4433]">●</span>
                                            <span>Discreet Intelligence Collection</span>
                                        </li>
                                    </ul>
                                @else
                                    <p class="text-[#A1A09A] text-lg mb-8 leading-relaxed">
                                        Professional {{ $category->category }} services tailored to your specific security needs and operational requirements.
                                    </p>
                                @endif
                            </div>

                            @if($category->category == 'Red Cell')
                                <div class="aspect-video bg-[#0a0a0a] rounded-xl border border-[#3E3E3A] overflow-hidden flex items-center justify-center">
                                    <img src="{{ Vite::rcImg('redcellAction.png') }}" alt="Red Cell Action" class="max-w-full max-h-full object-contain opacity-80 hover:opacity-100 transition-opacity duration-500">
                                </div>
                            @elseif($category->category == 'Technical Surveillance')
                                <div class="aspect-video bg-[#161615] rounded-xl border border-[#3E3E3A] overflow-hidden flex items-center justify-center">
                                    <img src="{{ Vite::techImg('technicalSurveillanceDB.png') }}" alt="Technical Surveillance Database" class="max-w-full max-h-full object-contain opacity-80 hover:opacity-100 transition-opacity duration-500">
                                </div>
                            @elseif($category->category == 'Physical Surveillance')
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="aspect-[3/4] bg-[#0a0a0a] rounded-xl border border-[#3E3E3A] overflow-hidden flex items-center justify-center">
                                        <img src="{{ Vite::physImg('physicalSurveillanceFemale.png') }}" alt="Physical Surveillance Female" class="max-w-full max-h-full object-contain opacity-80 hover:opacity-100 transition-opacity duration-500">
                                    </div>
                                    <div class="aspect-[3/4] bg-[#0a0a0a] rounded-xl border border-[#3E3E3A] overflow-hidden flex items-center justify-center">
                                        <img src="{{ Vite::physImg('physicalSurveillanceFoot.png') }}" alt="Physical Surveillance Foot" class="max-w-full max-h-full object-contain opacity-80 hover:opacity-100 transition-opacity duration-500">
                                    </div>
                                </div>
                            @else
                                <div class="aspect-video bg-[#0a0a0a] rounded-xl border border-[#3E3E3A] overflow-hidden flex items-center justify-center text-[#3E3E3A]">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            @endforeach
        </main>

        <footer class="py-12 border-t border-[#3E3E3A] text-center text-sm text-[#706f6c]">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col items-center gap-4">
                <img src="{{ Vite::logo('logoGrayHat.png') }}" alt="Red Cell Logo" class="h-24 w-auto opacity-50 grayscale hover:grayscale-0 transition-all duration-300">
                <div>
                    &copy; {{ date('Y') }} 454 Solutions, LLC. All rights reserved. Professional Surveillance Training Services.
                </div>
            </div>
        </footer>

        <!-- Contact Modal -->
        <div id="contact-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
            <div class="bg-[#161615] border border-[#3E3E3A] rounded-2xl w-full max-w-lg overflow-hidden shadow-2xl">
                <div class="p-6 border-b border-[#3E3E3A] flex justify-between items-center">
                    <h3 class="text-xl font-bold">Contact <span class="text-[#FF4433]">Us</span></h3>
                    <button onclick="toggleModal()" class="text-[#A1A09A] hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="contact-form" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium mb-1">Full Name</label>
                        <input type="text" id="name" name="name" required class="w-full bg-[#0a0a0a] border border-[#3E3E3A] rounded-lg px-4 py-2 focus:outline-none focus:border-[#FF4433] transition-colors">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium mb-1">Email Address</label>
                        <input type="email" id="email" name="email" required class="w-full bg-[#0a0a0a] border border-[#3E3E3A] rounded-lg px-4 py-2 focus:outline-none focus:border-[#FF4433] transition-colors">
                    </div>
                    <div>
                        <label for="category_id" class="block text-sm font-medium mb-1">Service Inquiring About</label>
                        <select id="category_id" name="category_id" class="w-full bg-[#0a0a0a] border border-[#3E3E3A] rounded-lg px-4 py-2 focus:outline-none focus:border-[#FF4433] transition-colors">
                            <option value="">Select a service</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium mb-1">Message</label>
                        <textarea id="message" name="message" rows="4" required class="w-full bg-[#0a0a0a] border border-[#3E3E3A] rounded-lg px-4 py-2 focus:outline-none focus:border-[#FF4433] transition-colors"></textarea>
                    </div>
                    <button type="submit" id="submit-btn" class="w-full py-3 bg-[#FF4433] hover:bg-red-700 text-white rounded-lg font-bold transition-all disabled:opacity-50">
                        Send Inquiry
                    </button>
                    <div id="status-message" class="hidden text-sm text-center"></div>
                </form>
            </div>
        </div>

        <script>
            function toggleModal() {
                const modal = document.getElementById('contact-modal');
                const form = document.getElementById('contact-form');
                const status = document.getElementById('status-message');

                if (modal.classList.contains('hidden')) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                } else {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                    form.reset();
                    status.classList.add('hidden');
                }
            }

            document.getElementById('contact-form').addEventListener('submit', async function(e) {
                e.preventDefault();
                const form = e.target;
                const btn = document.getElementById('submit-btn');
                const status = document.getElementById('status-message');
                const formData = new FormData(form);

                btn.disabled = true;
                btn.textContent = 'Sending...';
                status.classList.add('hidden');

                try {
                    const response = await fetch('{{ route('inquiry.store') }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        status.textContent = data.message;
                        status.className = 'text-green-500 text-sm text-center font-medium';
                        status.classList.remove('hidden');
                        setTimeout(() => toggleModal(), 2000);
                    } else {
                        throw new Error(data.message || 'Something went wrong');
                    }
                } catch (error) {
                    status.textContent = error.message;
                    status.className = 'text-red-500 text-sm text-center font-medium';
                    status.classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                    btn.textContent = 'Send Inquiry';
                }
            });
        </script>
    </body>
</html>
