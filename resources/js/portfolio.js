const API_BASE_URL = '/api/portfolio';
const FALLBACK_IMAGE =
    'https://placehold.co/800x450/e2e8f0/475569?text=Project';

let allProjects = [];

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);
}

function safeUrl(value) {
    if (typeof value !== 'string' || value.trim() === '') {
        return null;
    }

    try {
        const url = new URL(value, window.location.origin);

        return ['http:', 'https:'].includes(url.protocol) ? url.href : null;
    } catch {
        return null;
    }
}

async function fetchJson(url, options = {}) {
    const { headers = {}, ...requestOptions } = options;
    const response = await fetch(url, {
        ...requestOptions,
        headers: { Accept: 'application/json', ...headers },
    });
    const result = await response.json();

    if (!response.ok) {
        const error = new Error(result.message || `HTTP ${response.status}`);
        error.status = response.status;
        error.result = result;
        throw error;
    }

    return result;
}

function renderSkeleton(containerId, count, type = 'card') {
    const container = document.getElementById(containerId);

    if (!container) {
        return;
    }

    const skeletons = Array.from({ length: count }, () => {
        if (type === 'skill') {
            return `
                <div class="animate-pulse rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="mb-4 h-10 w-10 rounded-xl bg-slate-200"></div>
                    <div class="mb-2 h-4 w-2/3 rounded bg-slate-200"></div>
                    <div class="h-3 w-1/3 rounded bg-slate-100"></div>
                </div>
            `;
        }

        return `
            <div class="animate-pulse overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="h-48 bg-slate-200"></div>
                <div class="space-y-3 p-6">
                    <div class="h-5 w-2/3 rounded bg-slate-200"></div>
                    <div class="h-3 rounded bg-slate-100"></div>
                    <div class="h-3 w-4/5 rounded bg-slate-100"></div>
                </div>
            </div>
        `;
    });

    container.innerHTML = skeletons.join('');
}

function renderMessage(container, message, isError = false) {
    container.innerHTML = `
        <p class="col-span-full rounded-2xl border ${isError ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-dashed border-slate-300 bg-white text-slate-500'} px-6 py-10 text-center text-sm">
            ${escapeHtml(message)}
        </p>
    `;
}

async function loadSkills() {
    const container = document.getElementById('skills-container');

    if (!container) {
        return;
    }

    renderSkeleton('skills-container', 6, 'skill');

    try {
        const { data = [] } = await fetchJson(`${API_BASE_URL}/skills`);

        if (!Array.isArray(data) || data.length === 0) {
            renderMessage(container, 'Keahlian akan ditampilkan di sini setelah ditambahkan.');
            return;
        }

        container.innerHTML = data.map((skill) => `
            <article class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-lg font-bold text-indigo-700">
                    ${escapeHtml(skill.name?.charAt(0)?.toUpperCase() || '?')}
                </div>
                <h3 class="font-semibold text-slate-900">${escapeHtml(skill.name)}</h3>
                <div class="mt-2 flex items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500">${escapeHtml(skill.category)}</span>
                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 font-medium text-indigo-700">${escapeHtml(skill.level || 'Intermediate')}</span>
                </div>
            </article>
        `).join('');
    } catch (error) {
        console.error('Gagal memuat keahlian:', error);
        renderMessage(container, 'Data keahlian belum dapat dimuat. Silakan coba lagi nanti.', true);
    }
}

function renderProjectCards(projects) {
    const container = document.getElementById('projects-container');

    if (!container) {
        return;
    }

    if (projects.length === 0) {
        renderMessage(
            container,
            document.getElementById('search-project')?.value.trim()
                ? 'Tidak ada proyek yang cocok dengan pencarianmu.'
                : 'Proyek akan ditampilkan di sini setelah ditambahkan.',
        );
        return;
    }

    container.innerHTML = projects.map((project) => {
        const imageUrl = safeUrl(project.thumbnail_url) || FALLBACK_IMAGE;
        const skills = Array.isArray(project.skills) ? project.skills : [];
        const demoUrl = safeUrl(project.demo_url);
        const repoUrl = safeUrl(project.repo_url);
        const description = project.summary || project.description;

        return `
            <article class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-xl">
                <div class="relative h-52 overflow-hidden bg-slate-100">
                    <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(project.title)}" data-project-image class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    ${project.is_featured ? '<span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-indigo-700 shadow">Featured</span>' : ''}
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <h3 class="text-xl font-semibold tracking-tight text-slate-950">${escapeHtml(project.title)}</h3>
                    <p class="mt-3 flex-1 text-sm leading-6 text-slate-600">${escapeHtml(description || 'Deskripsi proyek belum tersedia.')}</p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        ${skills.map((skill) => `<span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">${escapeHtml(skill.name)}</span>`).join('')}
                    </div>
                    ${(demoUrl || repoUrl) ? `
                        <div class="mt-6 flex gap-3 border-t border-slate-100 pt-4">
                            ${demoUrl ? `<a href="${escapeHtml(demoUrl)}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-indigo-700">Lihat proyek</a>` : ''}
                            ${repoUrl ? `<a href="${escapeHtml(repoUrl)}" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400">Kode sumber</a>` : ''}
                        </div>
                    ` : ''}
                </div>
            </article>
        `;
    }).join('');

    container.querySelectorAll('[data-project-image]').forEach((image) => {
        image.addEventListener('error', () => {
            image.src = FALLBACK_IMAGE;
            image.addEventListener('error', () => image.remove(), { once: true });
        }, { once: true });
    });
}

async function loadProjects() {
    const container = document.getElementById('projects-container');

    if (!container) {
        return;
    }

    renderSkeleton('projects-container', 3);

    try {
        const { data = [] } = await fetchJson(`${API_BASE_URL}/projects`);
        allProjects = Array.isArray(data) ? data : [];
        renderProjectCards(allProjects);
    } catch (error) {
        console.error('Gagal memuat proyek:', error);
        renderMessage(container, 'Data proyek belum dapat dimuat. Silakan coba lagi nanti.', true);
    }
}

function debounce(callback, wait = 400) {
    let timeout;

    return (...args) => {
        window.clearTimeout(timeout);
        timeout = window.setTimeout(() => callback(...args), wait);
    };
}

function setupProjectSearch() {
    const searchInput = document.getElementById('search-project');

    searchInput?.addEventListener('input', debounce(() => {
        const keyword = searchInput.value.trim().toLocaleLowerCase();
        const filteredProjects = allProjects.filter((project) => {
            const searchableText = [
                project.title,
                project.summary,
                project.description,
                ...(Array.isArray(project.skills) ? project.skills.map((skill) => skill.name) : []),
            ].join(' ').toLocaleLowerCase();

            return searchableText.includes(keyword);
        });

        renderProjectCards(filteredProjects);
    }));
}

async function loadCertificates() {
    const container = document.getElementById('certificates-container');

    if (!container) {
        return;
    }

    renderSkeleton('certificates-container', 3);

    try {
        const { data = [] } = await fetchJson(`${API_BASE_URL}/certificates`);

        if (!Array.isArray(data) || data.length === 0) {
            renderMessage(container, 'Sertifikat akan ditampilkan di sini setelah ditambahkan.');
            return;
        }

        container.innerHTML = data.map((certificate) => {
            const credentialUrl = safeUrl(certificate.credential_url);

            return `
                <article class="rounded-2xl border border-slate-200 bg-white p-6 transition hover:shadow-lg">
                    <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-xl text-amber-600" aria-hidden="true">✦</div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">${escapeHtml(certificate.issued_date_readable || certificate.issued_date || 'Sertifikat')}</p>
                    <h3 class="mt-2 text-lg font-semibold text-slate-900">${escapeHtml(certificate.title)}</h3>
                    <p class="mt-2 text-sm text-slate-500">${escapeHtml(certificate.issuer)}</p>
                    ${credentialUrl ? `<a href="${escapeHtml(credentialUrl)}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex text-sm font-semibold text-indigo-700 hover:text-indigo-900">Lihat kredensial <span aria-hidden="true">&nbsp;↗</span></a>` : ''}
                </article>
            `;
        }).join('');
    } catch (error) {
        console.error('Gagal memuat sertifikat:', error);
        renderMessage(container, 'Data sertifikat belum dapat dimuat. Silakan coba lagi nanti.', true);
    }
}

function usernameFromGithubUrl(value) {
    const url = safeUrl(value);

    if (!url) {
        return null;
    }

    try {
        const parsedUrl = new URL(url);

        if (parsedUrl.hostname !== 'github.com') {
            return null;
        }

        return parsedUrl.pathname.split('/').filter(Boolean)[0] || null;
    } catch {
        return null;
    }
}

async function loadGitHubStats(githubUrl) {
    const container = document.getElementById('github-stats-container');

    if (!container) {
        return;
    }

    const username = usernameFromGithubUrl(githubUrl);

    if (!username) {
        container.textContent = 'Profil GitHub belum tersedia.';
        return;
    }

    try {
        const profile = await fetchJson(`https://api.github.com/users/${encodeURIComponent(username)}`);
        const profileUrl = safeUrl(profile.html_url);
        const avatarUrl = safeUrl(profile.avatar_url);

        container.innerHTML = `
            <a href="${escapeHtml(profileUrl || '#')}" target="_blank" rel="noopener noreferrer" class="flex w-full items-center gap-4 rounded-2xl border border-slate-700 bg-slate-950 p-4 text-left text-white transition hover:bg-slate-900 sm:w-auto sm:min-w-[360px]">
                ${avatarUrl ? `<img src="${escapeHtml(avatarUrl)}" alt="" class="h-12 w-12 rounded-full border border-slate-700">` : ''}
                <span class="min-w-0">
                    <span class="block font-semibold">@${escapeHtml(profile.login)}</span>
                    <span class="mt-1 block text-xs text-slate-300">${escapeHtml(profile.bio || 'GitHub profile')}</span>
                    <span class="mt-2 block text-xs text-slate-400">${escapeHtml(profile.public_repos)} public repos · ${escapeHtml(profile.followers)} followers</span>
                </span>
                <span class="ml-auto text-lg text-slate-400" aria-hidden="true">↗</span>
            </a>
        `;
    } catch (error) {
        console.warn('Gagal memuat statistik GitHub:', error);
        container.textContent = 'Statistik GitHub sementara tidak tersedia.';
    }
}

function showToast(type, message) {
    const toast = document.getElementById('toast-notification');

    if (!toast) {
        return;
    }

    toast.className = 'mb-6 rounded-xl border px-4 py-3 text-sm font-medium';
    toast.classList.add(...(type === 'success'
        ? ['border-emerald-200', 'bg-emerald-50', 'text-emerald-800']
        : ['border-rose-200', 'bg-rose-50', 'text-rose-800']));
    toast.textContent = message;
    toast.hidden = false;
    toast.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function resetFormErrors() {
    document.querySelectorAll('#contact-form [data-error-for]').forEach((element) => {
        element.textContent = '';
        element.classList.add('hidden');
    });

    document.querySelectorAll('#contact-form input, #contact-form textarea').forEach((input) => {
        input.classList.remove('border-rose-500', 'focus:ring-rose-400');
        input.removeAttribute('aria-invalid');
    });
}

function displayValidationErrors(errors) {
    Object.entries(errors).forEach(([field, messages]) => {
        const input = document.getElementById(field);
        const error = document.querySelector(`[data-error-for="${field}"]`);

        if (input) {
            input.classList.add('border-rose-500', 'focus:ring-rose-400');
            input.setAttribute('aria-invalid', 'true');
        }

        if (error && Array.isArray(messages)) {
            error.textContent = messages[0] || 'Periksa kembali isian ini.';
            error.classList.remove('hidden');
        }
    });
}

function setSubmitLoading(isLoading) {
    const button = document.getElementById('btn-submit-message');
    const text = document.getElementById('btn-text');
    const spinner = document.getElementById('btn-spinner');

    if (!button) {
        return;
    }

    button.disabled = isLoading;
    text.textContent = isLoading ? 'Mengirim pesan...' : 'Kirim pesan';
    spinner.classList.toggle('hidden', !isLoading);
}

function setupContactForm() {
    const form = document.getElementById('contact-form');

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        resetFormErrors();
        setSubmitLoading(true);

        const payload = Object.fromEntries(
            ['sender_name', 'sender_email', 'subject', 'body'].map((field) => [
                field,
                document.getElementById(field).value.trim(),
            ]),
        );

        try {
            const result = await fetchJson(`${API_BASE_URL}/messages`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });

            showToast('success', result.message || 'Pesan berhasil dikirim. Terima kasih!');
            form.reset();
        } catch (error) {
            if (error.status === 422) {
                displayValidationErrors(error.result.errors || {});
                showToast('error', 'Periksa kembali isian yang ditandai.');
            } else if (error.status === 429) {
                showToast('error', 'Terlalu banyak pesan. Silakan coba lagi dalam satu menit.');
            } else {
                console.error('Gagal mengirim pesan:', error);
                showToast('error', error.message || 'Pesan belum dapat dikirim. Silakan coba lagi.');
            }
        } finally {
            setSubmitLoading(false);
        }
    });

    form?.querySelectorAll('input, textarea').forEach((input) => {
        input.addEventListener('input', () => {
            input.classList.remove('border-rose-500', 'focus:ring-rose-400');
            input.removeAttribute('aria-invalid');

            const error = form.querySelector(`[data-error-for="${input.id}"]`);
            if (error) {
                error.textContent = '';
                error.classList.add('hidden');
            }
        });
    });
}

async function loadProfile() {
    const defaultGithub = 'https://github.com/muhammadarkaanandrean';

    try {
        const { data } = await fetchJson(`${API_BASE_URL}/profile`);

        if (!data) {
            throw new Error('Data profil tidak ditemukan.');
        }

        document.getElementById('profile-name').textContent = data.name || 'Portofolio';
        document.getElementById('profile-title').textContent = data.title || 'Mahasiswa & Web Developer';
        document.getElementById('profile-bio').textContent = data.bio || '';
        document.getElementById('profile-location').textContent = data.location || 'Indonesia';

        const avatar = document.getElementById('profile-avatar');
        const avatarFallback = document.getElementById('profile-avatar-fallback');
        const avatarUrl = safeUrl(data.avatar_url);
        if (avatarUrl) {
            avatar.alt = `Foto profil ${data.name || ''}`;
            avatar.addEventListener('load', () => {
                avatar.classList.remove('hidden');
                avatarFallback.classList.add('hidden');
            }, { once: true });
            avatar.src = avatarUrl;
        }

        const githubLink = document.getElementById('profile-github-link');
        const githubUrl = safeUrl(data.github_url);
        if (githubUrl) {
            githubLink.href = githubUrl;
            githubLink.classList.remove('hidden');
        }

        loadGitHubStats(data.github_url || defaultGithub);
    } catch (error) {
        console.error('Gagal memuat profil:', error);
        document.getElementById('profile-status').textContent = 'Profil belum dapat dimuat dari server.';
        loadGitHubStats(defaultGithub);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    if (!document.getElementById('skills-container')) {
        return;
    }

    setupProjectSearch();
    setupContactForm();
    loadProfile();
    loadSkills();
    loadProjects();
    loadCertificates();
});
