<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>Dashboard Admin — Portofolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100" data-admin-page="dashboard">
    <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-5 sm:px-6 lg:px-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Portofolio</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight">Dashboard Admin</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-600 sm:inline dark:text-slate-300" id="admin-user-name"></span>
                <button class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" id="admin-logout" type="button">Keluar</button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="hidden rounded-xl border px-4 py-3 text-sm" id="admin-notice" role="status"></div>

        <nav class="flex flex-wrap gap-2" aria-label="Bagian dashboard">
            <button class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white" type="button" data-admin-tab="projects" aria-selected="true">Proyek</button>
            <button class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-white dark:text-slate-300 dark:hover:bg-slate-900" type="button" data-admin-tab="skills" aria-selected="false">Keahlian</button>
        </nav>

        <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)]" data-admin-section="projects">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-xl font-bold" id="project-form-title">Tambah proyek</h2>
                <div class="mt-4 hidden rounded-lg border px-3 py-2 text-sm" id="project-message" role="status"></div>
                <form class="mt-5 space-y-4" id="project-form">
                    <input id="project-id" type="hidden">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="space-y-2 text-sm font-medium">Judul
                            <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="title" maxlength="255" required>
                        </label>
                        <label class="space-y-2 text-sm font-medium">Slug
                            <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="slug" maxlength="255" required>
                        </label>
                    </div>
                    <label class="block space-y-2 text-sm font-medium">Ringkasan
                        <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="summary" maxlength="255" required>
                    </label>
                    <label class="block space-y-2 text-sm font-medium">Deskripsi
                        <textarea class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="description" rows="4" required></textarea>
                    </label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="space-y-2 text-sm font-medium">URL thumbnail
                            <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="thumbnail_url" type="url">
                        </label>
                        <label class="space-y-2 text-sm font-medium">URL demo
                            <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="demo_url" type="url">
                        </label>
                    </div>
                    <label class="block space-y-2 text-sm font-medium">URL GitHub
                        <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="github_url" type="url">
                    </label>
                    <label class="block space-y-2 text-sm font-medium">Keahlian terkait
                        <select class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" id="project-skill-ids" name="skill_ids" multiple size="4"></select>
                        <span class="block text-xs font-normal text-slate-500 dark:text-slate-400">Tahan Ctrl (Windows) atau Command (Mac) untuk memilih beberapa.</span>
                    </label>
                    <label class="flex items-center gap-3 text-sm font-medium">
                        <input class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" name="is_featured" type="checkbox">
                        Tandai sebagai proyek unggulan
                    </label>
                    <div class="flex flex-wrap gap-3">
                        <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500" id="project-submit" type="submit">Simpan proyek</button>
                        <button class="hidden rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" id="cancel-project-edit" type="button">Batal ubah</button>
                    </div>
                </form>
            </div>

            <div class="space-y-4">
                <h2 class="text-xl font-bold">Daftar proyek</h2>
                <div class="grid gap-4 md:grid-cols-2" id="projects-list" aria-live="polite">
                    <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">Memuat proyek...</p>
                </div>
            </div>
        </section>

        <section class="hidden grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)]" data-admin-section="skills">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-xl font-bold" id="skill-form-title">Tambah keahlian</h2>
                <div class="mt-4 hidden rounded-lg border px-3 py-2 text-sm" id="skill-message" role="status"></div>
                <form class="mt-5 space-y-4" id="skill-form">
                    <input id="skill-id" type="hidden">
                    <label class="block space-y-2 text-sm font-medium">Nama keahlian
                        <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="name" maxlength="255" required>
                    </label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="space-y-2 text-sm font-medium">Kategori
                            <select class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="category" required>
                                <option value="Frontend">Frontend</option>
                                <option value="Backend">Backend</option>
                                <option value="Database">Database</option>
                                <option value="Tools">Tools</option>
                            </select>
                        </label>
                        <label class="space-y-2 text-sm font-medium">Tingkat
                            <select class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="level" required>
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate" selected>Intermediate</option>
                                <option value="Advanced">Advanced</option>
                            </select>
                        </label>
                    </div>
                    <label class="block space-y-2 text-sm font-medium">Slug ikon (opsional)
                        <input class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 dark:border-slate-700 dark:bg-slate-950" name="icon" maxlength="255">
                    </label>
                    <div class="flex flex-wrap gap-3">
                        <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500" id="skill-submit" type="submit">Simpan keahlian</button>
                        <button class="hidden rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" id="cancel-skill-edit" type="button">Batal ubah</button>
                    </div>
                </form>
            </div>

            <div class="space-y-4">
                <h2 class="text-xl font-bold">Daftar keahlian</h2>
                <div class="grid gap-3" id="skills-list" aria-live="polite">
                    <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">Memuat keahlian...</p>
                </div>
            </div>
        </section>
    </main>

    <dialog class="w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/60 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" id="delete-confirm-dialog">
        <div class="space-y-5 p-6">
            <div>
                <h2 class="text-lg font-bold">Konfirmasi penghapusan</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300" id="delete-prompt"></p>
            </div>
            <div class="flex justify-end gap-3">
                <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" id="cancel-delete" type="button">Batal</button>
                <button class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500 disabled:opacity-60" id="confirm-delete" type="button">Hapus</button>
            </div>
        </div>
    </dialog>
</body>
</html>
