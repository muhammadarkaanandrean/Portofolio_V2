<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>Login Admin — Portofolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <main class="flex min-h-screen items-center justify-center px-4 py-12">
        <section class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900">
            <a class="text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400" href="/">← Kembali ke portofolio</a>
            <div class="mt-8 space-y-2">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Area Admin</p>
                <h1 class="text-3xl font-bold tracking-tight">Masuk ke dashboard</h1>
                <p class="text-sm leading-6 text-slate-600 dark:text-slate-400">Gunakan akun admin untuk mengelola proyek dan keahlian portofolio.</p>
            </div>

            <div id="login-message" class="mt-6 hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-200" role="alert"></div>

            <form id="admin-login-form" class="mt-6 space-y-5">
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="email">Email</label>
                    <input class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" id="email" name="email" type="email" autocomplete="username" required>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="password">Kata sandi</label>
                    <input class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="w-full rounded-xl bg-indigo-600 px-4 py-3 font-semibold text-white transition hover:bg-indigo-500 disabled:cursor-wait disabled:opacity-60" id="login-submit" type="submit">Masuk ke dashboard</button>
            </form>

            <p class="mt-6 text-center text-xs leading-5 text-slate-500 dark:text-slate-400">Token autentikasi hanya disimpan sementara di sesi tab ini dan akan dicabut saat logout.</p>
        </section>
    </main>
</body>
</html>
