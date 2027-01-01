<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Dreame Homes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-[#071729] px-4 font-sans text-slate-900">
    <main class="w-full max-w-md rounded-lg bg-white p-6 shadow-2xl sm:p-8">
        <div>
            <p class="text-xs font-black tracking-[0.18em] text-[#a17b29]">DREAME HOMES</p>
            <h1 class="mt-3 text-3xl font-black text-[#0b1f3a]">Admin login</h1>
            <p class="mt-2 text-sm text-slate-500">Sign in to manage website content.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="email" class="text-sm font-bold text-[#0b1f3a]">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                @error('email') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="text-sm font-bold text-[#0b1f3a]">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
            </div>
            <label class="flex items-center gap-3 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300">
                Keep me signed in
            </label>
            <button type="submit" class="h-12 w-full rounded-md bg-[#d6b35f] text-sm font-extrabold text-[#0b1f3a] hover:bg-[#ecc978]">Sign in</button>
        </form>
    </main>
</body>
</html>
