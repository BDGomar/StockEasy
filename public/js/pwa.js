// EasyStock PWA Registration Script
class EasyStockPWA {
    constructor() {
        this.swRegistration = null;
        this.isOnline = navigator.onLine;
        this.init();
    }

    async init() {
        console.log('[PWA] Initialisation de EasyStock PWA...');
        
        // Service Worker temporairement désactivé pour éviter les problèmes CSRF
        console.log('[PWA] Service Worker désactivé temporairement');
        return;
        
        // Vérifier la compatibilité
        if (!this.isServiceWorkerSupported()) {
            console.log('[PWA] Service Worker non supporté par ce navigateur');
            return;
        }

        // Enregistrer le service worker
        await this.registerServiceWorker();
        
        // Gérer les événements de connexion
        this.handleConnectionEvents();
        
        // Gérer les mises à jour
        this.handleUpdates();
        
        // Afficher le bouton d'installation si disponible
        this.handleInstallPrompt();
        
        console.log('[PWA] EasyStock PWA initialisée avec succès');
    }

    isServiceWorkerSupported() {
        return 'serviceWorker' in navigator;
    }

    async registerServiceWorker() {
        try {
            this.swRegistration = await navigator.serviceWorker.register('/sw.js', {
                scope: '/'
            });

            console.log('[PWA] Service Worker enregistré:', this.swRegistration.scope);

            // Écouter les mises à jour du service worker
            this.swRegistration.addEventListener('updatefound', () => {
                const newWorker = this.swRegistration.installing;
                console.log('[PWA] Nouvelle version du service worker détectée');

                newWorker.addEventListener('statechange', () => {
                    if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                        console.log('[PWA] Nouvelle version disponible');
                        this.showUpdateNotification();
                    }
                });
            });

        } catch (error) {
            console.error('[PWA] Erreur lors de l\'enregistrement du service worker:', error);
        }
    }

    handleConnectionEvents() {
        // Écouter les changements de connexion
        window.addEventListener('online', () => {
            console.log('[PWA] Connexion rétablie');
            this.isOnline = true;
            this.showConnectionStatus('Connexion rétablie', 'success');
            
            // Synchroniser les données en attente
            this.syncPendingData();
        });

        window.addEventListener('offline', () => {
            console.log('[PWA] Connexion perdue');
            this.isOnline = false;
            this.showConnectionStatus('Mode hors ligne activé', 'warning');
        });
    }

    handleUpdates() {
        if (this.swRegistration) {
            this.swRegistration.addEventListener('updatefound', () => {
                const newWorker = this.swRegistration.installing;
                
                newWorker.addEventListener('statechange', () => {
                    if (newWorker.state === 'installed') {
                        if (navigator.serviceWorker.controller) {
                            // Nouvelle version disponible
                            this.showUpdateAvailable();
                        } else {
                            // Première installation
                            this.showInstallSuccess();
                        }
                    }
                });
            });
        }
    }

    handleInstallPrompt() {
        let deferredPrompt;

        window.addEventListener('beforeinstallprompt', (e) => {
            console.log('[PWA] Prompt d\'installation disponible');
            e.preventDefault();
            deferredPrompt = e;
            this.showInstallButton(deferredPrompt);
        });

        window.addEventListener('appinstalled', () => {
            console.log('[PWA] Application installée avec succès');
            this.showInstallSuccess();
            deferredPrompt = null;
        });
    }

    showInstallButton(deferredPrompt) {
        // Créer le bouton d'installation
        const installButton = document.createElement('button');
        installButton.innerHTML = '<i class="fas fa-download"></i> Installer EasyStock';
        installButton.className = 'btn btn-primary btn-install-pwa';
        installButton.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            background: linear-gradient(45deg, #ff6b35, #ff8c42);
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            animation: slideUp 0.5s ease-out;
        `;

        installButton.addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                
                if (outcome === 'accepted') {
                    console.log('[PWA] Utilisateur a accepté l\'installation');
                } else {
                    console.log('[PWA] Utilisateur a refusé l\'installation');
                }
                
                deferredPrompt = null;
                installButton.remove();
            }
        });

        installButton.addEventListener('mouseenter', () => {
            installButton.style.transform = 'translateY(-2px)';
            installButton.style.boxShadow = '0 6px 20px rgba(255, 107, 53, 0.6)';
        });

        installButton.addEventListener('mouseleave', () => {
            installButton.style.transform = 'translateY(0)';
            installButton.style.boxShadow = '0 4px 15px rgba(255, 107, 53, 0.4)';
        });

        document.body.appendChild(installButton);

        // Supprimer le bouton après 30 secondes
        setTimeout(() => {
            if (installButton.parentNode) {
                installButton.remove();
            }
        }, 30000);
    }

    showUpdateAvailable() {
        this.showNotification(
            'Mise à jour disponible',
            'Une nouvelle version d\'EasyStock est disponible. Voulez-vous la charger ?',
            [
                {
                    text: 'Mettre à jour',
                    action: () => this.updateApp()
                },
                {
                    text: 'Plus tard',
                    action: () => {}
                }
            ]
        );
    }

    showInstallSuccess() {
        this.showConnectionStatus('EasyStock installé avec succès !', 'success');
    }

    showUpdateNotification() {
        this.showConnectionStatus('Nouvelle version disponible', 'info');
    }

    updateApp() {
        if (this.swRegistration && this.swRegistration.waiting) {
            this.swRegistration.waiting.postMessage({ type: 'SKIP_WAITING' });
            window.location.reload();
        }
    }

    syncPendingData() {
        // Ici vous pouvez ajouter la logique de synchronisation
        // des données qui ont été modifiées hors ligne
        console.log('[PWA] Synchronisation des données en attente...');
    }

    showConnectionStatus(message, type = 'info') {
        const statusDiv = document.createElement('div');
        statusDiv.className = `pwa-status pwa-status-${type}`;
        statusDiv.innerHTML = `
            <i class="fas fa-${this.getStatusIcon(type)}"></i>
            <span>${message}</span>
        `;
        
        statusDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: ${this.getStatusColor(type)};
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.5s ease-out;
            max-width: 300px;
        `;

        document.body.appendChild(statusDiv);

        // Supprimer après 5 secondes
        setTimeout(() => {
            if (statusDiv.parentNode) {
                statusDiv.style.animation = 'slideUp 0.5s ease-out';
                setTimeout(() => {
                    statusDiv.remove();
                }, 500);
            }
        }, 5000);
    }

    getStatusIcon(type) {
        const icons = {
            'success': 'check-circle',
            'warning': 'exclamation-triangle',
            'error': 'times-circle',
            'info': 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    getStatusColor(type) {
        const colors = {
            'success': 'linear-gradient(45deg, #27ae60, #2ecc71)',
            'warning': 'linear-gradient(45deg, #f39c12, #e67e22)',
            'error': 'linear-gradient(45deg, #e74c3c, #c0392b)',
            'info': 'linear-gradient(45deg, #3498db, #2980b9)'
        };
        return colors[type] || colors.info;
    }

    showNotification(title, message, actions = []) {
        // Créer une notification personnalisée
        const notificationDiv = document.createElement('div');
        notificationDiv.className = 'pwa-notification';
        notificationDiv.innerHTML = `
            <div class="notification-header">
                <h4>${title}</h4>
                <button class="notification-close">&times;</button>
            </div>
            <div class="notification-body">
                <p>${message}</p>
            </div>
            ${actions.length > 0 ? `
                <div class="notification-actions">
                    ${actions.map(action => 
                        `<button class="notification-action" data-action="${action.text}">${action.text}</button>`
                    ).join('')}
                </div>
            ` : ''}
        `;

        notificationDiv.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10000;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 90%;
            animation: fadeIn 0.3s ease-out;
        `;

        // Styles pour les éléments internes
        const style = document.createElement('style');
        style.textContent = `
            .notification-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 20px 20px 10px;
                border-bottom: 1px solid #eee;
            }
            .notification-header h4 {
                margin: 0;
                color: #2c3e50;
                font-weight: 600;
            }
            .notification-close {
                background: none;
                border: none;
                font-size: 24px;
                cursor: pointer;
                color: #7f8c8d;
            }
            .notification-body {
                padding: 20px;
            }
            .notification-body p {
                margin: 0;
                color: #34495e;
                line-height: 1.5;
            }
            .notification-actions {
                display: flex;
                gap: 10px;
                padding: 10px 20px 20px;
                justify-content: flex-end;
            }
            .notification-action {
                background: #ff6b35;
                color: white;
                border: none;
                padding: 8px 16px;
                border-radius: 6px;
                cursor: pointer;
                font-weight: 600;
            }
            .notification-action:hover {
                background: #e55a2b;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translate(-50%, -50%) scale(0.9); }
                to { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            }
            @keyframes slideDown {
                from { transform: translateY(-100%); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
            @keyframes slideUp {
                from { transform: translateY(0); opacity: 1; }
                to { transform: translateY(-100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        document.body.appendChild(notificationDiv);

        // Gérer les actions
        notificationDiv.addEventListener('click', (e) => {
            if (e.target.classList.contains('notification-close')) {
                notificationDiv.remove();
            } else if (e.target.classList.contains('notification-action')) {
                const actionText = e.target.dataset.action;
                const action = actions.find(a => a.text === actionText);
                if (action) {
                    action.action();
                }
                notificationDiv.remove();
            }
        });

        // Fermer automatiquement après 10 secondes
        setTimeout(() => {
            if (notificationDiv.parentNode) {
                notificationDiv.remove();
            }
        }, 10000);
    }
}

// Initialiser la PWA quand le DOM est chargé
document.addEventListener('DOMContentLoaded', () => {
    new EasyStockPWA();
});

// Exposer la classe globalement pour un accès externe
window.EasyStockPWA = EasyStockPWA;
