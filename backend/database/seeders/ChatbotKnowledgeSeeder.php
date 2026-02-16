<?php

namespace Database\Seeders;

use App\Models\ChatbotKnowledge;
use Illuminate\Database\Seeder;

class ChatbotKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            // ═══════════ GENERAL ═══════════
            [
                'intent' => 'platform.about',
                'category' => 'general',
                'keywords' => ['plateforme', 'rifliving', 'quoi', 'comment', 'fonctionne', 'cest'],
                'question' => 'Comment fonctionne Rifliving ?',
                'answer' => "**Rifliving** est une plateforme immobilière qui connecte les propriétaires, les agents (Semsars), et les clients.\n\n- 🏠 **Propriétaires** publient leurs biens\n- 🤝 **Semsars** accompagnent les transactions\n- 🔍 **Clients** cherchent et réservent des visites\n\nTout se fait directement sur la plateforme !",
                'role_targets' => null,
                'suggested_actions' => [['label' => '🏠 Explorer les annonces', 'url' => '/listings']],
                'priority' => 10,
            ],

            // ═══════════ NAVIGATION ═══════════
            [
                'intent' => 'navigation.dashboard',
                'category' => 'navigation',
                'keywords' => ['tableau', 'bord', 'dashboard', 'accueil', 'page'],
                'question' => 'Comment accéder au tableau de bord ?',
                'answer' => "Pour accéder à votre **tableau de bord**, cliquez sur le menu principal ou accédez-y directement.",
                'role_targets' => null,
                'suggested_actions' => [['label' => '📊 Tableau de bord', 'url' => '/dashboard']],
                'priority' => 8,
            ],

            // ═══════════ LISTINGS ═══════════
            [
                'intent' => 'listing.search',
                'category' => 'listing',
                'keywords' => ['chercher', 'trouver', 'logement', 'appartement', 'maison', 'annonce', 'recherche'],
                'question' => 'Comment chercher un logement ?',
                'answer' => "Pour chercher un logement :\n\n1. Allez dans la section **Annonces**\n2. Utilisez les **filtres** (ville, prix, type)\n3. Cliquez sur une annonce pour voir les détails\n4. Demandez une **visite** si intéressé",
                'role_targets' => ['client'],
                'suggested_actions' => [['label' => '🔍 Voir les annonces', 'url' => '/listings']],
                'priority' => 9,
            ],
            [
                'intent' => 'listing.create',
                'category' => 'listing',
                'keywords' => ['creer', 'publier', 'ajouter', 'annonce', 'nouvelle', 'listing'],
                'question' => 'Comment créer une annonce ?',
                'answer' => "Pour publier une annonce :\n\n1. Allez dans votre **tableau de bord**\n2. Cliquez sur **Nouvelle annonce**\n3. Remplissez les informations (titre, prix, photos, localisation)\n4. Cliquez sur **Publier**\n\nVotre annonce sera visible immédiatement !",
                'role_targets' => ['semsar', 'proprietaire', 'admin'],
                'suggested_actions' => [['label' => '➕ Créer une annonce', 'url' => '/dashboard']],
                'priority' => 9,
            ],
            [
                'intent' => 'listing.manage',
                'category' => 'listing',
                'keywords' => ['gerer', 'modifier', 'supprimer', 'annonce', 'mes', 'annonces'],
                'question' => 'Comment gérer mes annonces ?',
                'answer' => "Pour gérer vos annonces :\n\n1. Allez dans votre **tableau de bord**\n2. Section **Mes annonces**\n3. Vous pouvez **modifier**, **suspendre** ou **supprimer** vos annonces\n\nChaque annonce affiche son statut et ses statistiques.",
                'role_targets' => ['semsar', 'proprietaire', 'admin'],
                'suggested_actions' => [['label' => '📋 Mes annonces', 'url' => '/dashboard']],
                'priority' => 7,
            ],

            // ═══════════ BOOKINGS ═══════════
            [
                'intent' => 'booking.create',
                'category' => 'booking',
                'keywords' => ['visite', 'reserver', 'rendez-vous', 'demander', 'booking', 'reservation'],
                'question' => 'Comment demander une visite ?',
                'answer' => "Pour demander une visite :\n\n1. Trouvez une annonce qui vous intéresse\n2. Cliquez sur **Demander une visite**\n3. Choisissez une **date** et ajoutez un message\n4. Le propriétaire recevra votre demande\n\nVous serez notifié de la confirmation !",
                'role_targets' => ['client'],
                'suggested_actions' => [['label' => '🏠 Voir les annonces', 'url' => '/listings']],
                'priority' => 9,
            ],
            [
                'intent' => 'booking.manage',
                'category' => 'booking',
                'keywords' => ['visite', 'gerer', 'demandes', 'confirmier', 'accepter', 'refuser'],
                'question' => 'Comment gérer les demandes de visite ?',
                'answer' => "Pour gérer les demandes de visite :\n\n1. Allez dans votre **tableau de bord**\n2. Section **Demandes de visite**\n3. Vous pouvez **accepter** ou **refuser** chaque demande\n4. Le client sera notifié automatiquement",
                'role_targets' => ['semsar', 'proprietaire', 'admin'],
                'suggested_actions' => [['label' => '📅 Voir les demandes', 'url' => '/dashboard']],
                'priority' => 8,
            ],
            [
                'intent' => 'booking.status',
                'category' => 'booking',
                'keywords' => ['statut', 'etat', 'visite', 'suivi', 'suivre', 'reservation'],
                'question' => 'Comment suivre le statut de ma visite ?',
                'answer' => "Vous pouvez suivre vos demandes de visite dans votre **tableau de bord**, section **Mes visites**.\n\nLes statuts possibles :\n- ⏳ **En attente** — le propriétaire n'a pas encore répondu\n- ✅ **Confirmée** — la visite est confirmée\n- ❌ **Annulée** — la visite a été annulée",
                'role_targets' => ['client'],
                'suggested_actions' => [['label' => '📋 Mes visites', 'url' => '/dashboard']],
                'priority' => 7,
            ],

            // ═══════════ ACCOUNT ═══════════
            [
                'intent' => 'profile.update',
                'category' => 'account',
                'keywords' => ['profil', 'modifier', 'changer', 'nom', 'email', 'telephone', 'photo'],
                'question' => 'Comment modifier mon profil ?',
                'answer' => "Pour modifier votre profil :\n\n1. Cliquez sur votre **avatar** en haut à droite\n2. Sélectionnez **Mon profil**\n3. Modifiez vos informations\n4. Cliquez sur **Enregistrer**\n\nVous pouvez changer votre nom, photo, email et numéro de téléphone.",
                'role_targets' => null,
                'suggested_actions' => [['label' => '👤 Mon profil', 'url' => '/profile']],
                'priority' => 7,
            ],
            [
                'intent' => 'profile.password',
                'category' => 'account',
                'keywords' => ['mot', 'passe', 'password', 'changer', 'securite', 'mdp'],
                'question' => 'Comment changer mon mot de passe ?',
                'answer' => "Pour changer votre mot de passe :\n\n1. Allez dans **Mon profil**\n2. Section **Sécurité**\n3. Entrez votre ancien mot de passe\n4. Entrez le nouveau mot de passe\n5. Confirmez et **enregistrez**",
                'role_targets' => null,
                'suggested_actions' => [['label' => '🔒 Paramètres', 'url' => '/profile']],
                'priority' => 6,
            ],
            [
                'intent' => 'profile.verify',
                'category' => 'account',
                'keywords' => ['verification', 'verifier', 'identite', 'cin', 'carte', 'document'],
                'question' => 'Comment vérifier mon identité ?',
                'answer' => "Pour vérifier votre identité :\n\n1. Allez dans **Mon profil**\n2. Section **Vérification d'identité**\n3. Téléchargez votre **CIN** (recto/verso)\n4. Attendez la **validation** par l'équipe\n\n✅ Une fois vérifié, vous aurez un badge de confiance !",
                'role_targets' => null,
                'suggested_actions' => [['label' => '📄 Vérifier mon identité', 'url' => '/profile']],
                'priority' => 7,
            ],

            // ═══════════ SUBSCRIPTION ═══════════
            [
                'intent' => 'subscription.info',
                'category' => 'subscription',
                'keywords' => ['abonnement', 'plan', 'premium', 'prix', 'tarif', 'payer', 'formule'],
                'question' => 'Comment fonctionne l\'abonnement ?',
                'answer' => "Rifliving propose plusieurs formules d'abonnement :\n\n- 🆓 **Gratuit** — Fonctionnalités de base\n- ⭐ **Premium** — Annonces prioritaires + statistiques\n- 💎 **Pro** — Toutes les fonctionnalités + support dédié\n\nConsultez la page des **tarifs** pour plus de détails.",
                'role_targets' => ['semsar', 'proprietaire'],
                'suggested_actions' => [['label' => '💳 Voir les tarifs', 'url' => '/pricing']],
                'priority' => 8,
            ],

            // ═══════════ CHAT ═══════════
            [
                'intent' => 'chat.use',
                'category' => 'chat',
                'keywords' => ['message', 'envoyer', 'contacter', 'chat', 'messagerie', 'ecrire', 'discussion'],
                'question' => 'Comment contacter un propriétaire ?',
                'answer' => "Pour contacter un propriétaire ou un agent :\n\n1. Allez sur une **annonce**\n2. Cliquez sur **Contacter** ou **WhatsApp**\n3. Écrivez votre message\n4. L'historique se trouve dans **Messagerie**\n\nVous pouvez aussi utiliser **WhatsApp** pour une réponse rapide !",
                'role_targets' => ['client'],
                'suggested_actions' => [['label' => '💬 Messagerie', 'url' => '/chat']],
                'priority' => 8,
            ],

            // ═══════════ ADMIN ═══════════
            [
                'intent' => 'admin.users',
                'category' => 'admin',
                'keywords' => ['utilisateurs', 'gerer', 'users', 'comptes', 'bloquer', 'supprimer'],
                'question' => 'Comment gérer les utilisateurs ?',
                'answer' => "Pour gérer les utilisateurs :\n\n1. Allez dans le **panneau d'administration**\n2. Section **Utilisateurs**\n3. Vous pouvez voir les profils, vérifier/bloquer des comptes\n4. Gérer les **rôles** (client, semsar, propriétaire)\n\nUtilisez les filtres pour trouver rapidement un utilisateur.",
                'role_targets' => ['admin'],
                'suggested_actions' => [['label' => '👥 Gestion utilisateurs', 'url' => '/admin/users']],
                'priority' => 8,
            ],
            [
                'intent' => 'admin.stats',
                'category' => 'admin',
                'keywords' => ['statistiques', 'stats', 'chiffres', 'performance', 'analytique', 'rapport'],
                'question' => 'Comment voir les statistiques ?',
                'answer' => "Les statistiques sont disponibles dans votre **tableau de bord** :\n\n- 📊 **Vue d'ensemble** — KPIs principaux\n- 👥 **Utilisateurs** — inscriptions, rôles\n- 🏠 **Annonces** — publications, vues\n- 📅 **Visites** — demandes, conversions",
                'role_targets' => ['admin', 'semsar'],
                'suggested_actions' => [['label' => '📊 Dashboard', 'url' => '/dashboard']],
                'priority' => 7,
            ],
            [
                'intent' => 'admin.moderate',
                'category' => 'admin',
                'keywords' => ['moderer', 'moderation', 'annonces', 'valider', 'approuver', 'signalement'],
                'question' => 'Comment modérer les annonces ?',
                'answer' => "Pour modérer les annonces :\n\n1. Allez dans le **panneau d'administration**\n2. Section **Annonces**\n3. Vérifiez les nouvelles annonces\n4. **Approuvez** ou **rejetez** avec un motif\n\nLes annonces signalées apparaissent en priorité.",
                'role_targets' => ['admin'],
                'suggested_actions' => [['label' => '🏠 Modération', 'url' => '/admin/listings']],
                'priority' => 7,
            ],

            // ═══════════ TROUBLESHOOTING ═══════════
            [
                'intent' => 'help.login',
                'category' => 'troubleshooting',
                'keywords' => ['connexion', 'connecter', 'login', 'acces', 'impossible', 'erreur', 'probleme'],
                'question' => 'Je n\'arrive pas à me connecter',
                'answer' => "Si vous avez un problème de connexion :\n\n1. **Vérifiez** votre email et mot de passe\n2. Cliquez sur **Mot de passe oublié** pour le réinitialiser\n3. Videz le **cache** de votre navigateur\n4. Si le problème persiste, contactez le **support**\n\n⚠️ Assurez-vous d'utiliser la bonne adresse email.",
                'role_targets' => null,
                'suggested_actions' => [],
                'priority' => 6,
            ],
            [
                'intent' => 'help.contact',
                'category' => 'troubleshooting',
                'keywords' => ['aide', 'support', 'contacter', 'assistance', 'probleme', 'question', 'help'],
                'question' => 'Comment contacter le support ?',
                'answer' => "Pour contacter le support Rifliving :\n\n- 📧 Envoyez un email à **support@rifliving.com**\n- 💬 Utilisez ce chat pour les questions courantes\n- 📞 Appelez pendant les heures de bureau\n\nNous répondons généralement sous **24 heures** !",
                'role_targets' => null,
                'suggested_actions' => [],
                'priority' => 6,
            ],
            [
                'intent' => 'help.bug',
                'category' => 'troubleshooting',
                'keywords' => ['bug', 'erreur', 'fonctionne', 'pas', 'marche', 'bloque', 'plante'],
                'question' => 'J\'ai trouvé un bug',
                'answer' => "Désolé pour le désagrément ! Pour signaler un bug :\n\n1. Notez le **message d'erreur** exact\n2. Indiquez la page et le **navigateur** utilisé\n3. Contactez le **support** avec ces informations\n\nNotre équipe technique résoudra le problème rapidement.",
                'role_targets' => null,
                'suggested_actions' => [],
                'priority' => 5,
            ],

            // ═══════════ SEMSAR SPECIFIC ═══════════
            [
                'intent' => 'semsar.become',
                'category' => 'semsar',
                'keywords' => ['devenir', 'semsar', 'agent', 'immobilier', 'inscription', 'commission'],
                'question' => 'Comment devenir Semsar ?',
                'answer' => "Pour devenir Semsar sur Rifliving :\n\n1. Inscrivez-vous avec le rôle **Semsar**\n2. Complétez votre **profil** professionnel\n3. Vérifiez votre **identité** (CIN)\n4. Commencez à publier des annonces !\n\nLes Semsars vérifiés bénéficient d'une plus grande visibilité.",
                'role_targets' => null,
                'suggested_actions' => [],
                'priority' => 7,
            ],

            // ═══════════ PROPRIÉTAIRE SPECIFIC ═══════════
            [
                'intent' => 'owner.publish',
                'category' => 'proprietaire',
                'keywords' => ['publier', 'bien', 'immobilier', 'location', 'vente', 'louer', 'vendre'],
                'question' => 'Comment publier mon bien ?',
                'answer' => "Pour publier votre bien immobilier :\n\n1. Connectez-vous à votre **compte propriétaire**\n2. Cliquez sur **Nouvelle annonce**\n3. Ajoutez les détails :\n   - 📸 **Photos** de qualité\n   - 💰 **Prix** et type (vente/location)\n   - 📍 **Localisation** exacte\n   - 🛏️ **Caractéristiques** (chambres, surface)\n4. **Publiez** votre annonce\n\n💡 **Astuce** : des photos de qualité augmentent les visites de 60% !",
                'role_targets' => ['proprietaire'],
                'suggested_actions' => [['label' => '➕ Publier une annonce', 'url' => '/dashboard']],
                'priority' => 9,
            ],
        ];

        foreach ($entries as $entry) {
            ChatbotKnowledge::updateOrCreate(
                ['intent' => $entry['intent']],
                $entry
            );
        }
    }
}
