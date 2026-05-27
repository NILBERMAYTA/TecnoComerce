import { BarcodeFormat, BrowserMultiFormatReader } from '@zxing/browser';

const STORAGE_KEY = 'tecnova-theme';
const THEME_MODE_STORAGE_KEY = 'tecnova-theme-mode';
const SIDEBAR_STORAGE_KEY = 'tecnova-sidebar-expanded';
const DEFAULT_THEME = 'tecnova';
const INITIAL_THEME_ATTRIBUTE = 'data-initial-theme';
const PERSISTED_THEME_ATTRIBUTE = 'data-theme-persisted';
const AVATAR_INPUT_SELECTOR = 'input[data-avatar-input]';
const BARCODE_INPUT_SELECTOR = 'input[data-barcode-input]';
const BARCODE_TRIGGER_SELECTOR = '[data-barcode-scan-trigger]';
const BARCODE_MODAL_SELECTOR = '[data-barcode-scanner]';
const BARCODE_VIDEO_SELECTOR = '[data-barcode-video]';
const BARCODE_STATUS_SELECTOR = '[data-barcode-status]';
const BARCODE_CLOSE_SELECTOR = '[data-barcode-close]';
const PASSWORD_TOGGLE_SELECTOR = '[data-password-toggle]';
const PASSWORD_INPUT_SELECTOR = 'input[data-password-input]';
const SIDEBAR_SELECTOR = '#app-sidebar';
const DESKTOP_MEDIA_QUERY = '(min-width: 1024px)';
const AVATAR_SIZE = 512;
const TOAST_CLASSES = {
    success: 'alert-success',
    error: 'alert-error',
    warning: 'alert-warning',
    info: 'alert-info',
};
const APP_READY_ATTRIBUTE = 'data-app-initialized';
const SPA_DISABLED_ATTRIBUTE = 'data-spa-disabled';

const resolveTheme = () => {
    const mode = resolveThemeMode();
    const modeTheme = document.documentElement.getAttribute(mode === 'dark' ? 'data-dark-theme' : 'data-light-theme');
    const serverTheme = document.documentElement.getAttribute(INITIAL_THEME_ATTRIBUTE);
    const isPersistedTheme = document.documentElement.getAttribute(PERSISTED_THEME_ATTRIBUTE) === 'true';

    if (isPersistedTheme && modeTheme) {
        return modeTheme;
    }

    const savedTheme = window.localStorage.getItem(STORAGE_KEY);

    return savedTheme || serverTheme || DEFAULT_THEME;
};

const resolveThemeMode = () => {
    const savedMode = window.localStorage.getItem(THEME_MODE_STORAGE_KEY);

    if (['light', 'dark'].includes(savedMode)) {
        return savedMode;
    }

    return document.documentElement.getAttribute('data-theme-mode') === 'dark' ? 'dark' : 'light';
};

const applyThemeStyle = (mode) => {
    const style = document.documentElement.getAttribute(mode === 'dark' ? 'data-dark-theme-style' : 'data-light-theme-style') || '';
    const managedProperties = [
        '--color-base-100',
        '--color-base-200',
        '--color-base-300',
        '--color-base-content',
        '--color-primary',
        '--color-primary-content',
        '--color-secondary',
        '--color-secondary-content',
        '--color-accent',
        '--color-accent-content',
        '--color-neutral',
        '--color-neutral-content',
        '--color-info',
        '--color-info-content',
        '--color-success',
        '--color-success-content',
        '--color-warning',
        '--color-warning-content',
        '--color-error',
        '--color-error-content',
        '--tecnova-font-family',
        '--radius-selector',
        '--radius-field',
        '--radius-box',
    ];

    managedProperties.forEach((property) => document.documentElement.style.removeProperty(property));

    style.split(';').forEach((declaration) => {
        const [rawName, ...rawValue] = declaration.split(':');
        const name = rawName?.trim();
        const value = rawValue.join(':').trim();

        if (name && value && managedProperties.includes(name)) {
            document.documentElement.style.setProperty(name, value);
        }
    });
};

const applyTheme = (theme) => {
    const nextTheme = theme || DEFAULT_THEME;
    const mode = resolveThemeMode();

    document.documentElement.setAttribute('data-theme', nextTheme);
    document.documentElement.setAttribute('data-theme-mode', mode);
    window.localStorage.setItem(STORAGE_KEY, nextTheme);
    applyThemeStyle(mode);

    document.querySelectorAll('.theme-controller').forEach((input) => {
        input.checked = input.value === nextTheme;
    });

    document.querySelectorAll('.theme-toggle').forEach((input) => {
        input.checked = mode === 'light';
    });
};

const resolveSidebarState = () => {
    if (! window.matchMedia(DESKTOP_MEDIA_QUERY).matches) {
        return false;
    }

    const savedState = window.localStorage.getItem(SIDEBAR_STORAGE_KEY);

    if (savedState === 'true') {
        return true;
    }

    if (savedState === 'false') {
        return false;
    }

    return true;
};

const applySidebarState = (expanded) => {
    const sidebarToggle = document.querySelector(SIDEBAR_SELECTOR);

    if (! (sidebarToggle instanceof HTMLInputElement)) {
        return;
    }

    const isDesktop = window.matchMedia(DESKTOP_MEDIA_QUERY).matches;
    const nextExpanded = Boolean(expanded);

    sidebarToggle.checked = nextExpanded;

    if (isDesktop) {
        window.localStorage.setItem(SIDEBAR_STORAGE_KEY, nextExpanded ? 'true' : 'false');
    }
};

const normalizeAvatarFile = (file) => new Promise((resolve) => {
    if (! file || ! file.type.startsWith('image/')) {
        resolve(file);

        return;
    }

    const reader = new FileReader();

    reader.onload = () => {
        const image = new Image();

        image.onload = () => {
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');

            if (! context) {
                resolve(file);

                return;
            }

            const sourceSide = Math.min(image.width, image.height);
            const sourceX = (image.width - sourceSide) / 2;
            const sourceY = (image.height - sourceSide) / 2;

            canvas.width = AVATAR_SIZE;
            canvas.height = AVATAR_SIZE;

            context.drawImage(
                image,
                sourceX,
                sourceY,
                sourceSide,
                sourceSide,
                0,
                0,
                AVATAR_SIZE,
                AVATAR_SIZE,
            );

            const outputType = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
            const extension = outputType === 'image/png' ? 'png' : 'jpg';

            canvas.toBlob((blob) => {
                if (! blob) {
                    resolve(file);

                    return;
                }

                const baseName = file.name.replace(/\.[^.]+$/, '') || 'avatar';

                resolve(new File([blob], `${baseName}.${extension}`, {
                    type: outputType,
                    lastModified: Date.now(),
                }));
            }, outputType, 0.9);
        };

        image.onerror = () => resolve(file);
        image.src = reader.result;
    };

    reader.onerror = () => resolve(file);
    reader.readAsDataURL(file);
});

const dismissToast = (toast) => {
    window.setTimeout(() => {
        toast.classList.add('translate-y-3', 'opacity-0');

        window.setTimeout(() => {
            const container = toast.closest('[data-toast-container]');

            toast.remove();

            if (container && ! container.querySelector('[data-toast]')) {
                container.remove();
            }
        }, 300);
    }, 5000);
};

const ensureToastContainer = () => {
    let container = document.querySelector('[data-toast-container]');

    if (! container) {
        container = document.createElement('div');
        container.className = 'toast toast-bottom toast-end z-[100]';
        container.dataset.toastContainer = 'true';
        document.body.append(container);
    }

    return container;
};

const showToast = ({ message, type = 'success' }) => {
    if (! message) {
        return;
    }

    const container = ensureToastContainer();
    const toast = document.createElement('div');

    toast.setAttribute('role', 'alert');
    toast.dataset.toast = 'true';
    toast.className = `alert ${TOAST_CLASSES[type] || TOAST_CLASSES.success} translate-y-0 opacity-100 shadow-lg transition-all duration-300`;
    toast.innerHTML = `<span>${message}</span>`;

    container.append(toast);
    dismissToast(toast);
};

const syncAvatarPresentation = ({ avatarUrl, initials }) => {
    document.querySelectorAll('[data-user-avatar-image]').forEach((image) => {
        if (! (image instanceof HTMLImageElement)) {
            return;
        }

        if (avatarUrl) {
            image.src = avatarUrl;
            image.classList.remove('hidden');
        } else {
            image.classList.add('hidden');
        }
    });

    document.querySelectorAll('[data-user-avatar-fallback]').forEach((fallback) => {
        fallback.classList.toggle('hidden', Boolean(avatarUrl));
    });

    document.querySelectorAll('[data-user-initials]').forEach((node) => {
        node.textContent = initials || '';
    });
};

const isModifiedNavigationEvent = (event) => event.defaultPrevented
    || event.button !== 0
    || event.metaKey
    || event.ctrlKey
    || event.shiftKey
    || event.altKey;

const isSpaNavigableLink = (link) => {
    if (! (link instanceof HTMLAnchorElement)) {
        return false;
    }

    const href = link.getAttribute('href');

    if (! href || href.startsWith('#') || link.hasAttribute('download')) {
        return false;
    }

    if (link.target && link.target !== '_self') {
        return false;
    }

    if (link.dataset.spaDisabled === 'true' || link.hasAttribute(SPA_DISABLED_ATTRIBUTE)) {
        return false;
    }

    const url = new URL(link.href, window.location.origin);

    if (url.origin !== window.location.origin) {
        return false;
    }

    if (['mailto:', 'tel:'].includes(url.protocol)) {
        return false;
    }

    if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
        return false;
    }

    return true;
};

const navigateWithLivewire = (url) => {
    if (! window.Livewire || typeof window.Livewire.navigate !== 'function') {
        window.location.assign(url);

        return;
    }

    window.Livewire.navigate(url);
};

let barcodeScannerState = {
    detector: null,
    controls: null,
    reader: null,
    input: null,
    modal: null,
    stream: null,
    frameRequest: null,
    active: false,
};

const setBarcodeStatus = (modal, message) => {
    const status = modal?.querySelector(BARCODE_STATUS_SELECTOR);

    if (status) {
        status.textContent = message;
    }
};

const stopBarcodeScanner = () => {
    if (barcodeScannerState.frameRequest) {
        window.cancelAnimationFrame(barcodeScannerState.frameRequest);
    }

    if (barcodeScannerState.controls?.stop) {
        barcodeScannerState.controls.stop();
    }

    if (barcodeScannerState.stream) {
        barcodeScannerState.stream.getTracks().forEach((track) => track.stop());
    }

    const video = barcodeScannerState.modal?.querySelector(BARCODE_VIDEO_SELECTOR);

    if (video instanceof HTMLVideoElement) {
        video.pause();
        video.srcObject = null;
    }

    barcodeScannerState = {
        detector: null,
        controls: null,
        reader: null,
        input: null,
        modal: null,
        stream: null,
        frameRequest: null,
        active: false,
    };
};

const applyBarcodeValue = (input, value) => {
    if (! (input instanceof HTMLInputElement) || ! value) {
        return;
    }

    input.value = value;
    input.dispatchEvent(new Event('input', { bubbles: true }));
    input.dispatchEvent(new Event('change', { bubbles: true }));
};

const scanBarcodeFrame = async () => {
    const { active, detector, modal, input } = barcodeScannerState;
    const video = modal?.querySelector(BARCODE_VIDEO_SELECTOR);

    if (! active || ! detector || ! (video instanceof HTMLVideoElement)) {
        return;
    }

    if (video.readyState >= HTMLMediaElement.HAVE_ENOUGH_DATA) {
        try {
            const barcodes = await detector.detect(video);

            if (barcodes.length > 0 && barcodes[0].rawValue) {
                applyBarcodeValue(input, barcodes[0].rawValue);
                setBarcodeStatus(modal, `Codigo detectado: ${barcodes[0].rawValue}`);
                showToast({ message: 'Codigo de barras detectado.', type: 'success' });
                modal.close();
                stopBarcodeScanner();

                return;
            }
        } catch {
            setBarcodeStatus(modal, 'No se pudo analizar la imagen de la camara.');
        }
    }

    barcodeScannerState.frameRequest = window.requestAnimationFrame(scanBarcodeFrame);
};

const startBarcodeScanner = async (input) => {
    const modal = input.closest('fieldset')?.querySelector(BARCODE_MODAL_SELECTOR);

    if (! (modal instanceof HTMLDialogElement)) {
        return;
    }

    stopBarcodeScanner();

    try {
        const video = modal.querySelector(BARCODE_VIDEO_SELECTOR);

        if (! (video instanceof HTMLVideoElement)) {
            return;
        }

        modal.showModal();
        setBarcodeStatus(modal, 'Buscando codigo de barras...');

        if ('BarcodeDetector' in window) {
            const detector = new window.BarcodeDetector({
                formats: ['ean_13', 'ean_8', 'upc_a', 'upc_e', 'code_128', 'code_39', 'qr_code'],
            });

            const stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: { ideal: 'environment' },
                },
                audio: false,
            });

            barcodeScannerState = {
                detector,
                controls: null,
                reader: null,
                input,
                modal,
                stream,
                frameRequest: null,
                active: true,
            };

            video.srcObject = stream;
            await video.play();
            barcodeScannerState.frameRequest = window.requestAnimationFrame(scanBarcodeFrame);

            return;
        }

        const reader = new BrowserMultiFormatReader(undefined, {
            delayBetweenScanAttempts: 200,
            delayBetweenScanSuccess: 500,
        });

        reader.possibleFormats = [
            BarcodeFormat.EAN_13,
            BarcodeFormat.EAN_8,
            BarcodeFormat.UPC_A,
            BarcodeFormat.UPC_E,
            BarcodeFormat.CODE_128,
            BarcodeFormat.CODE_39,
            BarcodeFormat.QR_CODE,
        ];

        barcodeScannerState = {
            detector: null,
            controls: null,
            reader,
            input,
            modal,
            stream: null,
            frameRequest: null,
            active: true,
        };

        const controls = await reader.decodeFromVideoDevice(undefined, video, (result, error, foundControls) => {
            if (! barcodeScannerState.active) {
                return;
            }

            if (foundControls && ! barcodeScannerState.controls) {
                barcodeScannerState.controls = foundControls;
            }

            if (result?.getText()) {
                const value = result.getText();

                applyBarcodeValue(input, value);
                setBarcodeStatus(modal, `Codigo detectado: ${value}`);
                showToast({ message: 'Codigo de barras detectado.', type: 'success' });
                modal.close();
                stopBarcodeScanner();

                return;
            }

            if (error?.name === 'NotAllowedError') {
                setBarcodeStatus(modal, 'No se concedio permiso para usar la camara.');
            }
        });

        barcodeScannerState.controls = controls;
    } catch (error) {
        const denied = error instanceof DOMException && ['NotAllowedError', 'PermissionDeniedError'].includes(error.name);
        const message = denied
            ? 'No se concedio permiso para usar la camara.'
            : 'No se pudo iniciar la camara para escanear.';

        setBarcodeStatus(modal, message);
        modal.showModal();
        showToast({ message, type: 'error' });
        stopBarcodeScanner();
    }
};

const bindThemeControls = () => {
    applyTheme(resolveTheme());

    document.querySelectorAll('.theme-controller').forEach((input) => {
        if (input.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        input.setAttribute(APP_READY_ATTRIBUTE, 'true');
        input.addEventListener('change', (event) => {
            if (! event.target.checked) {
                return;
            }

            applyTheme(event.target.value);
        });
    });

    document.querySelectorAll('.theme-toggle').forEach((input) => {
        if (input.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        input.setAttribute(APP_READY_ATTRIBUTE, 'true');
        input.addEventListener('change', (event) => {
            const mode = event.target.checked ? 'light' : 'dark';
            const theme = document.documentElement.getAttribute(mode === 'dark' ? 'data-dark-theme' : 'data-light-theme') || DEFAULT_THEME;

            window.localStorage.setItem(THEME_MODE_STORAGE_KEY, mode);
            applyTheme(theme);
        });
    });
};

const bindColorInputs = () => {
    document.querySelectorAll('[data-color-picker]').forEach((picker) => {
        if (! (picker instanceof HTMLInputElement) || picker.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        picker.setAttribute(APP_READY_ATTRIBUTE, 'true');
        picker.addEventListener('input', () => {
            const textInput = picker.closest('.join')?.querySelector('[data-color-text]');

            if (textInput instanceof HTMLInputElement) {
                textInput.value = picker.value;
            }
        });
    });

    document.querySelectorAll('[data-color-text]').forEach((textInput) => {
        if (! (textInput instanceof HTMLInputElement) || textInput.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        textInput.setAttribute(APP_READY_ATTRIBUTE, 'true');
        textInput.addEventListener('input', () => {
            if (! /^#[0-9A-Fa-f]{6}$/.test(textInput.value)) {
                return;
            }

            const picker = textInput.closest('.join')?.querySelector('[data-color-picker]');

            if (picker instanceof HTMLInputElement) {
                picker.value = textInput.value;
            }
        });
    });
};

const bindFontPreview = () => {
    document.querySelectorAll('[data-font-select]').forEach((select) => {
        if (! (select instanceof HTMLSelectElement) || select.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        select.setAttribute(APP_READY_ATTRIBUTE, 'true');
        select.addEventListener('change', () => {
            const preview = select.closest('.card-body')?.querySelector('[data-font-preview]');

            if (preview instanceof HTMLElement) {
                preview.style.fontFamily = select.value || '';
            }
        });
    });
};

const bindLogoPreview = () => {
    document.querySelectorAll('[data-logo-input]').forEach((input) => {
        if (! (input instanceof HTMLInputElement) || input.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        input.setAttribute(APP_READY_ATTRIBUTE, 'true');
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            const preview = document.querySelector('[data-logo-preview]');

            if (! file || ! (preview instanceof HTMLImageElement) || ! file.type.startsWith('image/')) {
                return;
            }

            preview.src = URL.createObjectURL(file);
        });
    });
};

const bindSidebarToggle = () => {
    applySidebarState(resolveSidebarState());

    const sidebarToggle = document.querySelector(SIDEBAR_SELECTOR);

    if (sidebarToggle instanceof HTMLInputElement) {
        if (sidebarToggle.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        sidebarToggle.setAttribute(APP_READY_ATTRIBUTE, 'true');
        sidebarToggle.addEventListener('change', (event) => {
            applySidebarState(event.target.checked);
        });
    }
};

const bindBarcodeModals = () => {
    document.querySelectorAll(BARCODE_MODAL_SELECTOR).forEach((modal) => {
        if (! (modal instanceof HTMLDialogElement) || modal.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        modal.setAttribute(APP_READY_ATTRIBUTE, 'true');
        modal.addEventListener('close', () => {
            stopBarcodeScanner();
        });
    });
};

const hydrateServerToasts = () => {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        if (toast.hasAttribute(APP_READY_ATTRIBUTE)) {
            return;
        }

        toast.setAttribute(APP_READY_ATTRIBUTE, 'true');
        dismissToast(toast);
    });
};

const initializeApp = () => {
    bindThemeControls();
    bindColorInputs();
    bindFontPreview();
    bindLogoPreview();
    bindSidebarToggle();
    bindBarcodeModals();
    hydrateServerToasts();
};

const bindGlobalListeners = () => {
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a');

        if (link && isSpaNavigableLink(link) && ! isModifiedNavigationEvent(event)) {
            event.preventDefault();
            navigateWithLivewire(link.href);

            return;
        }

        const passwordToggle = event.target.closest(PASSWORD_TOGGLE_SELECTOR);

        if (passwordToggle instanceof HTMLButtonElement) {
            const input = passwordToggle.closest('label, .input, fieldset, div')?.querySelector(PASSWORD_INPUT_SELECTOR);

            if (input instanceof HTMLInputElement) {
                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';
                passwordToggle.setAttribute('aria-label', isPassword ? 'Ocultar contrasena' : 'Mostrar contrasena');
                passwordToggle.classList.toggle('text-primary', isPassword);
            }

            return;
        }

        const trigger = event.target.closest(BARCODE_TRIGGER_SELECTOR);

        if (trigger instanceof HTMLElement) {
            const input = trigger.parentElement?.querySelector(BARCODE_INPUT_SELECTOR);

            if (input instanceof HTMLInputElement) {
                startBarcodeScanner(input);
            }

            return;
        }

        const closeButton = event.target.closest(BARCODE_CLOSE_SELECTOR);

        if (closeButton instanceof HTMLElement) {
            const modal = closeButton.closest(BARCODE_MODAL_SELECTOR);

            if (modal instanceof HTMLDialogElement) {
                modal.close();
                stopBarcodeScanner();
            }
        }
    });

    document.addEventListener('change', async (event) => {
        const input = event.target;

        if (! (input instanceof HTMLInputElement) || ! input.matches(AVATAR_INPUT_SELECTOR) || ! input.files?.length) {
            return;
        }

        if (input.dataset.avatarNormalized === 'true') {
            input.dataset.avatarNormalized = 'false';

            return;
        }

        event.stopImmediatePropagation();

        const normalizedFile = await normalizeAvatarFile(input.files[0]);
        const files = new DataTransfer();

        files.items.add(normalizedFile);
        input.files = files.files;
        input.dataset.avatarNormalized = 'true';
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }, true);

    document.addEventListener('toast', (event) => {
        showToast({
            message: event.detail?.message,
            type: event.detail?.type,
        });
    });

    document.addEventListener('profile-avatar-updated', (event) => {
        syncAvatarPresentation({
            avatarUrl: event.detail?.avatarUrl || '',
            initials: event.detail?.initials || '',
        });
    });
};

document.addEventListener('DOMContentLoaded', initializeApp);
document.addEventListener('livewire:navigated', initializeApp);
bindGlobalListeners();
