const TOKEN_KEY = 'admin_api_token';

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);
}

function safeWebUrl(value) {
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

async function apiRequest(url, options = {}) {
    const token = sessionStorage.getItem(TOKEN_KEY);
    const headers = {
        Accept: 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...options.headers,
    };
    const response = await fetch(url, { ...options, headers });
    const result = response.status === 204 ? {} : await response.json();

    if (response.status === 401) {
        sessionStorage.removeItem(TOKEN_KEY);
        window.location.replace('/admin/login');
    }

    if (!response.ok) {
        const error = new Error(result.message || `Permintaan gagal (${response.status}).`);
        error.errors = result.errors || {};
        throw error;
    }

    return result;
}

function showMessage(element, message, isError = false) {
    element.textContent = message;
    element.classList.remove('hidden', 'border-emerald-200', 'bg-emerald-50', 'text-emerald-800', 'border-rose-200', 'bg-rose-50', 'text-rose-800');
    element.classList.add(
        ...(isError
            ? ['border-rose-200', 'bg-rose-50', 'text-rose-800']
            : ['border-emerald-200', 'bg-emerald-50', 'text-emerald-800']),
    );
}

function firstErrorMessage(error) {
    const fieldErrors = Object.values(error.errors || {}).flat();

    return fieldErrors[0] || error.message;
}

function setupLogin() {
    const form = document.getElementById('admin-login-form');

    if (!form) {
        return;
    }

    if (sessionStorage.getItem(TOKEN_KEY)) {
        window.location.replace('/admin');
        return;
    }

    const message = document.getElementById('login-message');
    const submitButton = document.getElementById('login-submit');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        message.classList.add('hidden');
        submitButton.disabled = true;
        submitButton.textContent = 'Memeriksa...';

        try {
            const response = await fetch('/api/auth/login', {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: form.elements.email.value.trim(),
                    password: form.elements.password.value,
                }),
            });
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Login gagal. Periksa kembali kredensial Anda.');
            }

            sessionStorage.setItem(TOKEN_KEY, result.data.token);
            window.location.replace('/admin');
        } catch (error) {
            showMessage(message, error.message || 'Login gagal. Silakan coba lagi.', true);
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Masuk ke dashboard';
        }
    });
}

function setupDashboard() {
    if (!document.querySelector('[data-admin-page="dashboard"]')) {
        return;
    }

    if (!sessionStorage.getItem(TOKEN_KEY)) {
        window.location.replace('/admin/login');
        return;
    }

    const projectsList = document.getElementById('projects-list');
    const skillsList = document.getElementById('skills-list');
    const projectForm = document.getElementById('project-form');
    const skillForm = document.getElementById('skill-form');
    const projectSkillIds = document.getElementById('project-skill-ids');
    const projectMessage = document.getElementById('project-message');
    const skillMessage = document.getElementById('skill-message');
    const notice = document.getElementById('admin-notice');
    const deleteDialog = document.getElementById('delete-confirm-dialog');
    const deleteConfirm = document.getElementById('confirm-delete');
    const deletePrompt = document.getElementById('delete-prompt');
    let projects = [];
    let skills = [];
    let pendingDelete = null;

    function renderSkills() {
        if (skills.length === 0) {
            skillsList.innerHTML = '<p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">Belum ada keahlian.</p>';
        } else {
            skillsList.innerHTML = skills.map((skill) => `
                <article class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                    <div class="min-w-0">
                        <h3 class="font-semibold text-slate-900 dark:text-white">${escapeHtml(skill.name)}</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">${escapeHtml(skill.category)} · ${escapeHtml(skill.level)}</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" type="button" data-action="edit-skill" data-id="${escapeHtml(skill.id)}">Ubah</button>
                        <button class="rounded-lg border border-rose-200 px-3 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-300 dark:hover:bg-rose-950" type="button" data-action="delete-skill" data-id="${escapeHtml(skill.id)}" data-label="${escapeHtml(skill.name)}">Hapus</button>
                    </div>
                </article>
            `).join('');
        }

        projectSkillIds.innerHTML = skills.map((skill) => `
            <option value="${escapeHtml(skill.id)}">${escapeHtml(skill.name)} — ${escapeHtml(skill.category)}</option>
        `).join('');
    }

    function renderProjects() {
        if (projects.length === 0) {
            projectsList.innerHTML = '<p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">Belum ada proyek.</p>';
            return;
        }

        projectsList.innerHTML = projects.map((project) => {
            const imageUrl = safeWebUrl(project.thumbnail_url);
            const skillNames = (project.skills || []).map((skill) => escapeHtml(skill.name)).join(', ');

            return `
                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                    ${imageUrl ? `<img class="h-40 w-full object-cover" src="${escapeHtml(imageUrl)}" alt="">` : ''}
                    <div class="space-y-3 p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-slate-900 dark:text-white">${escapeHtml(project.title)}</h3>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">/${escapeHtml(project.slug)}</p>
                            </div>
                            ${project.is_featured ? '<span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">Unggulan</span>' : ''}
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-300">${escapeHtml(project.summary)}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">${skillNames || 'Belum ada keahlian terkait'}</p>
                        <div class="flex gap-2">
                            <button class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" type="button" data-action="edit-project" data-id="${escapeHtml(project.id)}">Ubah</button>
                            <button class="rounded-lg border border-rose-200 px-3 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-300 dark:hover:bg-rose-950" type="button" data-action="delete-project" data-id="${escapeHtml(project.id)}" data-label="${escapeHtml(project.title)}">Hapus</button>
                        </div>
                    </div>
                </article>
            `;
        }).join('');
    }

    async function loadSkills() {
        const result = await apiRequest('/api/admin/skills');
        skills = result.data;
        renderSkills();
    }

    async function loadProjects() {
        const result = await apiRequest('/api/admin/projects');
        projects = result.data;
        renderProjects();
    }

    function resetProjectForm() {
        projectForm.reset();
        document.getElementById('project-id').value = '';
        document.getElementById('project-form-title').textContent = 'Tambah proyek';
        document.getElementById('project-submit').textContent = 'Simpan proyek';
        document.getElementById('cancel-project-edit').classList.add('hidden');
        projectMessage.classList.add('hidden');
    }

    function resetSkillForm() {
        skillForm.reset();
        document.getElementById('skill-id').value = '';
        document.getElementById('skill-form-title').textContent = 'Tambah keahlian';
        document.getElementById('skill-submit').textContent = 'Simpan keahlian';
        document.getElementById('cancel-skill-edit').classList.add('hidden');
        skillMessage.classList.add('hidden');
    }

    function editProject(id) {
        const project = projects.find((item) => String(item.id) === id);

        if (!project) {
            return;
        }

        document.getElementById('project-id').value = project.id;
        projectForm.elements.title.value = project.title;
        projectForm.elements.slug.value = project.slug;
        projectForm.elements.summary.value = project.summary;
        projectForm.elements.description.value = project.description;
        projectForm.elements.thumbnail_url.value = project.thumbnail_url || '';
        projectForm.elements.demo_url.value = project.demo_url || '';
        projectForm.elements.github_url.value = project.github_url || '';
        projectForm.elements.is_featured.checked = Boolean(project.is_featured);

        const selectedIds = new Set((project.skills || []).map((skill) => String(skill.id)));
        Array.from(projectSkillIds.options).forEach((option) => {
            option.selected = selectedIds.has(option.value);
        });

        document.getElementById('project-form-title').textContent = 'Ubah proyek';
        document.getElementById('project-submit').textContent = 'Simpan perubahan';
        document.getElementById('cancel-project-edit').classList.remove('hidden');
        projectForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function editSkill(id) {
        const skill = skills.find((item) => String(item.id) === id);

        if (!skill) {
            return;
        }

        document.getElementById('skill-id').value = skill.id;
        skillForm.elements.name.value = skill.name;
        skillForm.elements.category.value = skill.category;
        skillForm.elements.level.value = skill.level;
        skillForm.elements.icon.value = skill.icon || '';
        document.getElementById('skill-form-title').textContent = 'Ubah keahlian';
        document.getElementById('skill-submit').textContent = 'Simpan perubahan';
        document.getElementById('cancel-skill-edit').classList.remove('hidden');
        skillForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    projectForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        projectMessage.classList.add('hidden');
        const id = document.getElementById('project-id').value;
        const payload = {
            title: projectForm.elements.title.value.trim(),
            slug: projectForm.elements.slug.value.trim(),
            summary: projectForm.elements.summary.value.trim(),
            description: projectForm.elements.description.value.trim(),
            thumbnail_url: projectForm.elements.thumbnail_url.value.trim() || null,
            demo_url: projectForm.elements.demo_url.value.trim() || null,
            github_url: projectForm.elements.github_url.value.trim() || null,
            is_featured: projectForm.elements.is_featured.checked,
            skill_ids: Array.from(projectSkillIds.selectedOptions, (option) => Number(option.value)),
        };

        try {
            await apiRequest(`/api/admin/projects${id ? `/${id}` : ''}`, {
                method: id ? 'PATCH' : 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            resetProjectForm();
            await loadProjects();
            showMessage(projectMessage, id ? 'Proyek berhasil diperbarui.' : 'Proyek berhasil ditambahkan.');
        } catch (error) {
            showMessage(projectMessage, firstErrorMessage(error), true);
        }
    });

    skillForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        skillMessage.classList.add('hidden');
        const id = document.getElementById('skill-id').value;
        const payload = {
            name: skillForm.elements.name.value.trim(),
            category: skillForm.elements.category.value,
            level: skillForm.elements.level.value,
            icon: skillForm.elements.icon.value.trim() || null,
        };

        try {
            await apiRequest(`/api/admin/skills${id ? `/${id}` : ''}`, {
                method: id ? 'PATCH' : 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            resetSkillForm();
            await loadSkills();
            await loadProjects();
            showMessage(skillMessage, id ? 'Keahlian berhasil diperbarui.' : 'Keahlian berhasil ditambahkan.');
        } catch (error) {
            showMessage(skillMessage, firstErrorMessage(error), true);
        }
    });

    document.getElementById('cancel-project-edit').addEventListener('click', resetProjectForm);
    document.getElementById('cancel-skill-edit').addEventListener('click', resetSkillForm);

    projectsList.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-action]');

        if (!button) {
            return;
        }

        if (button.dataset.action === 'edit-project') {
            editProject(button.dataset.id);
        } else {
            pendingDelete = { type: 'project', id: button.dataset.id };
            deletePrompt.textContent = `Hapus proyek "${button.dataset.label}"? Tindakan ini tidak dapat dibatalkan.`;
            deleteDialog.showModal();
        }
    });

    skillsList.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-action]');

        if (!button) {
            return;
        }

        if (button.dataset.action === 'edit-skill') {
            editSkill(button.dataset.id);
        } else {
            pendingDelete = { type: 'skill', id: button.dataset.id };
            deletePrompt.textContent = `Hapus keahlian "${button.dataset.label}"?`;
            deleteDialog.showModal();
        }
    });

    deleteConfirm.addEventListener('click', async () => {
        if (!pendingDelete) {
            return;
        }

        deleteConfirm.disabled = true;

        try {
            await apiRequest(`/api/admin/${pendingDelete.type}s/${pendingDelete.id}`, { method: 'DELETE' });
            deleteDialog.close();
            pendingDelete.type === 'project' ? await loadProjects() : await loadSkills();
            showMessage(notice, 'Data berhasil dihapus.');
        } catch (error) {
            deleteDialog.close();
            showMessage(notice, firstErrorMessage(error), true);
        } finally {
            pendingDelete = null;
            deleteConfirm.disabled = false;
        }
    });

    document.getElementById('cancel-delete').addEventListener('click', () => {
        pendingDelete = null;
        deleteDialog.close();
    });

    document.querySelectorAll('[data-admin-tab]').forEach((button) => {
        button.addEventListener('click', () => {
            const activeTab = button.dataset.adminTab;

            document.querySelectorAll('[data-admin-tab]').forEach((tab) => {
                tab.setAttribute('aria-selected', String(tab === button));
                tab.classList.toggle('bg-indigo-600', tab === button);
                tab.classList.toggle('text-white', tab === button);
                tab.classList.toggle('text-slate-600', tab !== button);
                tab.classList.toggle('dark:text-slate-300', tab !== button);
            });

            document.querySelectorAll('[data-admin-section]').forEach((section) => {
                section.classList.toggle('hidden', section.dataset.adminSection !== activeTab);
            });
        });
    });

    document.getElementById('admin-logout').addEventListener('click', async () => {
        try {
            await apiRequest('/api/auth/logout', { method: 'POST' });
        } catch (error) {
            console.error('Logout request failed:', error);
        } finally {
            sessionStorage.removeItem(TOKEN_KEY);
            window.location.replace('/admin/login');
        }
    });

    apiRequest('/api/auth/me')
        .then(async ({ data }) => {
            document.getElementById('admin-user-name').textContent = data.name;
            await Promise.all([loadSkills(), loadProjects()]);
        })
        .catch((error) => {
            showMessage(notice, error.message || 'Dashboard gagal dimuat.', true);
        });
}

document.addEventListener('DOMContentLoaded', () => {
    setupLogin();
    setupDashboard();
});
