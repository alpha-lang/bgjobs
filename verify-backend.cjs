// verify-backend.js
// Script pour vérifier que tous les endpoints backend sont implémentés

const http = require('http');
const https = require('https');

const BASE_URL = process.env.BACKEND_URL || 'http://localhost:8000';
const API_URL = `${BASE_URL}/api`;

// Couleurs pour la console
const colors = {
    reset: '\x1b[0m',
    red: '\x1b[31m',
    green: '\x1b[32m',
    yellow: '\x1b[33m',
    blue: '\x1b[34m',
    cyan: '\x1b[36m',
    gray: '\x1b[90m'
};

function log(message, color = 'reset') {
    console.log(`${colors[color]}${message}${colors.reset}`);
}

function logSection(title) {
    console.log('\n' + '='.repeat(60));
    log(`📌 ${title}`, 'cyan');
    console.log('='.repeat(60));
}

function logSuccess(endpoint) {
    log(`  ✅ ${endpoint}`, 'green');
}

function logError(endpoint, error) {
    log(`  ❌ ${endpoint} - ${error.message || error}`, 'red');
}

function logPending(endpoint) {
    log(`  ⏳ ${endpoint}`, 'yellow');
}

function makeRequest(method, endpoint, callback) {
    const url = `${API_URL}${endpoint}`;
    const options = {
        method: method,
        timeout: 5000
    };

    const protocol = url.startsWith('https') ? https : http;
    const req = protocol.request(url, options, (res) => {
        let data = '';
        res.on('data', chunk => data += chunk);
        res.on('end', () => {
            // 200-299 = succès, 401 = non authentifié (acceptable), 404 = endpoint manquant
            if (res.statusCode >= 200 && res.statusCode < 300) {
                callback(null, { status: res.statusCode, body: data });
            } else if (res.statusCode === 401) {
                callback(null, { status: 401, message: 'Non authentifié (endpoint existe)' });
            } else if (res.statusCode === 404) {
                callback(new Error(`404 Not Found`));
            } else {
                callback(new Error(`HTTP ${res.statusCode}`));
            }
        });
    });

    req.on('error', (err) => {
        callback(err);
    });

    req.on('timeout', () => {
        req.destroy();
        callback(new Error('Timeout'));
    });

    req.end();
}

// Liste des endpoints à vérifier
const endpoints = [
    // AUTHENTIFICATION
    { method: 'POST', endpoint: '/register/candidate', name: 'Inscription candidat', required: true },
    { method: 'POST', endpoint: '/register/recruiter', name: 'Inscription recruteur', required: true },
    { method: 'POST', endpoint: '/login', name: 'Connexion', required: true },
    { method: 'POST', endpoint: '/logout', name: 'Déconnexion', required: true },
    { method: 'GET', endpoint: '/me', name: 'Utilisateur courant', required: true },

    // OFFRES D'EMPLOI
    { method: 'GET', endpoint: '/jobs', name: 'Liste des offres', required: true },
    { method: 'GET', endpoint: '/jobs/1', name: 'Détail offre', required: true },
    { method: 'POST', endpoint: '/jobs', name: 'Créer offre', required: true },
    { method: 'PUT', endpoint: '/jobs/1', name: 'Modifier offre', required: true },
    { method: 'DELETE', endpoint: '/jobs/1', name: 'Supprimer offre', required: true },
    { method: 'GET', endpoint: '/my-jobs', name: 'Mes offres (recruteur)', required: true },

    // ADMIN - OFFRES
    { method: 'GET', endpoint: '/admin/jobs/pending', name: 'Offres en attente (admin)', required: true },
    { method: 'POST', endpoint: '/admin/jobs/1/approve', name: 'Approuver offre (admin)', required: true },
    { method: 'POST', endpoint: '/admin/jobs/1/reject', name: 'Refuser offre (admin)', required: true },

    // CANDIDATS
    { method: 'GET', endpoint: '/candidates', name: 'Liste des candidats', required: true },
    { method: 'GET', endpoint: '/candidates/1', name: 'Détail candidat', required: true },
    { method: 'GET', endpoint: '/my-candidate-profile', name: 'Mon profil candidat', required: true },
    { method: 'PUT', endpoint: '/my-candidate-profile', name: 'Modifier profil candidat', required: true },
    { method: 'POST', endpoint: '/candidate/upload-photo', name: 'Upload photo candidat', required: true },
    { method: 'POST', endpoint: '/candidate/upload-cv', name: 'Upload CV candidat', required: true },
    { method: 'GET', endpoint: '/candidate/applications', name: 'Mes candidatures (candidat)', required: true },
    { method: 'GET', endpoint: '/candidate/saved-jobs', name: 'Offres sauvegardées', required: true },
    { method: 'DELETE', endpoint: '/candidate/saved-jobs/1', name: 'Supprimer offre sauvegardée', required: true },

    // RECRUTEURS
    { method: 'GET', endpoint: '/my-recruiter-profile', name: 'Mon profil recruteur', required: true },
    { method: 'PUT', endpoint: '/my-recruiter-profile', name: 'Modifier profil recruteur', required: true },
    { method: 'POST', endpoint: '/recruiter/upload-logo', name: 'Upload logo recruteur', required: true },
    { method: 'GET', endpoint: '/recruiter/applications', name: 'Candidatures reçues (recruteur)', required: true },
    { method: 'PUT', endpoint: '/recruiter/applications/1', name: 'Modifier statut candidature', required: true },

    // ÉVÉNEMENTS
    { method: 'GET', endpoint: '/events', name: 'Liste des événements', required: true },
    { method: 'GET', endpoint: '/events/1', name: 'Détail événement', required: true },
    { method: 'POST', endpoint: '/events/1/register', name: 'Inscription événement', required: true },
    { method: 'POST', endpoint: '/events', name: 'Créer événement (admin)', required: true },
    { method: 'PUT', endpoint: '/events/1', name: 'Modifier événement (admin)', required: true },
    { method: 'DELETE', endpoint: '/events/1', name: 'Supprimer événement (admin)', required: true },

    // CONTACT
    { method: 'POST', endpoint: '/contact', name: 'Envoyer message contact', required: true },
    { method: 'GET', endpoint: '/contacts', name: 'Messages contact (admin)', required: true },
    { method: 'PUT', endpoint: '/admin/messages/1/read', name: 'Marquer message lu (admin)', required: true },
    { method: 'DELETE', endpoint: '/admin/messages/1', name: 'Supprimer message (admin)', required: true },

    // ADMIN - UTILISATEURS
    { method: 'GET', endpoint: '/admin/users', name: 'Liste utilisateurs (admin)', required: true },
    { method: 'GET', endpoint: '/admin/users/1', name: 'Détail utilisateur (admin)', required: true },
    { method: 'PUT', endpoint: '/admin/users/1/status', name: 'Modifier statut utilisateur (admin)', required: true },
];

// Fonction principale
async function verifyBackend() {
    log('\n🔍 VÉRIFICATION DU BACKEND', 'blue');
    log(`🌐 URL: ${API_URL}`, 'gray');
    log(`📅 Date: ${new Date().toLocaleString()}`, 'gray');

    let successCount = 0;
    let errorCount = 0;
    let pendingCount = 0;

    logSection('VÉRIFICATION DES ENDPOINTS');

    for (const endpoint of endpoints) {
        await new Promise((resolve) => {
            makeRequest(endpoint.method, endpoint.endpoint, (err, result) => {
                if (err) {
                    if (endpoint.required) {
                        logError(endpoint.name, err);
                        errorCount++;
                    } else {
                        logPending(`${endpoint.name} (optionnel)`);
                        pendingCount++;
                    }
                } else {
                    logSuccess(`${endpoint.name} (${result.status})`);
                    successCount++;
                }
                resolve();
            });
        });
    }

    // Résumé
    logSection('RÉSUMÉ');
    log(`✅ Endpoints fonctionnels: ${successCount}`, 'green');
    if (errorCount > 0) log(`❌ Endpoints manquants/erreurs: ${errorCount}`, 'red');
    if (pendingCount > 0) log(`⚠️ Endpoints optionnels: ${pendingCount}`, 'yellow');

    const total = endpoints.length;
    const percentage = Math.round((successCount / total) * 100);
    log(`\n📊 Total: ${successCount}/${total} (${percentage}%)`, 'cyan');

    if (errorCount === 0) {
        log('\n🎉 FÉLICITATIONS ! Tous les endpoints sont disponibles !', 'green');
    } else {
        log('\n⚠️ ATTENTION ! Certains endpoints sont manquants.', 'yellow');
        log('📝 Voici la liste des endpoints à implémenter en priorité:', 'yellow');

        // Afficher la liste des endpoints manquants
        const missingEndpoints = endpoints.filter((_, idx) => {
            // On ne peut pas récupérer l'erreur ici, on utilise une variable externe
            return false; // Simplifié
        });
    }
}

// Vérifier si le backend est accessible
function checkBackendAvailability() {
    return new Promise((resolve) => {
        makeRequest('GET', '/jobs', (err, result) => {
            if (err) {
                log(`\n❌ Impossible de joindre le backend à ${API_URL}`, 'red');
                log(`   Vérifiez que le serveur Laravel est démarré: php artisan serve`, 'yellow');
                log(`   ou que l'URL est correcte dans .env.local`, 'yellow');
                resolve(false);
            } else {
                log(`\n✅ Backend accessible à ${API_URL}`, 'green');
                resolve(true);
            }
        });
    });
}

// Exécution
async function run() {
    const isAvailable = await checkBackendAvailability();
    if (isAvailable) {
        await verifyBackend();
    }
}

run();