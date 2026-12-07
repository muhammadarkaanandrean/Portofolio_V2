<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8fafc">
    <title>Portofolio — Muhammad Arkaan Andrean</title>
    <meta name="description" content="Portofolio digital Muhammad Arkaan Andrean, mahasiswa Informatika dan web developer.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Navigasi utama">
            <a href="#home" class="text-lg font-bold tracking-tight text-slate-950">Arkaan<span class="text-indigo-600">.</span></a>
            <div class="flex items-center gap-4 text-sm font-medium text-slate-600 sm:gap-7">
                <a href="#skills" class="transition hover:text-indigo-700">Keahlian</a>
                <a href="#projects" class="transition hover:text-indigo-700">Proyek</a>
                <a href="#certificates" class="hidden transition hover:text-indigo-700 sm:inline">Sertifikat</a>
                <a href="#contact" class="rounded-full bg-slate-900 px-4 py-2 text-white transition hover:bg-indigo-700">Kontak</a>
            </div>
        </nav>
    </header>

    <main>
        <section id="home" class="relative overflow-hidden">
            <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-indigo-100/70 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-white px-4 py-2 text-sm font-medium text-indigo-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Portofolio Mahasiswa Informatika
                    </p>
                    <h1 class="max-w-3xl text-4xl font-bold tracking-tight text-slate-950 sm:text-6xl">
                        Halo, saya <span id="profile-name" class="text-indigo-700">Muhammad Arkaan Andrean</span>
                    </h1>
                    <p id="profile-title" class="mt-5 text-lg font-semibold text-slate-600">Informatics Student · Web Developer</p>
                    <p id="profile-bio" class="mt-5 max-w-2xl text-base leading-7 text-slate-600">
                        Saya tertarik pada UI/UX, desain digital, dan pengembangan aplikasi yang rapi serta mudah digunakan.
                    </p>
                    <p id="profile-location" class="mt-4 text-sm text-slate-500">Bandar Lampung, Indonesia</p>
                    <p id="profile-status" class="mt-2 text-sm text-rose-600" role="status"></p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#projects" class="rounded-full bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Jelajahi proyek</a>
                        <a id="profile-github-link" href="https://github.com/muhammadarkaanand" target="_blank" rel="noopener noreferrer" class="hidden rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-500">
                            GitHub <span aria-hidden="true">↗</span>
                        </a>
                        <a href="#contact" class="rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-500">Hubungi saya</a>
                    </div>
                </div>
                <div class="mx-auto w-full max-w-sm">
                    <div class="relative rounded-[2rem] border border-slate-200 bg-white p-3 shadow-xl shadow-indigo-950/5">
                        <div class="flex aspect-[4/5] items-center justify-center overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-indigo-100 via-slate-100 to-amber-50">
                            <img id="profile-avatar" src="" alt="" class="hidden h-full w-full object-cover">
                            <div id="profile-avatar-fallback" class="text-center">
                                <span class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-white text-4xl font-bold text-indigo-700 shadow-sm">AA</span>
                                <p class="mt-5 text-sm font-medium text-slate-500">Digital Creator · Developer</p>
                            </div>
                        </div>
                        <span class="absolute -bottom-4 -left-5 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold shadow-lg">Merancang dengan tujuan ✦</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-y border-slate-200 bg-white py-12" aria-labelledby="github-heading">
            <div class="mx-auto max-w-6xl px-5 sm:px-8">
                <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wider text-indigo-700">Aktivitas terbuka</p>
                        <h2 id="github-heading" class="mt-1 text-xl font-bold tracking-tight">Temukan saya di GitHub</h2>
                    </div>
                    <p class="text-sm text-slate-500">Statistik profil dimuat langsung dari GitHub REST API.</p>
                </div>
                <div id="github-stats-container" class="flex min-h-20 items-center text-sm text-slate-500" aria-live="polite">
                    <span class="animate-pulse">Memuat statistik GitHub...</span>
                </div>
            </div>
        </section>

        <section id="skills" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-24">
            <div class="mb-10 max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-indigo-700">Toolkit</p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Keahlian & teknologi</h2>
                <p class="mt-3 leading-7 text-slate-600">Teknologi yang saya gunakan untuk belajar, merancang, dan membangun produk digital.</p>
            </div>
            <div id="skills-container" class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4" aria-live="polite">
                <div class="col-span-full h-32 animate-pulse rounded-2xl bg-slate-200"></div>
            </div>
        </section>

        <section id="projects" class="border-y border-slate-200 bg-white">
            <div class="mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-24">
                <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wider text-indigo-700">Karya pilihan</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Proyek yang saya kerjakan</h2>
                    </div>
                    <label class="block w-full sm:max-w-xs">
                        <span class="sr-only">Cari proyek</span>
                        <input id="search-project" type="search" placeholder="Cari proyek atau teknologi..." class="w-full rounded-full border border-slate-300 bg-slate-50 px-5 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                    </label>
                </div>
                <div id="projects-container" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3" aria-live="polite">
                    <div class="h-80 animate-pulse rounded-3xl bg-slate-200"></div>
                    <div class="hidden h-80 animate-pulse rounded-3xl bg-slate-200 md:block"></div>
                    <div class="hidden h-80 animate-pulse rounded-3xl bg-slate-200 lg:block"></div>
                </div>
            </div>
        </section>

        <section id="certificates" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-24">
            <div class="mb-10 max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-indigo-700">Pembelajaran</p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Sertifikasi & penghargaan</h2>
                <p class="mt-3 leading-7 text-slate-600">Sertifikat dan pencapaian yang mendukung perjalanan belajar saya.</p>
            </div>
            <div id="certificates-container" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-live="polite">
                <div class="h-48 animate-pulse rounded-2xl bg-slate-200"></div>
            </div>
        </section>

        <section id="contact" class="border-t border-slate-200 bg-white">
            <div class="mx-auto grid max-w-6xl gap-12 px-5 py-20 sm:px-8 sm:py-24 lg:grid-cols-[0.8fr_1.2fr]">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-700">Mari terhubung</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Punya ide atau ingin berdiskusi?</h2>
                    <p class="mt-5 max-w-md leading-7 text-slate-600">Kirim pesan melalui formulir ini. Pesan akan diteruskan dengan aman dan saya akan menghubungi kembali.</p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 sm:p-8">
                    <div id="toast-notification" class="mb-6 rounded-xl border px-4 py-3 text-sm font-medium" role="status" aria-live="polite" hidden></div>
                    <form id="contact-form" class="space-y-5" novalidate>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="sender_name" class="mb-2 block text-sm font-semibold text-slate-700">Nama lengkap *</label>
                                <input id="sender_name" name="sender_name" type="text" autocomplete="name" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" aria-describedby="error-sender_name">
                                <p id="error-sender_name" data-error-for="sender_name" class="mt-1.5 hidden text-xs text-rose-700"></p>
                            </div>
                            <div>
                                <label for="sender_email" class="mb-2 block text-sm font-semibold text-slate-700">Alamat email *</label>
                                <input id="sender_email" name="sender_email" type="email" autocomplete="email" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" aria-describedby="error-sender_email">
                                <p id="error-sender_email" data-error-for="sender_email" class="mt-1.5 hidden text-xs text-rose-700"></p>
                            </div>
                        </div>
                        <div>
                            <label for="subject" class="mb-2 block text-sm font-semibold text-slate-700">Subjek *</label>
                            <input id="subject" name="subject" type="text" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" aria-describedby="error-subject">
                            <p id="error-subject" data-error-for="subject" class="mt-1.5 hidden text-xs text-rose-700"></p>
                        </div>
                        <div>
                            <label for="body" class="mb-2 block text-sm font-semibold text-slate-700">Isi pesan *</label>
                            <textarea id="body" name="body" rows="5" class="w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" aria-describedby="error-body"></textarea>
                            <p id="error-body" data-error-for="body" class="mt-1.5 hidden text-xs text-rose-700"></p>
                        </div>
                        <button id="btn-submit-message" type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:bg-indigo-400 sm:w-auto">
                            <span id="btn-text">Kirim pesan</span>
                            <svg id="btn-spinner" class="hidden h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-5 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p>© {{ date('Y') }} Muhammad Arkaan Andrean</p>
            <a href="#home" class="font-medium text-slate-700 hover:text-indigo-700">Kembali ke atas ↑</a>
        </div>
    </footer>
</body>
</html>
