/* Small accessible interface enhancements; authoritative validation stays server-side. */
'use strict';

let pendingConfirmation = null;
let activeStudentDeleteTrigger = null;

const toastTones = {
    success: ['border-green-200 bg-white text-green-900', 'bg-green-50 text-green-700', '✓'],
    error: ['border-red-200 bg-white text-red-900', 'bg-red-50 text-red-700', '!'],
    warning: ['border-amber-200 bg-white text-amber-900', 'bg-amber-50 text-amber-700', '!'],
    info: ['border-blue-200 bg-white text-blue-900', 'bg-blue-50 text-blue-700', 'i'],
};

function removeToast(toast) {
    if (!(toast instanceof HTMLElement) || toast.dataset.closing === 'true') {
        return;
    }

    toast.dataset.closing = 'true';
    window.clearTimeout(Number(toast.dataset.toastTimer));
    toast.classList.add('toast-leaving');
    window.setTimeout(() => toast.remove(), 220);
}

function initializeToast(toast, duration = null) {
    const lifetime = duration ?? (toast.getAttribute('role') === 'alert' ? 8000 : 5000);
    const scheduleRemoval = () => {
        window.clearTimeout(Number(toast.dataset.toastTimer));
        toast.dataset.toastTimer = String(window.setTimeout(() => removeToast(toast), lifetime));
    };

    toast.addEventListener('mouseenter', () => window.clearTimeout(Number(toast.dataset.toastTimer)));
    toast.addEventListener('mouseleave', scheduleRemoval);
    toast.addEventListener('focusin', () => window.clearTimeout(Number(toast.dataset.toastTimer)));
    toast.addEventListener('focusout', (event) => {
        if (!(event.relatedTarget instanceof Node) || !toast.contains(event.relatedTarget)) {
            scheduleRemoval();
        }
    });
    scheduleRemoval();
}

function showToast(type, message) {
    const safeType = Object.prototype.hasOwnProperty.call(toastTones, type) ? type : 'info';
    const [tone, iconTone, icon] = toastTones[safeType];
    let container = document.querySelector('[data-toast-container]');
    if (!container) {
        container = document.createElement('div');
        container.className = 'pointer-events-none fixed right-4 top-4 z-[100] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-3';
        container.dataset.toastContainer = '';
        container.setAttribute('role', 'region');
        container.setAttribute('aria-label', 'Notifications');
        document.body.append(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast-card pointer-events-auto flex items-start gap-3 rounded-2xl border p-4 shadow-xl ${tone}`;
    toast.setAttribute('role', safeType === 'error' ? 'alert' : 'status');
    toast.setAttribute('aria-live', safeType === 'error' ? 'assertive' : 'polite');
    toast.setAttribute('aria-atomic', 'true');
    toast.dataset.toast = '';

    const iconElement = document.createElement('span');
    iconElement.className = `grid h-8 w-8 shrink-0 place-items-center rounded-full text-sm font-bold ${iconTone}`;
    iconElement.setAttribute('aria-hidden', 'true');
    iconElement.textContent = icon;

    const text = document.createElement('p');
    text.className = 'flex-1 pt-1 text-sm font-medium';
    text.textContent = String(message ?? '');

    const close = document.createElement('button');
    close.className = 'btn-ghost -mr-2 -mt-2 min-h-11 min-w-11 px-2 text-lg';
    close.type = 'button';
    close.setAttribute('aria-label', 'Dismiss notification');
    close.dataset.toastDismiss = '';
    close.textContent = '×';

    toast.append(iconElement, text, close);
    container.append(toast);
    initializeToast(toast);
}

window.showToast = showToast;
document.querySelectorAll('[data-toast]').forEach((toast) => initializeToast(toast));

function setSidebarOpen(isOpen) {
    const sidebar = document.querySelector('#appSidebar');
    const backdrop = document.querySelector('#sidebarBackdrop');
    const toggle = document.querySelector('[data-sidebar-toggle]');
    if (!sidebar || !backdrop || !toggle) {
        return;
    }

    sidebar.classList.toggle('-translate-x-full', !isOpen);
    backdrop.classList.toggle('hidden', !isOpen);
    toggle.setAttribute('aria-expanded', String(isOpen));
    toggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
}

function requestConfirmation(message, onConfirm) {
    const dialog = document.querySelector('[data-global-confirmation]');
    if (!(dialog instanceof HTMLDialogElement)) {
        if (window.confirm(message)) {
            onConfirm();
        }
        return;
    }

    const messageElement = dialog.querySelector('[data-global-confirmation-message]');
    if (messageElement) {
        messageElement.textContent = message;
    }
    pendingConfirmation = onConfirm;
    dialog.showModal();
}

document.addEventListener('click', (event) => {
    const target = event.target;
    if (!(target instanceof Element)) {
        return;
    }

    const sidebarToggle = target.closest('[data-sidebar-toggle]');
    if (sidebarToggle) {
        setSidebarOpen(sidebarToggle.getAttribute('aria-expanded') !== 'true');
    }

    if (target.closest('[data-sidebar-close]')) {
        setSidebarOpen(false);
    }

    if (target.closest('#appSidebar a')) {
        setSidebarOpen(false);
    }

    const menuToggle = target.closest('[data-mobile-menu-toggle]');
    if (menuToggle) {
        const menu = document.querySelector('#publicNav');
        const isHidden = menu?.classList.toggle('hidden') ?? true;
        menuToggle.setAttribute('aria-expanded', String(!isHidden));
    }

    const closeButton = target.closest('[data-alert-dismiss]');
    if (closeButton) {
        closeButton.closest('[role="alert"]')?.remove();
    }

    const toastClose = target.closest('[data-toast-dismiss]');
    if (toastClose) {
        const toast = toastClose.closest('[data-toast]');
        if (toast instanceof HTMLElement) {
            removeToast(toast);
        }
    }

    const dialogClose = target.closest('[data-dialog-close]');
    if (dialogClose) {
        dialogClose.closest('dialog')?.close();
    }

    const dialogTrigger = target.closest('[data-dialog-open]');
    if (dialogTrigger) {
        document.getElementById(dialogTrigger.getAttribute('data-dialog-open') || '')?.showModal();
    }

    const studentDialogTrigger = target.closest('[data-student-dialog]');
    if (studentDialogTrigger) {
        const dialog = document.getElementById(studentDialogTrigger.getAttribute('data-student-dialog') || '');
        if (dialog instanceof HTMLDialogElement) {
            dialog.showModal();
        }
    }

    const deleteStudentTrigger = target.closest('[data-delete-student]');
    if (deleteStudentTrigger instanceof HTMLElement) {
        const dialog = document.querySelector('#deleteStudentDialog');
        const form = dialog?.querySelector('[data-delete-student-form]');
        const name = dialog?.querySelector('[data-delete-student-name]');
        const action = deleteStudentTrigger.dataset.deleteAction;

        if (dialog instanceof HTMLDialogElement && form instanceof HTMLFormElement && name && action) {
            form.action = action;
            name.textContent = deleteStudentTrigger.dataset.studentName || '';
            activeStudentDeleteTrigger = deleteStudentTrigger;
            dialog.showModal();
            dialog.focus();
        }
    }

    const deleteStudentCancel = target.closest('[data-delete-student-cancel]');
    if (deleteStudentCancel) {
        document.querySelector('#deleteStudentDialog')?.close();
    }

    const deleteStudentDialog = document.querySelector('#deleteStudentDialog');
    if (deleteStudentDialog instanceof HTMLDialogElement && event.target === deleteStudentDialog) {
        deleteStudentDialog.close();
    }

    const confirmAccept = target.closest('[data-global-confirm-accept]');
    if (confirmAccept) {
        document.querySelector('[data-global-confirmation]')?.close();
        const action = pendingConfirmation;
        pendingConfirmation = null;
        action?.();
    }

    if (target.closest('[data-global-confirm-cancel]')) {
        document.querySelector('[data-global-confirmation]')?.close();
        pendingConfirmation = null;
    }

    const confirmable = target.closest('[data-confirm-message]');
    if (confirmable instanceof HTMLElement) {
        if (confirmable.dataset.confirmed === 'true') {
            delete confirmable.dataset.confirmed;
        } else {
            event.preventDefault();
            requestConfirmation(
                confirmable.getAttribute('data-confirm-message') || 'Are you sure you want to continue?',
                () => {
                    if (confirmable instanceof HTMLFormElement) {
                        confirmable.dataset.confirmed = 'true';
                        confirmable.requestSubmit();
                    } else {
                        confirmable.dataset.confirmed = 'true';
                        confirmable.click();
                    }
                }
            );
            return;
        }
    }

    if (target.closest('[data-dialog-cancel]')) {
        document.querySelector('[data-attendance-dialog]')?.close();
    }

    if (target.closest('[data-mark-absent]')) {
        const form = document.querySelector('[data-attendance-form]');
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        form.querySelectorAll('fieldset').forEach((fieldset) => {
            if (!fieldset.querySelector('input[type="radio"]:checked')) {
                const absentChoice = fieldset.querySelector('input[value="Absent"]');
                if (absentChoice instanceof HTMLInputElement) {
                    absentChoice.checked = true;
                }
            }
        });

        document.addEventListener('change', (event) => {
            const target = event.target;
            if (!(target instanceof HTMLInputElement) || !target.closest('[data-attendance-form]')) {
                return;
            }

            const form = target.closest('[data-attendance-form]');
            if (!(form instanceof HTMLFormElement)) {
                return;
            }

            const groups = [...new Set([...form.querySelectorAll('input[type="radio"]')].map((input) => input.name))];
            const unmarked = groups.filter((name) => !form.querySelector(`input[name="${CSS.escape(name)}"]:checked`)).length;
            const counter = document.querySelector('[data-unmarked-count]');
            if (counter) {
                counter.textContent = String(unmarked);
            }
        });

        form.dataset.attendanceConfirmed = 'true';
        document.querySelector('[data-attendance-dialog]')?.close();
        form.requestSubmit();
    }

    const printButton = target.closest('[data-print]');
    if (printButton) {
        window.print();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && document.querySelector('#appSidebar') && window.innerWidth < 1024) {
        setSidebarOpen(false);
    }
});

document.querySelector('#deleteStudentDialog')?.addEventListener('close', () => {
    activeStudentDeleteTrigger?.focus();
    activeStudentDeleteTrigger = null;
});

document.addEventListener('input', (event) => {
    const target = event.target;
    if (!(target instanceof HTMLInputElement) || !target.matches('[data-filter-input]')) {
        return;
    }

    const list = document.getElementById(target.dataset.filterInput || '');
    if (!list) {
        return;
    }

    const query = target.value.trim().toLocaleLowerCase();
    list.querySelectorAll('[data-filter-text]').forEach((item) => {
        const text = (item.getAttribute('data-filter-text') || '').toLocaleLowerCase();
        item.classList.toggle('hidden', query !== '' && !text.includes(query));
    });
});

document.addEventListener('input', (event) => {
    const target = event.target;
    if (!(target instanceof HTMLInputElement) || !target.matches('[data-student-lrn]')) {
        return;
    }

    target.value = target.value.trim();
    target.setCustomValidity(
        target.value !== '' && !/^[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*$/.test(target.value)
            ? 'Use letters and numbers, with single hyphens between groups.'
            : ''
    );
});

document.addEventListener('input', (event) => {
    const target = event.target;
    if (!(target instanceof HTMLInputElement)) {
        return;
    }

    const confirmations = target.matches('[data-confirm-password]')
        ? [target]
        : [...document.querySelectorAll(`[data-confirm-password="${CSS.escape(target.id)}"]`)];

    confirmations.forEach((confirmation) => {
        if (!(confirmation instanceof HTMLInputElement)) {
            return;
        }

        const original = document.getElementById(confirmation.dataset.confirmPassword || '');
        const message = confirmation.parentElement?.querySelector('[data-confirm-error]');
        const mismatch = original instanceof HTMLInputElement && confirmation.value !== '' && confirmation.value !== original.value;
        message?.classList.toggle('hidden', !mismatch);
        confirmation.setCustomValidity(mismatch ? 'Passwords do not match.' : '');
        confirmation.setAttribute('aria-invalid', String(Boolean(mismatch)));
    });
});

document.addEventListener('click', (event) => {
    const target = event.target;
    if (!(target instanceof Element)) {
        return;
    }

    const passwordToggle = target.closest('[data-password-toggle]');
    if (!passwordToggle) {
        return;
    }

    const input = document.getElementById(passwordToggle.getAttribute('data-password-toggle') || '');
    if (!(input instanceof HTMLInputElement)) {
        return;
    }

    const reveal = input.type === 'password';
    input.type = reveal ? 'text' : 'password';
    passwordToggle.textContent = reveal ? 'Hide' : 'Show';
    passwordToggle.setAttribute('aria-pressed', String(reveal));
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    if (form.matches('[data-confirm-message]') && form.dataset.confirmed !== 'true') {
        event.preventDefault();
        requestConfirmation(
            form.getAttribute('data-confirm-message') || 'Are you sure you want to continue?',
            () => {
                form.dataset.confirmed = 'true';
                form.requestSubmit(event.submitter);
            }
        );

        return;
    }
    if (form.dataset.confirmed === 'true') {
        delete form.dataset.confirmed;
    }

    if (form.matches('[data-attendance-form]') && form.dataset.attendanceConfirmed !== 'true') {
        const groups = [...new Set([...form.querySelectorAll('input[type="radio"]')].map((input) => input.name))];
        const unanswered = groups.filter((name) => !form.querySelector(`input[name="${CSS.escape(name)}"]:checked`));
        if (unanswered.length > 0) {
            event.preventDefault();
            const dialog = document.querySelector('[data-attendance-dialog]');
            if (dialog instanceof HTMLDialogElement) {
                dialog.showModal();
            } else if (window.confirm('Mark remaining students as absent?')) {
                form.querySelectorAll('fieldset').forEach((fieldset) => {
                    if (!fieldset.querySelector('input[type="radio"]:checked')) {
                        const absentChoice = fieldset.querySelector('input[value="Absent"]');
                        if (absentChoice instanceof HTMLInputElement) {
                            absentChoice.checked = true;
                        }
                    }
                });
                form.dataset.attendanceConfirmed = 'true';
                form.requestSubmit();
            }

            return;
        }
    }

    if (!form.matches('[data-disable-on-submit]')) {
        return;
    }

    const submitButton = form.querySelector('button[type="submit"], input[type="submit"]');
    if (submitButton instanceof HTMLButtonElement) {
        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        const normalLabel = submitButton.querySelector('[data-button-label]');
        const loadingLabel = submitButton.querySelector('[data-button-loading]');
        normalLabel?.classList.add('hidden');
        loadingLabel?.classList.remove('hidden');
    }
});
