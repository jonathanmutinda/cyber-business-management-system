
<x-guest-layout>
    <div
        class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-12"
        style="background:
            radial-gradient(circle at 10% 15%, rgba(56,189,248,0.35), transparent 35%),
            radial-gradient(circle at 90% 85%, rgba(220,38,38,0.20), transparent 35%),
            #dcecf5;"
    >

        

        {{-- Login Card --}}
        <div
            class="relative z-10 w-full max-w-md rounded-[32px] p-8 sm:p-12"
            style="background: #e5f0f6;
                   box-shadow: 15px 15px 35px rgba(163,177,195,0.55),
                              -15px -15px 35px rgba(255,255,255,0.9);"
        >

            {{-- Heading --}}
            <div class="mb-10 text-center">
                <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-slate-700">
                    Welcome to
                </h1>

                <h2 class="mt-2 text-2xl font-extrabold leading-tight text-sky-700">
                    Skillful Computers System
                </h2>

                <div class="mx-auto mt-5 h-1 w-16 rounded-full bg-gradient-to-r from-sky-500 to-red-500"></div>

                <p class="mt-5 text-sm text-slate-500">
                    Sign in to access your business dashboard
                </p>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mb-5" :status="session('status')" />

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-7">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-3 block text-sm font-bold text-slate-600">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Enter your email"
                        class="w-full rounded-2xl border-0 px-5 py-4 text-sm text-slate-700
                               placeholder:text-slate-400 focus:outline-none focus:ring-2
                               focus:ring-sky-400"
                        style="background: #e5f0f6;
                               box-shadow: inset 5px 5px 10px rgba(163,177,195,0.45),
                                           inset -5px -5px 10px rgba(255,255,255,0.9);"
                    >

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="mb-3 block text-sm font-bold text-slate-600">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full rounded-2xl border-0 px-5 py-4 text-sm text-slate-700
                               placeholder:text-slate-400 focus:outline-none focus:ring-2
                               focus:ring-red-300"
                        style="background: #e5f0f6;
                               box-shadow: inset 5px 5px 10px rgba(163,177,195,0.45),
                                           inset -5px -5px 10px rgba(255,255,255,0.9);"
                    >

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- Sign In Button --}}
                <button
                    type="submit"
                    class="w-full rounded-2xl py-4 text-sm font-extrabold tracking-wider
                           text-white transition duration-300 hover:-translate-y-1
                           hover:shadow-xl active:translate-y-0"
                    style="background: linear-gradient(110deg, #168bd2, #dc3b45);
                           box-shadow: 6px 6px 15px rgba(163,177,195,0.55),
                                       -4px -4px 12px rgba(255,255,255,0.8);"
                >
                    SIGN IN
                </button>
            </form>

            {{-- Footer --}}
            <div class="mt-10 text-center">
                <p class="text-xs font-medium text-slate-400">
                    &copy; {{ date('Y') }} Skillful Computers
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Business Management System
                </p>
            </div>

        </div>
    </div>
</x-guest-layout>
