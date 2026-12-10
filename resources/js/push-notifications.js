(function () {
    const publicKeyUrl = '/push/public-key';
    const unsubscribeUrl = '/push/unsubscribe';
    const serviceWorkerUrl = '/sw.js';

    const toggleSelector = '[data-push-toggle]';
    const enableSelector = '[data-push-enable]';
    const disableSelector = '[data-push-disable]';

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');

        const rawData = window.atob(base64);
        const output = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; i++) {
            output[i] = rawData.charCodeAt(i);
        }

        return output;
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    }

    async function getServiceWorker() {
        if (!('serviceWorker' in navigator)) {
            throw new Error('Browser tidak mendukung Service Worker.');
        }

        return navigator.serviceWorker.register(serviceWorkerUrl);
    }

    async function getPublicKey() {
        const response = await fetch(publicKeyUrl, {
            headers: {
                Accept: 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok || !result.publicKey) {
            throw new Error('Gagal mengambil VAPID Public Key.');
        }

        return result.publicKey;
    }

    async function getCurrentSubscription() {
        if (!('serviceWorker' in navigator)) {
            return null;
        }

        const registration = await navigator.serviceWorker.getRegistration(serviceWorkerUrl);

        if (!registration) {
            return null;
        }

        return registration.pushManager.getSubscription();
    }

    function updateToggleButton(button, isActive) {
        if (!button) return;

        button.classList.toggle('is-active', isActive);

        button.setAttribute('aria-pressed', String(isActive));

        const label = isActive ? 'Nonaktifkan notifikasi' : 'Aktifkan notifikasi';

        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);

        const text = button.querySelector('span');

        if (text) {
            text.textContent = isActive ? 'Notifikasi Aktif' : 'Aktifkan Notifikasi';
        }

        const icon = button.querySelector('i');

        if (icon) {
            icon.className = isActive ? 'bi bi-bell-fill' : 'bi bi-bell';
        }
    }

    async function syncToggleButton() {
        const buttons = document.querySelectorAll(toggleSelector);

        if (!buttons.length) return;

        try {
            const subscription = await getCurrentSubscription();

            buttons.forEach(function (button) {
                updateToggleButton(button, Boolean(subscription));
            });
        } catch (error) {
            console.error('Felaz Push:', error);
        }
    }

    async function enablePush(button, endpoint) {
        if (!('PushManager' in window)) {
            throw new Error('Browser tidak mendukung Push Notification.');
        }

        if (!('Notification' in window)) {
            throw new Error('Browser tidak mendukung Notification API.');
        }

        if (!getCsrfToken()) {
            throw new Error('CSRF token tidak ditemukan.');
        }

        if (!endpoint) {
            throw new Error('Alamat pendaftaran notifikasi tidak ditemukan.');
        }

        const permission = await Notification.requestPermission();

        if (permission !== 'granted') {
            throw new Error('Izin notifikasi belum diberikan.');
        }

        const registration = await getServiceWorker();

        let subscription = await registration.pushManager.getSubscription();

        if (!subscription) {
            const publicKey = await getPublicKey();

            subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKey)
            });
        }

        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify(subscription.toJSON())
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal mendaftarkan perangkat ke Felaz.');
        }

        if (button.matches(toggleSelector)) {
            updateToggleButton(button, true);
        }

        alert('Notifikasi Felaz berhasil diaktifkan!');
    }

    async function disablePush(button) {
        const registration = await navigator.serviceWorker.getRegistration(serviceWorkerUrl);

        if (!registration) {
            throw new Error('Service Worker tidak ditemukan.');
        }

        const subscription = await registration.pushManager.getSubscription();

        if (!subscription) {
            if (button.matches(toggleSelector)) {
                updateToggleButton(button, false);
            }

            alert('Notifikasi belum aktif pada perangkat ini.');
            return;
        }

        const response = await fetch(unsubscribeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({
                endpoint: subscription.endpoint
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal menonaktifkan notifikasi.');
        }

        await subscription.unsubscribe();

        if (button.matches(toggleSelector)) {
            updateToggleButton(button, false);
        }

        alert('Notifikasi Felaz berhasil dinonaktifkan!');
    }

    document.addEventListener('click', async function (event) {
        const target = event.target;

        if (!(target instanceof Element)) return;

        const toggleButton = target.closest(toggleSelector);
        const enableButton = target.closest(enableSelector);
        const disableButton = target.closest(disableSelector);

        const button = toggleButton || enableButton || disableButton;

        if (!button || button.disabled) return;

        event.preventDefault();
        button.disabled = true;

        try {
            if (toggleButton) {
                const subscription = await getCurrentSubscription();

                if (subscription) {
                    await disablePush(toggleButton);
                } else {
                    await enablePush(toggleButton, toggleButton.dataset.pushToggle);
                }
            } else if (enableButton) {
                await enablePush(enableButton, enableButton.dataset.pushEnable);
            } else if (disableButton) {
                await disablePush(disableButton);
            }
        } catch (error) {
            console.error('Felaz Push Notification:', error);

            alert(error.message || 'Terjadi kesalahan saat mengatur notifikasi.');
        } finally {
            button.disabled = false;

            if (toggleButton) {
                await syncToggleButton();
            }
        }
    });

    function initializePushButton() {
        syncToggleButton();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializePushButton, { once: true });
    } else {
        initializePushButton();
    }
})();
