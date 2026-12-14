/* Small accessible interface enhancements; authoritative validation stays server-side. */
'use strict';

let pendingConfirmation = null;
let activeStudentDeleteTrigger = null;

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
        const sidebar = document.querySelector('#appSidebar');
        const backdrop = document.querySelector('#sidebarBackdrop');
        sidebar?.classList.toggle('-translate-x-full');
        backdrop?.classList.toggle('hidden');
    }

    if (target.closest('[data-sidebar-close]')) {
        document.querySelector('#appSidebar')?.classList.add('-translate-x-full');
        document.querySelector('#sidebarBackdrop')?.classList.add('hidden');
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
        toastClose.closest('[data-toast]')?.remove();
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
