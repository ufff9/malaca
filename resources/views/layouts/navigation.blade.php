<nav x-data="{ open: false }"
    class="fixed w-full z-50 top-0 bg-white/80 backdrop-blur-md border-b border-gray-200/50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="group flex items-center">
                        <span
                            class="text-2xl font-extrabold tracking-tighter text-indigo-700 transition group-hover:scale-105 transform">
                            MALACA<span class="text-orange-500">TOUR.</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="url('/')" :active="request()->is('/')"
                        class="text-sm font-semibold transition duration-300 hover:text-indigo-600">
                        {{ __('Home') }}
                    </x-nav-link>

                    <x-nav-link :href="route('explore')" :active="request()->routeIs('explore')"
                        class="text-sm font-semibold transition duration-300 hover:text-indigo-600">
                        {{ __('Paket Wisata') }}
                    </x-nav-link>

                    <x-nav-link :href="route('gallery')" :active="request()->routeIs('gallery')"
                        class="text-sm font-semibold transition duration-300 hover:text-indigo-600">
                        {{ __('Gallery') }}
                    </x-nav-link>

                    @auth
                        @if (Auth::user()->roles == 'ADMIN')
                            <div
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 select-none">
                                |</div>

                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')"
                                class="text-sm font-semibold text-orange-600 hover:text-orange-700">
                                {{ __('Admin Panel') }}
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                                class="text-sm font-semibold transition duration-300 hover:text-indigo-600">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-4 py-2 border border-indigo-100 text-sm leading-4 font-bold rounded-full text-indigo-700 bg-indigo-50/50 hover:bg-indigo-100 hover:text-indigo-800 focus:outline-none transition ease-in-out duration-150 shadow-sm">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-green-500 rounded-full me-2 animate-pulse"></div>
                                    {{ Auth::user()->name }}
                                </div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-5">
                        <a href="{{ route('login') }}"
                            class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Login</a>
                        <a href="{{ route('register') }}"
                            class="bg-indigo-600 text-white px-7 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition-all duration-300 transform hover:-translate-y-0.5">
                            Sign Up
                        </a>
                    </div>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }"
        class="hidden sm:hidden bg-white/95 backdrop-blur-md border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="url('/')" :active="request()->is('/')">
                {{ __('Home') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('explore')" :active="request()->routeIs('explore')">
                {{ __('Paket Wisata') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('gallery')" :active="request()->routeIs('gallery')">
                {{ __('Gallery') }}
            </x-responsive-nav-link>

            @auth
                @if (Auth::user()->roles == 'ADMIN')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-orange-600">
                        {{ __('Admin Panel') }}
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-bold text-base text-indigo-700">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="p-4 space-y-2">
                    <a href="{{ route('login') }}"
                        class="block w-full text-center py-2 text-gray-700 font-bold border border-gray-200 rounded-xl">Login</a>
                    <a href="{{ route('register') }}"
                        class="block w-full text-center py-2 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200">Sign
                        Up</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
