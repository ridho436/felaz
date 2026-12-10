self.addEventListener('push', function (event) {
    let notification = {
        title: 'Felaz',
        body: 'Ada informasi baru untuk kamu.',
        data: {
            url: '/'
        }
    };

    if (event.data) {
        try {
            const payload = event.data.json();

            notification.title = payload.title || notification.title;
            notification.body = payload.body || notification.body;
            notification.data = payload.data || notification.data;
        } catch (error) {
            console.error('Gagal membaca notifikasi:', error);
        }
    }

    event.waitUntil(
        self.registration.showNotification(notification.title, {
            body: notification.body,
            icon: '/assets/logo-mpk.png',
            badge: '/assets/logo-mpk.png',
            data: notification.data,
            vibrate: [200, 100, 200]
        })
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    const targetUrl = event.notification.data?.url || '/';

    event.waitUntil(
        clients
            .matchAll({
                type: 'window',
                includeUncontrolled: true
            })
            .then(function (clientList) {
                for (const client of clientList) {
                    if (client.url.startsWith(self.location.origin)) {
                        return client.focus().then(function (focusedClient) {
                            return focusedClient.navigate(new URL(targetUrl, self.location.origin).href);
                        });
                    }
                }

                return clients.openWindow(new URL(targetUrl, self.location.origin).href);
            })
    );
});
