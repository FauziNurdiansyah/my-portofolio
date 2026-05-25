<section id="hero" data-aos="fade-up" x-data="{ lang: 'id' }" class="min-h-screen relative overflow-hidden bg-gradient-to-br from-sky-50 via-white to-blue-100">
    {{-- soft background --}}
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-0 right-0 w-96 h-96 bg-sky-200 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-blue-100 rounded-full blur-3xl"></div>
    </div>

    {{-- NAVBAR --}}
    {{-- <nav class="fixed top-0 w-full z-50 bg-white/60 dark:bg-slate-950 backdrop-blur-md border-b border-slate-200/50">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-lg font-bold text-sky-700">
                Fauzi.dev
            </h1>
            
            <div class="hidden md:flex gap-7 text-sm items-center">
                <a href="#about" class="hover:text-sky-600">
                    About
                </a>
                <a href="#skills" class="hover:text-sky-600">
                    Skills
                </a>
                <a href="#experience" class="hover:text-sky-600">
                    Journey
                </a>
                <a href="#projects" class="hover:text-sky-600">
                    Projects
                </a>
                <a href="#contact" class="hover:text-sky-600">
                    Contact
                </a>
                
                language toggle
                <div class="flex bg-slate-100 rounded-full p-1">

                    <button @click="lang='id'" :class="lang==='id' ? 'bg-sky-600 text-white' :'text-slate-600'" class="px-3 py-1 rounded-full text-xs transition">
                        ID
                    </button>

                    <button @click="lang='en'" :class="lang==='en' ? 'bg-sky-600 text-white' :'text-slate-600'" class="px-3 py-1 rounded-full text-xs transition">
                        EN
                    </button>
                </div>
            </div>
        </div>
    </nav> --}}

    {{-- HERO --}}
    <div class="relative max-w-6xl mx-auto px-6 pt-36 pb-20 grid md:grid-cols-2 gap-16 items-center">

        {{-- LEFT --}}
        <div>
            <p class="text-sky-600 font-medium mb-3">
                Hello, I'm Fauzi 👋
            </p>

            <h2 class="text-4xl md:text-6xl font-bold leading-tight text-slate-800">
                Backend Developer
                <br>
                IT Graduate
                <br>
                Web Developer
            </h2>

            {{-- bilingual text --}}
            <p x-show="lang=='id'" class="mt-6 text-lg leading-relaxed text-slate-600">
                Membangun solusi digital melalui
                pembelajaran, pengalaman,
                dan dedikasi.
            </p>

            <p x-show="lang=='en'" class="mt-6 text-lg leading-relaxed text-slate-600">
                Building digital solutions
                through learning,
                experience,
                and dedication.
            </p>

            {{-- CTA --}}
            <div class="mt-8 flex gap-4 flex-wrap">

                <a href="#projects" class="px-6 py-3 btn-premium bg-sky-600 text-white shadow-lg hover:scale-105 transition">
                    View Projects
                </a>

                <a href="#contact" class="px-6 py-3 btn-premium border border-slate-300 hover:bg-white transition">
                    Contact Me
                </a>
            </div>
        </div>

        {{-- RIGHT PHOTO --}}
        <div class="flex justify-center">
            <div class="relative w-80 h-[420px] rounded-[40px] overflow-hidden bg-white shadow-2xl">
                <img src="{{ asset('images/profile.png') }}" class="w-full h-full object-cover hover:scale-105 duration-500">
            </div>
        </div>
    </div>
</section>