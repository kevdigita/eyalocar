<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Str;

/**
 * Service NLP Ultra-Intelligent V2.0
 * Compréhension avancée du langage naturel avec variations massives
 */
class NaturalLanguageService
{
    /**
     * Intentions de véhicules ENRICHIES
     */
    private array $vehicleIntents = [
        'rent_vehicle' => [
            'keywords' => [
                // Verbes d'action
                'louer', 'location', 'réserver', 'réservation', 'prendre', 'emprunter',
                // Objets
                'voiture', 'véhicule', 'auto', 'bagnole', 'car', 'caisse',
                // Expressions
                'besoin de', 'cherche', 'veux', 'voudrais', 'aimerais', 'souhaite',
                'intéressé', 'recherche', 'faut', 'il me faut', 'aurais besoin',
            ],
            'patterns' => [
                '/(?:je |j\'|nous )(?:veux|voudrais|souhaite|cherche|ai besoin d[\'e]|recherche|aimerais|faut).*(?:louer|location|voiture|véhicule|auto)/i',
                '/(?:louer|location|réserver).*(?:voiture|véhicule|auto|car)/i',
                '/(?:besoin|cherche|veux|faut).*(?:véhicule|voiture|auto)/i',
                '/(?:intéressé|interesse).*(?:location|louer|véhicule|voiture)/i',
            ],
        ],
        'add_vehicle' => [
            'keywords' => [
                'mettre', 'ajouter', 'proposer', 'mon véhicule', 'ma voiture',
                'propriétaire', 'louer mon', 'mettre en location',
            ],
            'patterns' => [
                '/(?:mettre|ajouter|proposer).*(?:véhicule|voiture).*(?:location|louer)/i',
                '/(?:je suis|suis).*propriétaire/i',
                '/(?:louer|mettre).*(?:mon|ma).*(?:véhicule|voiture)/i',
            ],
        ],
    ];

    /**
     * Catégories de véhicules ULTRA-ENRICHIES
     */
    private array $vehicleCategories = [
        'Berline' => [
            'berline', 'sedan', 'citadine', 'urbaine', 'compact', 'compacte',
            'petite voiture', 'voiture de ville', 'economique', 'simple',
            'classique', 'normale', 'standard', 'confortable',
        ],
        'SUV' => [
            'suv', 'crossover', 'tout terrain', 'spacieux', 'spacieuse',
            'familiale', 'grand', 'grande', 'imposant', 'imposante',
            'robuste', 'confort', 'luxe', 'haut de gamme',
        ],
        '4x4' => [
            '4x4', '4*4', 'quatre quatre', 'tout terrain', 'offroad',
            'bush', 'brousse', 'aventure', 'safari', 'expedition',
            'terrain difficile', 'campagne',
        ],
        'Pick-up' => [
            'pickup', 'pick-up', 'pick up', 'camionnette', 'utilitaire',
            'benne', 'transport', 'marchandise', 'charge', 'travaux',
            'chantier', 'materiel', 'équipement',
        ],
        'Bus/Mini-bus' => [
            'bus', 'minibus', 'mini-bus', 'mini bus', 'coaster',
            'transport', 'groupe', 'plusieurs personnes', 'collectif',
            'équipe', 'famille nombreuse', 'grand groupe', 'passagers',
            '12 places', '15 places', '20 places',
        ],
    ];

    /**
     * Intentions chauffeur ENRICHIES
     */
    private array $driverIntents = [
        'find_driver' => [
            'keywords' => [
                'chauffeur', 'conducteur', 'driver', 'pilote', 'personne pour conduire',
                'quelqu\'un pour conduire', 'cherche chauffeur', 'besoin chauffeur',
                'avec chauffeur', 'conduite',
            ],
            'patterns' => [
                '/(?:je |j\'|nous )(?:veux|voudrais|cherche|ai besoin d[\'e]|aimerais).*chauffeur/i',
                '/(?:besoin|cherche|veux|faut).*(?:chauffeur|conducteur|driver)/i',
                '/(?:avec|avoir).*chauffeur/i',
                '/(?:quelqu\'un|personne).*(?:conduire|conduit)/i',
            ],
        ],
        'become_driver' => [
            'keywords' => [
                'devenir chauffeur', 'être chauffeur', 'chauffeur partenaire',
                'travailler', 'emploi chauffeur', 'job chauffeur', 'postuler',
            ],
            'patterns' => [
                '/(?:devenir|être|travailler comme|travailler en tant que).*chauffeur/i',
                '/(?:je suis|suis|je|devenir).*chauffeur/i',
                '/(?:cherche|recherche).*(?:emploi|travail|job|poste).*chauffeur/i',
            ],
        ],
    ];

    /**
     * Intentions guide touristique ENRICHIES
     */
    private array $guideIntents = [
        'find_guide' => [
            'keywords' => [
                'guide touristique', 'guide', 'visite guidée', 'accompagnateur',
                'cherche guide', 'besoin guide', 'faire visiter', 'faire découvrir',
                'découvrir la ville', 'visiter les sites',
            ],
            'patterns' => [
                '/(?:je |j\'|nous )(?:veux|voudrais|cherche|ai besoin d[\'e]|aimerais).*guide/i',
                '/(?:besoin|cherche|veux|faut).*guide\s*(?:touristique)?/i',
                '/(?:visite|découvrir|visiter).*(?:guidée|avec.*guide|sites?)/i',
            ],
        ],
        'become_guide' => [
            'keywords' => [
                'devenir guide', 'être guide', 'guide partenaire',
                'emploi guide', 'job guide', 'postuler guide',
            ],
            'patterns' => [
                '/(?:devenir|être|travailler comme|travailler en tant que).*guide/i',
                '/(?:cherche|recherche).*(?:emploi|travail|job|poste).*guide/i',
            ],
        ],
    ];

    /**
     * Langues du guide ENRICHIES
     */
    private array $guideLanguages = [
        'fr' => ['français', 'francais', 'french', 'fr'],
        'en' => ['anglais', 'english', 'en'],
        'ar' => ['arabe', 'arabic', 'ar'],
        'es' => ['espagnol', 'spanish', 'es'],
        'zh' => ['chinois', 'chinese', 'mandarin', 'zh'],
    ];

    /**
     * Types de permis ENRICHIS
     */
    private array $licenseTypes = [
        'A' => ['a', 'moto', 'motocyclette', 'scooter', 'deux roues', '2 roues'],
        'B' => ['b', 'voiture', 'auto', 'classique', 'normal', 'leger', 'legere', 'véhicule léger'],
        'C' => ['c', 'poids lourd', 'poids-lourd', 'camion', 'gros véhicule', 'gros camion'],
        'D' => ['d', 'transport', 'passagers', 'bus', 'personnes', 'transport en commun'],
        'E' => ['e', 'remorque', 'attelage', 'semi-remorque'],
        'F' => ['f', 'agricole', 'tracteur', 'engin', 'engin agricole'],
    ];

    /**
     * Intentions générales ULTRA-ENRICHIES
     */
    private array $generalIntents = [
        'greeting' => [
            'keywords' => [
                'bonjour', 'salut', 'hello', 'bonsoir', 'coucou', 'hey', 'hi',
                'yo', 'slt', 'cc', 'bjr', 'bon jour', 'bon soir',
            ],
            'patterns' => [
                '/^(?:bonjour|salut|hello|bonsoir|coucou|hey|hi|yo|slt|cc|bjr)(?:\s|!|$)/i',
            ],
        ],
        'help' => [
            'keywords' => [
                'aide', 'aider', 'help', 'assistance', 'problème', 'soucis',
                'comprends pas', 'comprend pas', 'perdu', 'besoin d\'aide',
            ],
            'patterns' => [
                '/(?:aide|help|assistance|problème|soucis|comprends pas|perdu)/i',
            ],
        ],
        'thanks' => [
            'keywords' => [
                'merci', 'thanks', 'super', 'parfait', 'génial', 'ok',
                'cool', 'top', 'excellent', 'bien', 'nickel',
            ],
            'patterns' => [
                '/^(?:merci|thanks|super|parfait|génial|ok|cool|top|excellent|bien|nickel)(?:\s|!|$)/i',
            ],
        ],
        'agent' => [
            'keywords' => [
                'agent', 'humain', 'personne', 'parler à quelqu\'un', 'conseiller',
                'quelqu\'un', 'assistance', 'contact', 'humaine',
            ],
            'patterns' => [
                '/(?:parler|contacter|avoir).*(?:agent|humain|personne|conseiller|quelqu\'un)/i',
                '/(?:besoin|veux|voudrais).*(?:agent|humain|personne)/i',
            ],
        ],
    ];

    /**
     * Nombres en français ENRICHIS
     */
    private array $frenchNumbers = [
        'un' => 1, 'une' => 1, 'deux' => 2, 'trois' => 3, 'quatre' => 4,
        'cinq' => 5, 'six' => 6, 'sept' => 7, 'huit' => 8, 'neuf' => 9,
        'dix' => 10, 'onze' => 11, 'douze' => 12, 'treize' => 13, 'quatorze' => 14,
        'quinze' => 15, 'seize' => 16, 'vingt' => 20, 'trente' => 30,
        'quarante' => 40, 'cinquante' => 50, 'soixante' => 60,
    ];

    /**
     * Détection d'intention ULTRA-INTELLIGENTE
     */
    public function detectIntent(string $message): array
    {
        $message = strtolower(trim($message));
        $originalMessage = $message;

        // Normaliser le message (enlever ponctuation excessive)
        $message = $this->normalizeMessage($message);

        // 1. Intentions générales (priorité haute)
        foreach ($this->generalIntents as $intent => $config) {
            if ($this->matchesIntent($message, $config)) {
                return [
                    'type' => 'general',
                    'intent' => $intent,
                    'confidence' => 'high',
                    'original_message' => $originalMessage,
                ];
            }
        }

        // 2. Intentions véhicules (avec contexte enrichi)
        foreach ($this->vehicleIntents as $intent => $config) {
            if ($this->matchesIntent($message, $config)) {
                $category = $this->detectVehicleCategory($message);
                $duration = $this->extractDuration($message);
                $budget = $this->extractBudget($message);

                return [
                    'type' => 'vehicle',
                    'intent' => $intent,
                    'category' => $category,
                    'duration' => $duration,
                    'budget' => $budget,
                    'confidence' => 'high',
                    'original_message' => $originalMessage,
                ];
            }
        }

        // 3. Intentions chauffeur
        foreach ($this->driverIntents as $intent => $config) {
            if ($this->matchesIntent($message, $config)) {
                $license = $this->detectLicenseType($message);
                $age = $this->extractAge($message);

                return [
                    'type' => 'driver',
                    'intent' => $intent,
                    'license' => $license,
                    'age' => $age,
                    'confidence' => 'high',
                    'original_message' => $originalMessage,
                ];
            }
        }

        // 3.5 Intentions guide touristique
        foreach ($this->guideIntents as $intent => $config) {
            if ($this->matchesIntent($message, $config)) {
                $language = $this->detectGuideLanguage($message);

                return [
                    'type' => 'guide',
                    'intent' => $intent,
                    'language' => $language,
                    'confidence' => 'high',
                    'original_message' => $originalMessage,
                ];
            }
        }

        // 4. Catégorie seule (confiance moyenne)
        $category = $this->detectVehicleCategory($message);
        if ($category) {
            return [
                'type' => 'vehicle_category',
                'category' => $category,
                'confidence' => 'medium',
                'original_message' => $originalMessage,
            ];
        }

        // 5. Nombre seul
        $number = $this->extractNumber($message);
        if ($number) {
            return [
                'type' => 'number',
                'value' => $number,
                'confidence' => 'high',
                'original_message' => $originalMessage,
            ];
        }

        // 6. Email
        if ($this->isEmail($message)) {
            return [
                'type' => 'email',
                'value' => $message,
                'confidence' => 'high',
                'original_message' => $originalMessage,
            ];
        }

        // 7. Intention inconnue
        return [
            'type' => 'unknown',
            'intent' => null,
            'confidence' => 'low',
            'original_message' => $originalMessage,
            'suggestion' => $this->suggestSimilarIntent($message),
        ];
    }

    /**
     * Normaliser le message
     */
    private function normalizeMessage(string $message): string
    {
        // Enlever ponctuation excessive
        $message = preg_replace('/[!?.,]+/', ' ', $message);
        // Enlever espaces multiples
        $message = preg_replace('/\s+/', ' ', $message);
        return trim($message);
    }

    /**
     * Correspondance d'intention avec score
     */
    private function matchesIntent(string $message, array $config): bool
    {
        $score = 0;
        $threshold = 1; // Nombre minimum de correspondances

        // Vérifier les mots-clés avec scoring
        foreach ($config['keywords'] as $keyword) {
            if (str_contains($message, strtolower($keyword))) {
                $score++;
                if ($score >= $threshold) {
                    return true;
                }
            }
        }

        // Vérifier les patterns regex
        if (isset($config['patterns'])) {
            foreach ($config['patterns'] as $pattern) {
                if (preg_match($pattern, $message)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Détection de catégorie AMÉLIORÉE
     */
    public function detectVehicleCategory(string $message): ?string
    {
        $message = strtolower($message);
        $scores = [];

        foreach ($this->vehicleCategories as $category => $synonyms) {
            $score = 0;
            foreach ($synonyms as $synonym) {
                if (str_contains($message, strtolower($synonym))) {
                    // Score pondéré selon la longueur du synonyme
                    $score += strlen($synonym);
                }
            }
            if ($score > 0) {
                $scores[$category] = $score;
            }
        }

        if (empty($scores)) {
            return null;
        }

        // Retourner la catégorie avec le meilleur score
        arsort($scores);
        return array_key_first($scores);
    }

    /**
     * Détection de permis AMÉLIORÉE
     */
    public function detectLicenseType(string $message): ?string
    {
        $message = strtolower($message);

        // Détection directe "permis X"
        if (preg_match('/permis\s+([a-f])/i', $message, $matches)) {
            return strtoupper($matches[1]);
        }

        // Détection par synonymes
        foreach ($this->licenseTypes as $license => $synonyms) {
            foreach ($synonyms as $synonym) {
                if (str_contains($message, strtolower($synonym))) {
                    return $license;
                }
            }
        }

        return null;
    }

    /**
     * Détection de la langue souhaitée pour le guide
     */
    public function detectGuideLanguage(string $message): ?string
    {
        $message = strtolower($message);

        foreach ($this->guideLanguages as $code => $synonyms) {
            foreach ($synonyms as $synonym) {
                if (str_contains($message, strtolower($synonym))) {
                    return $code;
                }
            }
        }

        return null;
    }

    /**
     * Extraction de nombre AMÉLIORÉE
     */
    public function extractNumber(string $message): ?int
    {
        $message = strtolower($message);

        // Chiffres directs
        if (preg_match('/\b(\d+)\b/', $message, $matches)) {
            return (int)$matches[1];
        }

        // Nombres en français
        foreach ($this->frenchNumbers as $word => $number) {
            if (preg_match('/\b' . preg_quote($word) . '\b/', $message)) {
                return $number;
            }
        }

        return null;
    }

    /**
     * Vérification email
     */
    public function isEmail(string $message): bool
    {
        return filter_var(trim($message), FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Extraction de durée ULTRA-INTELLIGENTE
     */
    public function extractDuration(string $message): ?array
    {
        $message = strtolower($message);

        // "X jours"
        if (preg_match('/(\d+)\s*(?:jour|jours|day|days)/i', $message, $matches)) {
            return ['days' => (int)$matches[1], 'confidence' => 'high'];
        }

        // "une semaine", "deux semaines"
        if (preg_match('/(une?|deux|trois|quatre|cinq|six)\s*semaine/i', $message, $matches)) {
            $weeks = $this->frenchNumbers[$matches[1]] ?? 1;
            return ['days' => $weeks * 7, 'confidence' => 'medium'];
        }

        // "un mois", "X mois"
        if (preg_match('/(une?|deux|trois|quatre|cinq|six)\s*mois/i', $message, $matches)) {
            $months = $this->frenchNumbers[$matches[1]] ?? 1;
            return ['days' => $months * 30, 'confidence' => 'medium'];
        }

        // "environ X jours", "autour de X jours"
        if (preg_match('/(?:environ|autour de|à peu près)\s*(\d+)/i', $message, $matches)) {
            return ['days' => (int)$matches[1], 'confidence' => 'medium'];
        }

        return null;
    }

    /**
     * Extraction de budget ULTRA-INTELLIGENTE
     */
    public function extractBudget(string $message): ?array
    {
        $message = strtolower($message);

        // Montants avec séparateurs variés
        $patterns = [
            '/(\d[\d\s.,]*\d|\d+)\s*(?:fcfa|cfa|f|francs?|franc)/i',
            '/(?:budget|prix|tarif|coût|cout)\s*(?:de|:)?\s*(\d[\d\s.,]*\d|\d+)/i',
            '/(\d[\d\s.,]*\d|\d+)\s*(?:par jour|\/jour|quotidien)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $message, $matches)) {
                $amount = preg_replace('/[\s.,]/', '', $matches[1]);
                return ['amount' => (int)$amount, 'confidence' => 'high'];
            }
        }

        // "autour de X", "environ X"
        if (preg_match('/(?:autour de|environ|à peu près)\s*(\d+)/i', $message, $matches)) {
            return ['amount' => (int)$matches[1], 'confidence' => 'medium'];
        }

        return null;
    }

    /**
     * Extraction d'âge ULTRA-INTELLIGENTE
     */
    public function extractAge(string $message): ?array
    {
        $message = strtolower($message);

        // "X ans"
        if (preg_match('/(\d+)\s*(?:an|ans|année|années)/i', $message, $matches)) {
            return ['age' => (int)$matches[1], 'confidence' => 'high'];
        }

        // "plus de X", "au moins X", "minimum X"
        if (preg_match('/(?:plus de|au moins|minimum|min)\s*(\d+)/i', $message, $matches)) {
            return ['age' => (int)$matches[1], 'confidence' => 'medium'];
        }

        // "expérience de X ans"
        if (preg_match('/expérience.*?(\d+)/i', $message, $matches)) {
            return ['age' => (int)$matches[1] + 18, 'confidence' => 'low'];
        }

        return null;
    }

    /**
     * Réponses contextuelles MASSIVES
     */
    public function generateContextualResponse(array $intent): ?string
    {
        return match($intent['intent'] ?? null) {
            'greeting' => $this->getRandomResponse([
                "Ravi de vous parler ! 😊",
                "Content de vous voir ! 👋",
                "Bonjour à vous ! 🙂",
                "Salut ! Comment ça va ? 😃",
                "Hey ! Prêt à trouver le véhicule parfait ? 🚗",
                "Hello ! Bienvenue chez Eyalocar ! ✨",
            ]),
            'thanks' => $this->getRandomResponse([
                "Avec plaisir ! 😊",
                "De rien ! 👍",
                "Ravi de vous aider ! ✨",
                "À votre service ! 🙂",
                "Pas de soucis ! 😃",
                "Content de pouvoir aider ! 💚",
            ]),
            'help' => "Je suis là pour vous aider ! 🤝\n\nDites-moi ce que vous cherchez :\n• Location de véhicule 🚗\n• Chauffeur professionnel 👨‍✈️\n• Gestion de flotte 📋\n• Prise en charge 🚖\n• Livraison 📦",
            default => null,
        };
    }

    /**
     * Détection confirmation
     */
    public function detectConfirmation(string $message): ?bool
    {
        $message = strtolower(trim($message));

        $yesPatterns = [
            'oui', 'yes', 'ok', 'd\'accord', 'daccord', 'parfait', 'super',
            'exactement', 'correct', 'ouais', 'yep', 'yup', 'affirmatif',
            'bien sûr', 'bien sur', 'évidemment', 'absolument',
        ];

        $noPatterns = [
            'non', 'no', 'pas', 'jamais', 'nope', 'négatif', 'aucun',
            'pas du tout', 'surtout pas',
        ];

        foreach ($yesPatterns as $pattern) {
            if ($message === $pattern || str_starts_with($message, $pattern . ' ')) {
                return true;
            }
        }

        foreach ($noPatterns as $pattern) {
            if ($message === $pattern || str_starts_with($message, $pattern . ' ')) {
                return false;
            }
        }

        return null;
    }

    /**
     * Suggestion d'intention similaire (aide à l'utilisateur)
     */
    private function suggestSimilarIntent(string $message): ?string
    {
        // Si le message contient "voiture" ou "auto" mais pas d'intention claire
        if (str_contains($message, 'voiture') || str_contains($message, 'auto')) {
            return "Cherchez-vous à louer un véhicule ?";
        }

        if (str_contains($message, 'conduire') || str_contains($message, 'drive')) {
            return "Avez-vous besoin d'un chauffeur ?";
        }

        return null;
    }

    /**
     * Helper réponse aléatoire
     */
    private function getRandomResponse(array $responses): string
    {
        return $responses[array_rand($responses)];
    }
}
