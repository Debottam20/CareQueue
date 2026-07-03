const PHONE_MAX_LENGTH = 10;

const ALLOWED_KEYS = new Set([
    'Backspace',
    'Delete',
    'Tab',
    'ArrowLeft',
    'ArrowRight',
    'ArrowUp',
    'ArrowDown',
    'Home',
    'End',
]);

export function sanitizePhoneValue(value) {
    return String(value).replace(/\D/g, '').slice(0, PHONE_MAX_LENGTH);
}

export function isPhoneNumericInput(element) {
    return element?.classList?.contains('phone-numeric-only');
}

export function handlePhoneInput(event) {
    if (!isPhoneNumericInput(event.target)) {
        return;
    }

    const sanitized = sanitizePhoneValue(event.target.value);
    if (event.target.value !== sanitized) {
        event.target.value = sanitized;
    }
}

export function handlePhoneKeydown(event) {
    if (!isPhoneNumericInput(event.target)) {
        return;
    }

    if (ALLOWED_KEYS.has(event.key)) {
        return;
    }

    if ((event.ctrlKey || event.metaKey) && ['a', 'c', 'v', 'x'].includes(event.key.toLowerCase())) {
        return;
    }

    if (event.key.length === 1 && !/^\d$/.test(event.key)) {
        event.preventDefault();
    }
}

export function handlePhonePaste(event) {
    if (!isPhoneNumericInput(event.target)) {
        return;
    }

    setTimeout(() => handlePhoneInput(event), 0);
}

export function initPhoneNumericInputs() {
    document.querySelectorAll('.phone-numeric-only').forEach((input) => {
        input.value = sanitizePhoneValue(input.value);
    });
}

export function registerPhoneNumericListeners() {
    document.addEventListener('input', handlePhoneInput);
    document.addEventListener('keydown', handlePhoneKeydown);
    document.addEventListener('paste', handlePhonePaste);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPhoneNumericInputs);
    } else {
        initPhoneNumericInputs();
    }
}
