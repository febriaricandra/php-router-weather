self.addEventListener('push', function(event) {
    if (event.data) {
        const data = event.data.json();
        const options = {
            body: data.body || 'You have a new notification',
            icon: data.icon || '/campus-air-quality/public/assets/images/icon.png',
            badge: data.badge || '/campus-air-quality/public/assets/images/badge.png',
            vibrate: [200, 100, 200],
            tag: 'air-quality-notification',
            requireInteraction: true,
            data: {
                url: data.url || '/campus-air-quality/public/dashboard'
            }
        };

        event.waitUntil(
            self.registration.showNotification(data.title || 'Campus Air Quality', options)
        );
    }
});

self.addEventListener('notificationclick', function(event) {
    event.notification.close();
    
    event.waitUntil(
        clients.openWindow(event.notification.data.url)
    );
});

self.addEventListener('pushsubscriptionchange', function(event) {
    console.log('Push subscription changed', event);
});
