self.addEventListener('push', function (event) {
    if (!(self.Notification && self.Notification.permission === 'granted')) {
        return;
    }

    const sendNotification = (data) => {
        const title = data.title || 'Nouvelle notification';
        const options = {
            body: data.body || '',
            icon: data.icon || '/favicons/android-chrome-192x192.png',
            badge: '/favicons/badge-72x72.png',
            data: data
        };

        return self.registration.showNotification(title, options);
    };

    if (event.data) {
        try {
            const data = JSON.parse(event.data.text());
            event.waitUntil(sendNotification(data));
        } catch (e) {
            console.error('Error parsing push data', e);
        }
    }
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    const urlToOpen = (event.notification.data && event.notification.data.url)
        ? event.notification.data.url
        : '/';

    event.waitUntil(
        clients.matchAll({
            type: 'window',
            includeUncontrolled: true
        }).then(function (clientList) {
            for (let i = 0; i < clientList.length; i++) {
                let client = clientList[i];
                if (client.url === urlToOpen && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(urlToOpen);
            }
        })
    );
});
