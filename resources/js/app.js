import './bootstrap';

const body = document.body;

function toast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const colors = {
        success: 'border-emerald-500/40 bg-white text-slate-800',
        error: 'border-rose-500/40 bg-white text-slate-800',
        warning: 'border-amber-500/40 bg-white text-slate-800',
        info: 'border-brand-500/40 bg-white text-slate-800',
    };

    const icons = {
        success: `<svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>`,
        error: `<svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>`,
        warning: `<svg class="w-5 h-5 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>`,
        info: `<svg class="w-5 h-5 text-brand-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>`,
    };

    const wrapper = document.createElement('div');
    wrapper.className =
        'toast-item pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border bg-white/95 p-4 shadow-lg backdrop-blur ' +
        (colors[type] || colors.info);

    wrapper.setAttribute('role', 'status');
    wrapper.innerHTML = `
        ${icons[type] || icons.info}
        <div class="flex-1 text-sm font-medium leading-snug">${message}</div>
        <button type="button" class="text-slate-400 transition hover:text-slate-600" aria-label="Dismiss">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    `;

    wrapper.querySelector('button').addEventListener('click', () => wrapper.remove());
    container.appendChild(wrapper);

    setTimeout(() => {
        wrapper.style.transition = 'opacity .3s, transform .3s';
        wrapper.style.opacity = '0';
        wrapper.style.transform = 'translateX(1.25rem)';
        setTimeout(() => wrapper.remove(), 320);
    }, 4200);
}

window.toast = toast;

const flash = document.getElementById('flash-toasts');
if (flash) {
    JSON.parse(flash.dataset.toasts || '[]').forEach((t) => {
        if (typeof t === 'string') {
            toast(t, 'success');
        } else {
            toast(t.message, t.type || 'success');
        }
    });
}

const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebar-overlay');

function openSidebar() {
    sidebar?.classList.remove('-translate-x-full');
    overlay?.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeSidebar() {
    sidebar?.classList.add('-translate-x-full');
    overlay?.classList.add('hidden');
    document.body.style.overflow = '';
}

document.getElementById('sidebar-open')?.addEventListener('click', openSidebar);
document.getElementById('sidebar-close')?.addEventListener('click', closeSidebar);
overlay?.addEventListener('click', closeSidebar);

document.getElementById('back-button')?.addEventListener('click', () => {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = '/dashboard';
    }
});

const confirmModal = document.getElementById('confirm-modal');
const confirmTitle = document.getElementById('confirm-title');
const confirmMessage = document.getElementById('confirm-message');
const confirmConfirm = document.getElementById('confirm-confirm');
const confirmCancel = document.getElementById('confirm-cancel');

let pendingForm = null;

function openConfirmModal(title, message, form, confirmText) {
    confirmTitle.textContent = title;
    confirmMessage.textContent = message;
    confirmConfirm.textContent = confirmText || 'Confirm';
    pendingForm = form;
    confirmModal?.classList.remove('hidden');
}

function closeConfirmModal() {
    confirmModal?.classList.add('hidden');
    pendingForm = null;
}

confirmCancel?.addEventListener('click', closeConfirmModal);
confirmModal?.addEventListener('click', (e) => {
    if (e.target === confirmModal) closeConfirmModal();
});
confirmConfirm?.addEventListener('click', () => {
    if (pendingForm) pendingForm.submit();
});

document.querySelectorAll('[data-confirm-form]').forEach((trigger) => {
    trigger.addEventListener('click', (e) => {
        e.preventDefault();
        const form = document.getElementById(trigger.dataset.confirmForm);
        if (!form) return;
        openConfirmModal(
            trigger.dataset.confirmTitle || 'Are you sure?',
            trigger.dataset.confirmMessage || 'This action cannot be undone.',
            form,
            trigger.dataset.confirmText
        );
    });
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeConfirmModal();
});

document.querySelectorAll('[data-toggle]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const target = document.getElementById(trigger.dataset.toggle);
        target?.classList.toggle('hidden');
    });
});
