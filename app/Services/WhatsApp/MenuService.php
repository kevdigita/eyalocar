<?php

namespace App\Services\WhatsApp;

use App\Models\User;

/**
 * MenuService Ultra-Varié
 * Respecte strictement le workflow Eyalocar
 */
class MenuService
{
    public function __construct(
        private MessageVariationService $variationService
    ) {}

    /**
     * Message de bienvenue avec variations MASSIVES
     */
    public function getWelcomeMessage(?User $user = null): string
    {
        $userName = null;
        $isReturning = false;

        if ($user && $user->firstname !== 'Client') {
            $userName = $user->firstname;
            $isReturning = true;
        } elseif ($user) {
            $isReturning = true;
        }

        $welcome = $this->variationService->getWelcomeMessage($userName, $isReturning);

        return $welcome . "\n\n" . $this->getMainMenuOptions();
    }

    /**
     * Options menu principal ULTRA-VARIÉES
     */
    private function getMainMenuOptions(): string
    {
        // 10+ variations d'emojis
        $vehicleEmojis = ['🚗', '🚙', '🚕', '🚐', '🚎', '🛻'];
        $driverEmojis = ['👨‍✈️', '👤', '🧑‍✈️', '🚘', '👨‍💼'];
        $fleetEmojis = ['📋', '📊', '🗂️', '📁', '📈'];
        $pickupEmojis = ['🚖', '🚕', '📍', '🗺️', '✈️'];
        $deliveryEmojis = ['📦', '🚚', '🎁', '📮', '🚛'];
        $guideEmojis = ['🧭', '🗺️', '🏛️', '🙋', '🎒'];

        $vehicleEmoji = $this->randomChoice($vehicleEmojis);
        $driverEmoji = $this->randomChoice($driverEmojis);
        $fleetEmoji = $this->randomChoice($fleetEmojis);
        $pickupEmoji = $this->randomChoice($pickupEmojis);
        $deliveryEmoji = $this->randomChoice($deliveryEmojis);
        $guideEmoji = $this->randomChoice($guideEmojis);

        // Variations de textes (20+)
        $templates = [
            "1️⃣ {vehicle} Véhicules\n2️⃣ {driver} Chauffeur\n3️⃣ {fleet} Gestion de flotte\n4️⃣ {pickup} Prise en charge\n5️⃣ {delivery} Livraison\n6️⃣ {guide} Guide touristique",
            "1️⃣ {vehicle} Location véhicules\n2️⃣ {driver} Service chauffeur\n3️⃣ {fleet} Flotte entreprise\n4️⃣ {pickup} Transport aéroport\n5️⃣ {delivery} Livraisons\n6️⃣ {guide} Guide touristique",
            "1️⃣ {vehicle} Louer un véhicule\n2️⃣ {driver} Trouver un chauffeur\n3️⃣ {fleet} Gérer ma flotte\n4️⃣ {pickup} Prise en charge\n5️⃣ {delivery} Service livraison\n6️⃣ {guide} Guide touristique",
        ];

        $template = $this->randomChoice($templates);

        return str_replace(
            ['{vehicle}', '{driver}', '{fleet}', '{pickup}', '{delivery}', '{guide}'],
            [$vehicleEmoji, $driverEmoji, $fleetEmoji, $pickupEmoji, $deliveryEmoji, $guideEmoji],
            $template
        ) . "\n\n0️⃣ Parler à un agent humain";
    }

    /**
     * Menu principal avec MEGA variations
     */
    public function getMainMenu(): string
    {
        $headers = [
            'Menu principal 📋',
            'Menu 📋',
            'Nos services 📋',
            'Services disponibles 📋',
            'Que puis-je faire pour vous ? 📋',
            'Comment vous aider ? 📋',
        ];

        $questions = [
            'Que souhaitez-vous faire ?',
            'Comment puis-je vous aider ?',
            'Faites votre choix :',
            'Choisissez une option :',
            'Qu\'est-ce qui vous intéresse ?',
            'Dites-moi :',
            'Que recherchez-vous ?',
            'Besoin de quoi ?',
        ];

        return $this->randomChoice($headers) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . $this->getMainMenuOptions();
    }

    /**
     * Menu VÉHICULES avec variations
     */
    public function getVehicleMenu(): string
    {
        $headers = [
            '🚗 *LOCATION DE VÉHICULES*',
            '🚙 *LOUER UN VÉHICULE*',
            '🚕 *NOS VÉHICULES*',
            '🚐 *SERVICE LOCATION AUTO*',
        ];

        $questions = [
            'Que souhaitez-vous faire ?',
            'Comment puis-je vous aider ?',
            'Faites votre choix :',
            'Choisissez :',
        ];

        $options = [
            "1️⃣ Réserver un véhicule\n2️⃣ Mettre mon véhicule en location",
            "1️⃣ Louer un véhicule\n2️⃣ Ajouter mon véhicule",
            "1️⃣ Je veux louer\n2️⃣ Je veux louer mon véhicule",
        ];

        return $this->randomChoice($headers) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . $this->randomChoice($options) . "\n\n"
            . "9️⃣ Retour au menu principal\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * CATÉGORIES véhicules avec variations
     */
    public function getVehicleCategories(): string
    {
        $intros = [
            'Excellent choix ! 🎉',
            'Parfait ! ✨',
            'Super ! 👍',
            'Très bon choix ! 🎉',
            'Génial ! 😃',
            'Top ! 👌',
            'Impeccable ! ✅',
        ];

        $questions = [
            'Quelle catégorie vous intéresse ?',
            'Quel type de véhicule cherchez-vous ?',
            'Quelle catégorie préférez-vous ?',
            'Que recherchez-vous ?',
            'Quel véhicule vous faut-il ?',
            'Type de véhicule souhaité ?',
        ];

        return $this->randomChoice($intros) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . "1️⃣ Berline (confort urbain)\n"
            . "2️⃣ SUV (espace et polyvalence)\n"
            . "3️⃣ 4x4 (tout-terrain)\n"
            . "4️⃣ Pick-up (transport de marchandises)\n"
            . "5️⃣ Bus/Mini-bus (groupes)\n\n"
            . "9️⃣ Retour\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * Menu CHAUFFEUR avec variations
     */
    public function getDriverMenu(): string
    {
        $headers = [
            '👨‍✈️ *SERVICE CHAUFFEUR*',
            '🧑‍✈️ *CHAUFFEUR PROFESSIONNEL*',
            '👤 *NOS CHAUFFEURS*',
            '🚘 *TROUVER UN CHAUFFEUR*',
        ];

        $questions = [
            'Comment puis-je vous aider ?',
            'Que souhaitez-vous faire ?',
            'Faites votre choix :',
            'Choisissez :',
        ];

        $options = [
            "1️⃣ Demander un chauffeur\n2️⃣ Devenir chauffeur partenaire",
            "1️⃣ Trouver un chauffeur\n2️⃣ Ajouter un chauffeur",
            "1️⃣ Je cherche un chauffeur\n2️⃣ Je veux être chauffeur",
        ];

        return $this->randomChoice($headers) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . $this->randomChoice($options) . "\n\n"
            . "9️⃣ Retour au menu principal\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * TYPES DE PERMIS avec variations
     */
    public function getDriverLicenseTypes(): string
    {
        $intros = [
            'D\'accord ! 👍',
            'Très bien ! ✅',
            'Ok ! 👌',
            'Parfait ! ✨',
            'Super ! 😃',
            'Compris ! 👍',
        ];

        $questions = [
            'Quel type de permis est requis ?',
            'Quel permis cherchez-vous ?',
            'Type de permis souhaité ?',
            'Permis du chauffeur ?',
            'Quel permis doit-il avoir ?',
        ];

        return $this->randomChoice($intros) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . "1️⃣ Permis A (moto)\n"
            . "2️⃣ Permis B (voiture légère)\n"
            . "3️⃣ Permis C (poids lourds)\n"
            . "4️⃣ Permis D (transport de personnes)\n"
            . "5️⃣ Permis E (avec remorque)\n"
            . "6️⃣ Permis F (engins agricoles)\n\n"
            . "9️⃣ Retour\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * Menu GUIDE TOURISTIQUE avec variations
     */
    public function getGuideMenu(): string
    {
        $headers = [
            '🧭 *GUIDE TOURISTIQUE*',
            '🗺️ *NOS GUIDES*',
            '🏛️ *SERVICE GUIDE*',
            '🎒 *TROUVER UN GUIDE*',
        ];

        $questions = [
            'Comment puis-je vous aider ?',
            'Que souhaitez-vous faire ?',
            'Faites votre choix :',
            'Choisissez :',
        ];

        $options = [
            "1️⃣ Demander un guide\n2️⃣ Devenir guide partenaire",
            "1️⃣ Trouver un guide\n2️⃣ Ajouter un guide",
            "1️⃣ Je cherche un guide\n2️⃣ Je veux être guide",
        ];

        return $this->randomChoice($headers) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . $this->randomChoice($options) . "\n\n"
            . "9️⃣ Retour au menu principal\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * LANGUES DU GUIDE avec variations
     */
    public function getGuideLanguageTypes(): string
    {
        $intros = [
            'D\'accord ! 👍',
            'Très bien ! ✅',
            'Ok ! 👌',
            'Parfait ! ✨',
            'Super ! 😃',
        ];

        $questions = [
            'Quelle langue le guide doit-il parler ?',
            'Langue souhaitée pour le guide ?',
            'Dans quelle langue voulez-vous être guidé ?',
        ];

        return $this->randomChoice($intros) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . "1️⃣ Français\n"
            . "2️⃣ Anglais\n"
            . "3️⃣ Arabe\n"
            . "4️⃣ Espagnol\n"
            . "5️⃣ Chinois\n"
            . "6️⃣ Autre langue\n\n"
            . "9️⃣ Retour\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * Menu GESTION DE FLOTTE
     */
    public function getFleetMenu(): string
    {
        $headers = [
            "📋 *GESTION DE FLOTTE*",
            "📊 *GESTION DE FLOTTE*",
            "🗂️ *GESTION DE FLOTTE*",
        ];

        $intros = [
            "Service dédié aux entreprises !",
            "Pour les professionnels !",
            "Service entreprise !",
        ];

        $questions = [
            "Que souhaitez-vous ?",
            "Comment vous aider ?",
            "Faites votre choix :",
        ];

        return $this->randomChoice($headers) . "\n\n"
            . $this->randomChoice($intros) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . "1️⃣ Rappel assurance / visite technique\n"
            . "2️⃣ Renouvellement des pièces\n\n"
            . "9️⃣ Retour au menu principal\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * Menu PRISE EN CHARGE
     */
    public function getPickupMenu(): string
    {
        $headers = [
            "🚖 *SERVICE DE PRISE EN CHARGE*",
            "🚕 *PRISE EN CHARGE*",
            "📍 *TRANSPORT*",
        ];

        $questions = [
            "Où souhaitez-vous être pris en charge ?",
            "Lieu de prise en charge ?",
            "D'où partez-vous ?",
        ];

        return $this->randomChoice($headers) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . "1️⃣ Aéroport ✈️\n"
            . "2️⃣ Autre lieu 📍\n\n"
            . "9️⃣ Retour au menu principal\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * TYPE DE CLIENT
     */
    public function getClientTypeMenu(): string
    {
        $intros = [
            'Très bien ! 😊',
            'Ok ! 👍',
            'Parfait ! ✨',
            'Compris ! 👌',
        ];

        $questions = [
            'Vous êtes :',
            'Type de client :',
            'Vous représentez :',
        ];

        return $this->randomChoice($intros) . "\n\n"
            . $this->randomChoice($questions) . "\n\n"
            . "1️⃣ Particulier\n"
            . "2️⃣ Entreprise\n\n"
            . "9️⃣ Retour\n"
            . "0️⃣ Parler à un agent";
    }

    /**
     * Redirection externe VARIÉE
     */
   public function getExternalLinkMessage(string $service, string $path = ''): string
{
    $url = rtrim(config('app.url'), '/');
    $fullUrl = $path ? "{$url}/{$path}" : $url;

    $intros = [
        'Merci de votre intérêt ! 😊',
        'Super ! 👍',
        'Excellent choix ! ✨',
        'Parfait ! 🎉',
        'Génial ! 😃',
        'Top ! 👌',
    ];

    $instructions = [
        "Pour {$service}, rendez-vous sur notre plateforme :",
        "Pour {$service}, visitez notre site web :",
        "Pour {$service}, je vous invite sur notre plateforme :",
        "Pour {$service}, continuez sur notre site :",
    ];

    $endings = [
        "Vous y trouverez tous les détails.",
        "Toutes les infos y sont disponibles.",
        "Tout est expliqué sur le site.",
    ];

    return $this->randomChoice($intros) . "\n\n"
        . $this->randomChoice($instructions) . "\n\n"
        . "🔗 *{$fullUrl}*\n\n"
        . $this->randomChoice($endings) . "\n\n"
        . "Besoin d'aide ? Tapez :\n"
        . "• 9 pour le menu principal\n"
        . "• 0 pour un agent";
}
    /**
     * Confirmation demande ULTRA-VARIÉE
     */
    public function getRequestConfirmation(string $serviceType, ?User $user = null): string
    {
        $userName = ($user && $user->firstname !== 'Client') ? $user->firstname : null;
        return $this->variationService->getRequestConfirmation($serviceType, $userName);
    }

    /**
     * Message agent VARIÉ
     */
    public function getAgentRequestMessage(?User $user = null): string
    {
        $name = ($user && $user->firstname !== 'Client') ? " *{$user->firstname}*" : '';

        $messages = [
            [
                'intro' => "👤 *Bien sûr{$name} !*",
                'message' => 'Un agent va vous contacter très bientôt.',
                'thanks' => 'Merci de votre patience !',
            ],
            [
                'intro' => "👤 *Pas de problème{$name} !*",
                'message' => 'Je transfert votre demande à un agent.',
                'thanks' => 'Un instant svp !',
            ],
            [
                'intro' => "👤 *D\'accord{$name} !*",
                'message' => 'Un de nos conseillers va vous répondre rapidement.',
                'thanks' => 'Merci de patienter !',
            ],
            [
                'intro' => "👤 *Ok{$name} !*",
                'message' => 'Je vous mets en contact avec un agent.',
                'thanks' => 'Quelques instants svp !',
            ],
        ];

        $msg = $this->randomChoice($messages);

        return "{$msg['intro']}\n\n"
            . "{$msg['message']} ⏱️\n\n"
            . "Votre demande est prioritaire.\n\n"
            . "{$msg['thanks']} 😊";
    }

    /**
     * Demande EMAIL variée
     */
    public function getEmailRequest(?User $user = null): string
    {
        $userName = ($user && $user->firstname !== 'Client') ? $user->firstname : null;
        return $this->variationService->getEmailRequest($userName);
    }

    /**
     * Message d'ERREUR varié
     */
    public function getErrorMessage(): string
    {
        return $this->variationService->getErrorMessage();
    }

    /**
     * Messages de VALIDATION variés
     */
    public function getValidationMessage(string $dataType): string
    {
        $messages = [
            'days' => [
                'Parfait ! 👍 Combien de jours souhaitez-vous louer ?',
                'Super ! 📅 Durée de location souhaitée ?',
                'Ok ! ⏰ Pour combien de jours ?',
                'Très bien ! 📆 Combien de temps ?',
                'Génial ! 📅 Nombre de jours ?',
                'Top ! ⏰ Durée souhaitée ?',
            ],
            'budget' => [
                'Super ! 💰 Votre budget max par jour (FCFA) ?',
                'Ok ! 💵 Budget maximum par jour ?',
                'Parfait ! 💳 Quel est votre budget/jour ?',
                'Très bien ! 💰 Budget quotidien max ?',
                'Génial ! 💵 Combien par jour maximum ?',
                'Top ! 💳 Budget max quotidien ?',
            ],
            'age' => [
                'Très bien ! 👤 Âge minimum du chauffeur ?',
                'Ok ! 🧑 Âge souhaité pour le chauffeur ?',
                'Parfait ! 👨‍✈️ Âge minimum requis ?',
                'Super ! 👤 Âge min pour le chauffeur ?',
                'Génial ! 🧑 Quel âge minimum ?',
            ],
            // Ajouter dans le tableau $messages :
'year' => [
    'Ok ! 📅 Année minimum du véhicule souhaité ?',
    'Parfait ! 🚗 À partir de quelle année souhaitez-vous le véhicule ?',
    'Super ! 🗓️ Année de fabrication minimum acceptable ?',
    'Très bien ! 🚙 Année minimale du véhicule ?',
    'Génial ! 📆 Quelle année minimum pour le véhicule ?',
],
            'destination' => [
                'Super ! 🧭 Dans quel pays/ville souhaitez-vous un guide ?',
                'Ok ! 🗺️ Quelle est votre destination ?',
                'Parfait ! 📍 Pays et ville souhaités ?',
                'Très bien ! 🏛️ Où voulez-vous être guidé ?',
            ],


        ];

        if (!isset($messages[$dataType])) {
            return '';
        }

        $examples = [
            'days' => ['3', '5', '7', '10'],
            'budget' => ['25000', '30000', '35000'],
            'age' => ['25', '30', '35'],
            'year' => [
    (string)(now()->year - 3),
    (string)(now()->year - 5),
    (string)(now()->year - 7),
],
            'destination' => ['Bénin, Cotonou', 'Sénégal, Dakar', 'Côte d\'Ivoire, Abidjan'],
        ];

        return $this->randomChoice($messages[$dataType]) . "\n\nExemple : "
            . $this->randomChoice($examples[$dataType]);
    }

    /**
     * Confirmation email
     */
    public function getEmailConfirmationMessage(string $email, string $name = ''): string
    {
        $thanks = $this->variationService->getThanks($name);

        $continues = [
            'Continuons...',
            'Passons à la suite...',
            'On continue...',
            'La suite...',
        ];

        return "{$thanks}\n\n"
            . "Email *{$email}* enregistré. ✅\n\n"
            . $this->randomChoice($continues) . " 😊";
    }

    /**
     * Messages identifiants (INCHANGÉS)
     */
    public function getWelcomeCredentialsMessage(array $credentials, string $name = ''): string
    {
        $greeting = $name ? " *{$name}*" : '';
        $appUrl = config('app.url');

        return "🎉 *Bienvenue{$greeting} !*\n\n"
            . "Votre compte Eyalocar a été créé ! ✅\n\n"
            . "━━━━━━━━━━━━━━━━━━\n"
            . "🔐 *VOS IDENTIFIANTS*\n"
            . "━━━━━━━━━━━━━━━━━━\n\n"
            . "📧 Email : *{$credentials['email']}*\n"
            . "🔑 Mot de passe : *{$credentials['password']}*\n\n"
            . "━━━━━━━━━━━━━━━━━━\n\n"
            . "🌐 Connectez-vous :\n"
            . "{$appUrl}login\n\n"
            . "⚠️ *IMPORTANT* :\n"
            . "• Gardez ces identifiants précieusement\n"
            . "• Changez votre mot de passe après connexion\n"
            . "• Ne les partagez jamais\n\n"
            . "💡 Vous pouvez maintenant :\n"
            . "• Consulter vos demandes\n"
            . "• Gérer vos réservations\n"
            . "• Modifier votre profil\n\n"
            . "Besoin d'aide ? Tapez 0.";
    }

    public function getUpdatedCredentialsMessage(array $credentials, string $name = ''): string
    {
        $greeting = $name ? " *{$name}*" : '';
        $appUrl = config('app.url');

        return "✅ *Parfait{$greeting} !*\n\n"
            . "Compte mis à jour avec succès.\n\n"
            . "━━━━━━━━━━━━━━━━━━\n"
            . "🔐 *NOUVEAUX IDENTIFIANTS*\n"
            . "━━━━━━━━━━━━━━━━━━\n\n"
            . "📧 mail : *{$credentials['email']}*\n"
            . "🔑 Mot de passe : *{$credentials['password']}*\n\n"
            . "━━━━━━━━━━━━━━━━━━\n\n"
            . "🌐 Connexion :\n"
            . "{$appUrl}login\n\n"
            . "⚠️ Conservez ces infos !\n\n"
            . "On continue... 😊";
    }

    /**
     * Helper choix aléatoire
     */
 private function randomChoice(array $options)
{
    return $options[array_rand($options)];
}

}
