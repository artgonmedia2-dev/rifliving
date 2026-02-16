/**
 * Web Push Notification Management
 */

class PushNotification {
    constructor() {
        this.swRegistration = null;
        this.isSubscribed = false;
        this.vapidPublicKey = document.head.querySelector('meta[name="vapid-public-key"]')?.content;

        if (this.vapidPublicKey) {
            this.init();
        }
    }

    async init() {
        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
            console.warn('Push messaging is not supported');
            return;
        }

        try {
            this.swRegistration = await navigator.serviceWorker.register('/sw.js');
            this.checkSubscription();
        } catch (error) {
            console.error('Service Worker Error', error);
        }
    }

    async checkSubscription() {
        const subscription = await this.swRegistration.pushManager.getSubscription();
        this.isSubscribed = !(subscription === null);

        if (this.isSubscribed) {
            console.log('User is subscribed.');
        } else {
            console.log('User is not subscribed. Requesting permission...');
            this.subscribeUser();
        }
    }

    async subscribeUser() {
        try {
            const subscription = await this.swRegistration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: this.urlB64ToUint8Array(this.vapidPublicKey)
            });

            await this.updateSubscriptionOnServer(subscription);
            this.isSubscribed = true;
        } catch (error) {
            if (Notification.permission === 'denied') {
                console.warn('Permission for Notifications was denied');
            } else {
                console.error('Failed to subscribe the user: ', error);
            }
        }
    }

    async updateSubscriptionOnServer(subscription) {
        if (subscription) {
            return axios.post('/push-subscriptions', subscription);
        }
    }

    urlB64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/\-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Only init if authenticated (checked via presence of VAPID meta tag)
    if (document.head.querySelector('meta[name="vapid-public-key"]')) {
        window.pushNotification = new PushNotification();
    }
});
