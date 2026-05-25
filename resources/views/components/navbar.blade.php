<nav class="fixed top-0 left-0 right-0 z-50 backdrop-blur-lg bg-white/70 shadow-sm border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-6">
        <div class="h-20 flex items-center justify-between">
            {{-- LOGO --}}
            <a href="#hero" class="text-xl font-bold text-slate-800">
                Fauzi.dev
            </a>
            {{-- DESKTOP MENU --}}
            <div class="hidden md:flex items-center gap-8">
                @php
                    $menus = [
                        'hero' => 'Home',
                        'about' => 'About',
                        'skills' => 'Skills',
                        'experience' => 'Journey',
                        'projects' => 'Projects',
                        'contact' => 'Contact'
                    ];
                @endphp

                @foreach($menus as $id => $label)

                    <a href="#{{ $id }}" @click="if('{{ $id }}' === 'hero'){window.scrollTo({top:0,behavior:'smooth'});}" class="transition hover:text-sky-600" :class="activeSection === '{{ $id }}' ? 'text-sky-600 font-semibold' :'text-slate-600'">
                        {{ $label }}</a>
                @endforeach
            </div>
            {{-- HAMBURGER --}}
            <button @click="mobileMenu = !mobileMenu" class="md:hidden text-slate-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"
                    />
                </svg>
            </button>
        </div>
        {{-- MOBILE MENU --}}
        <div x-show="mobileMenu" x-transition class="md:hidden pb-5 flex flex-col gap-4">
            @foreach($menus as $id => $label)

                <a href="#{{ $id }}" @click="mobileMenu=false;if('{{ $id }}' === 'hero'){window.scrollTo({top:0,behavior:'smooth'});}" class="text-slate-600 hover:text-sky-600">
                    {{ $label }}
                </a>

            @endforeach
        </div>
    </div>
</nav>