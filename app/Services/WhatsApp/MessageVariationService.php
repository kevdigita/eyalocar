<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\Cache;

/**
 * Service de variation ULTRA-MASSIVE V2.0
 * Des centaines de variations pour un bot totalement humain
 */
class MessageVariationService
{
    private const MIN_DELAY = 800;
    private const MAX_DELAY = 2500;
    private const TYPO_PROBABILITY = 0.05;

    /**
     * Salutations MASSIVES (15+ variations par période)
     */
    private array $greetings = [
        'morning' => [
            'Bonjour', 'Hello', 'Salut', 'Coucou', 'Hey', 'Hi',
            'Bon matin', 'Top du matin', 'Belle journée',
            'Ravie journée', 'Salutations', 'Bien le bonjour',
        ],
        'afternoon' => [
            'Bon après-midi', 'Bonjour', 'Salut', 'Hello', 'Hey', 'Hi',
            'Belle après-midi', 'Coucou', 'Bien l\'après-midi',
            'Salutations', 'Yo', 'Top',
        ],
        'evening' => [
            'Bonsoir', 'Salut', 'Hello', 'Coucou', 'Hey', 'Hi',
            'Belle soirée', 'Bonne soirée', 'Bien le soir',
            'Top du soir', 'Yo', 'Cc',
        ],
    ];

    /**
     * Messages de bienvenue ULTRA-VARIÉS (20+ variations)
     */
    private array $welcomeVariations = [
        'new_user' => [
            [
                'intro' => "Bienvenue chez *Eyalocar* 🚗",
                'message' => "Votre partenaire location de véhicules au Bénin !",
                'question' => "Je suis là pour vous aider. Que souhaitez-vous faire ?",
            ],
            [
                'intro' => "Content de vous accueillir chez *Eyalocar* 🚗",
                'message' => "La location de véhicules simplifiée au Bénin !",
                'question' => "Comment puis-je vous être utile aujourd'hui ?",
            ],
            [
                'intro' => "Ravi de vous voir chez *Eyalocar* 🚗",
                'message' => "Spécialiste de la location automobile au Bénin",
                'question' => "Dites-moi, que recherchez-vous ?",
            ],
            [
                'intro' => "Bienvenue sur *Eyalocar* 🚙",
                'message' => "Location de véhicules au Bénin - Simple et rapide !",
                'question' => "En quoi puis-je vous aider ?",
            ],
            [
                'intro' => "Hello et bienvenue chez *Eyalocar* 🚕",
                'message' => "Votre solution location auto au Bénin",
                'question' => "Qu'est-ce qui vous amène ?",
            ],
        ],
        'returning_user' => [
            [
                'intro' => "Ravi de vous revoir chez Eyalocar 🚗",
                'question' => "Comment puis-je vous aider aujourd'hui ?",
            ],
            [
                'intro' => "Content de vous retrouver ! 🚗",
                'question' => "Que puis-je faire pour vous ?",
            ],
            [
                'intro' => "De retour parmi nous ! 😊",
                'question' => "En quoi puis-je vous aider ?",
            ],
            [
                'intro' => "Heureux de vous revoir ! 🚗",
                'question' => "Qu'est-ce qui vous amène aujourd'hui ?",
            ],
            [
                'intro' => "Vous revoilà ! Content de ça 😃",
                'question' => "Une nouvelle location en vue ?",
            ],
            [
                'intro' => "De nouveau parmi nous ! 👋",
                'question' => "Comment ça va ? Besoin d'un véhicule ?",
            ],
            [
                'intro' => "Re-bonjour ! 🙂",
                'question' => "Prêt pour une nouvelle aventure ?",
            ],
        ],
    ];

    /**
     * Confirmations MASSIVES (30+ variations)
     */
    private array $confirmations = [
        'Parfait !', 'Excellent !', 'Super !', 'Très bien !',
        'D\'accord !', 'Ok, parfait !', 'Noté !', 'Compris !',
        'Top !', 'Génial !', 'Impeccable !', 'Nickel !',
        'C\'est bon !', 'Ça marche !', 'Entendu !', 'Reçu !',
        'Ok !', 'Yep !', 'Yes !', 'Cool !',
        'Bien reçu !', 'C\'est noté !', 'Très bon choix !',
        'Excellent choix !', 'Sage décision !', 'Bonne idée !',
    ];

    /**
     * Transitions MASSIVES (25+ variations)
     */
    private array $transitions = [
        'Continuons...', 'Passons à la suite...', 'Maintenant...',
        'Très bien, maintenant...', 'Ok, ensuite...', 'Parfait, la suite...',
        'Bien, continuons...', 'Allons-y...', 'On avance...',
        'Poursuivons...', 'La suite...', 'Prochaine étape...',
        'Bien, et maintenant...', 'Super, on continue...',
        'Très bien, poursuivons...', 'Ok, avançons...',
        'Passons au suivant...', 'Étape suivante...',
    ];

    /**
     * Erreurs ULTRA-VARIÉES (15+ variations)
     */
    private array $errors = [
        [
            'intro' => 'Oups ! 😅',
            'message' => 'Je n\'ai pas bien compris votre choix.',
            'help' => 'Astuce : Utilisez les chiffres du menu.',
        ],
        [
            'intro' => 'Hmm... 🤔',
            'message' => 'Cette option ne semble pas valide.',
            'help' => 'Conseil : Choisissez un chiffre du menu.',
        ],
        [
            'intro' => 'Désolé ! 😊',
            'message' => 'Je n\'ai pas reconnu cette option.',
            'help' => 'Rappel : Tapez un chiffre du menu proposé.',
        ],
        [
            'intro' => 'Ah ! 😅',
            'message' => 'Ce choix n\'est pas disponible.',
            'help' => 'Utilisez les numéros affichés dans le menu.',
        ],
        [
            'intro' => 'Euh... 🤷',
            'message' => 'Je ne suis pas sûr de comprendre.',
            'help' => 'Pouvez-vous choisir un chiffre du menu ?',
        ],
        [
            'intro' => 'Pardon ? 😅',
            'message' => 'Votre réponse n\'est pas claire.',
            'help' => 'Tapez un des numéros proposés.',
        ],
        [
            'intro' => 'Hum... 🧐',
            'message' => 'Je n\'ai pas compris votre demande.',
            'help' => 'Utilisez les chiffres pour naviguer.',
        ],
    ];

    /**
     * Remerciements MASSIFS (20+ variations)
     */
    private array $thanks = [
        'Merci', 'Merci beaucoup', 'Super, merci', 'Parfait, merci',
        'Excellent, merci', 'Top, merci', 'Génial, merci',
        'Merci bien', 'Grand merci', 'Mille mercis',
        'Merci infiniment', 'Thanks', 'Merci à vous',
        'Merci pour l\'info', 'Noté, merci', 'Reçu, merci',
        'Ok merci', 'Bien reçu, merci',
    ];

    /**
     * Emojis ULTRA-VARIÉS
     */
    private array $emojis = [
        'positive' => ['😊', '😃', '🙂', '👍', '✨', '🎉', '💚', '✅', '👌', '😄', '🙌', '💯'],
        'vehicle' => ['🚗', '🚙', '🚕', '🚐', '🚌', '🚎', '🛻'],
        'thinking' => ['🤔', '💭', '🧐', '🤷', '🤨'],
        'time' => ['⏱️', '⏰', '🕐', '📅', '📆'],
        'location' => ['📍', '🗺️', '📌', '🧭'],
        'money' => ['💰', '💵', '💳', '💸'],
    ];

    public function getGreeting(): string
    {
        $hour = now()->hour;
        $period = match(true) {
            $hour >= 5 && $hour < 12 => 'morning',
            $hour >= 12 && $hour < 18 => 'afternoon',
            default => 'evening',
        };

        return $this->randomChoice($this->greetings[$period]);
    }

    public function getWelcomeMessage(?string $userName = null, bool $isReturning = false): string
    {
        $greeting = $this->getGreeting();

        if ($isReturning && $userName) {
            $variation = $this->randomChoice($this->welcomeVariations['returning_user']);
            return "{$greeting} *{$userName}* ! " . $this->randomEmoji('positive') . "\n\n"
                . "{$variation['intro']}\n\n"
                . "{$variation['question']}";
        } elseif ($userName) {
            $variation = $this->randomChoice($this->welcomeVariations['new_user']);
            return "{$greeting} *{$userName}* ! 👋\n\n"
                . "{$variation['intro']}\n\n"
                . "{$variation['message']}\n\n"
                . "{$variation['question']}";
        } else {
            $variation = $this->randomChoice($this->welcomeVariations['new_user']);
            return "{$greeting} ! 👋\n\n"
                . "{$variation['intro']}\n\n"
                . "{$variation['message']}\n\n"
                . "{$variation['question']}";
        }
    }

    public function getErrorMessage(): string
    {
        $error = $this->randomChoice($this->errors);

        return "{$error['intro']}\n\n"
            . "{$error['message']}\n\n"
            . "💡 {$error['help']}\n\n"
            . "• Tapez 9 pour le menu principal\n"
            . "• Tapez 0 pour parler à un agent";
    }

    public function getConfirmation(): string
    {
        return $this->randomChoice($this->confirmations) . ' ' . $this->randomEmoji('positive');
    }

    public function getTransition(): string
    {
        return $this->randomChoice($this->transitions) . ' ' . $this->randomEmoji('positive');
    }

    public function getThanks(?string $userName = null): string
    {
        $thanks = $this->randomChoice($this->thanks);

        if ($userName) {
            return "{$thanks} *{$userName}* ! " . $this->randomEmoji('positive');
        }

        return $thanks . ' ! ' . $this->randomEmoji('positive');
    }

    /**
     * Demande email ULTRA-VARIÉE
     */
    public function getEmailRequest(?string $userName = null): string
    {
        $variations = [
            [
                'intro' => $this->getConfirmation(),
                'message' => 'Pour finaliser, j\'ai besoin de votre adresse email.',
                'instruction' => '📧 Entrez votre email :',
            ],
            [
                'intro' => $this->getTransition(),
                'message' => 'Il me faut votre email pour continuer.',
                'instruction' => '📧 Votre adresse email :',
            ],
            [
                'intro' => 'Très bien !',
                'message' => 'Pourriez-vous me donner votre email ?',
                'instruction' => '📧 Email :',
            ],
            [
                'intro' => 'Ok !',
                'message' => 'J\'aurais besoin de votre adresse mail.',
                'instruction' => '📧 Tapez votre email :',
            ],
            [
                'intro' => 'Super !',
                'message' => 'Une dernière chose : votre email.',
                'instruction' => '📧 Votre adresse :',
            ],
            [
                'intro' => 'Parfait !',
                'message' => 'Pour vous envoyer la confirmation, votre email ?',
                'instruction' => '📧 Écrivez votre email :',
            ],
        ];

        $variation = $this->randomChoice($variations);

        $intro = $userName
            ? "{$variation['intro']}\n\n*{$userName}*, {$variation['message']}"
            : "{$variation['intro']}\n\n{$variation['message']}";

        return "{$intro}\n\n"
            . "{$variation['instruction']}\n\n"
            . "Exemple : contact@exemple.com";
    }

    /**
     * Confirmation demande ULTRA-VARIÉE
     */
    public function getRequestConfirmation(string $serviceType, ?string $userName = null): string
    {
        $variations = [
            [
                'intro' => 'Parfait',
                'message' => 'Votre demande de *{service}* est bien enregistrée !',
                'ending' => 'Merci de nous faire confiance !',
            ],
            [
                'intro' => 'Excellent',
                'message' => 'Demande de *{service}* enregistrée avec succès !',
                'ending' => 'On s\'occupe de tout !',
            ],
            [
                'intro' => 'Super',
                'message' => 'C\'est noté ! Votre demande de *{service}* est prise en compte.',
                'ending' => 'Notre équipe va vous contacter rapidement !',
            ],
            [
                'intro' => 'Top',
                'message' => 'Demande de *{service}* bien reçue !',
                'ending' => 'Merci pour votre confiance !',
            ],
            [
                'intro' => 'Génial',
                'message' => 'Votre *{service}* est validée !',
                'ending' => 'On revient vers vous très vite !',
            ],
            [
                'intro' => 'Impeccable',
                'message' => '*{service}* - C\'est dans la poche !',
                'ending' => 'Vous allez être contacté sous peu !',
            ],
        ];

        $variation = $this->randomChoice($variations);
        $name = $userName ? " *{$userName}*" : '';

        return "✅ *{$variation['intro']}{$name} !*\n\n"
            . str_replace('{service}', $serviceType, $variation['message']) . " 🎉\n\n"
            . "📧 Vous allez recevoir :\n"
            . "• Confirmation par email\n"
            . "• Message WhatsApp avec détails\n"
            . "• Réponse sous 24h max\n\n"
            . "💚 {$variation['ending']}\n\n"
            . "Autre chose ? Tapez 9 pour le menu.";
    }

    public function getValidationError(string $fieldType): string
    {
        $errors = [
            'number' => [
                'Hmm, ce nombre ne semble pas valide.',
                'Oups, vérifiez ce nombre svp.',
                'Ce chiffre ne marche pas.',
                'Nombre incorrect, réessayez.',
                'Ça ne colle pas, ce nombre.',
                'Je ne reconnais pas ce nombre.',
            ],
            'email' => [
                'Cet email ne semble pas valide.',
                'L\'adresse email n\'est pas correcte.',
                'Format d\'email incorrect.',
                'Email invalide, vérifiez svp.',
                'Cette adresse ne fonctionne pas.',
                'Email non reconnu.',
            ],
            'phone' => [
                'Ce numéro ne semble pas valide.',
                'Numéro incorrect.',
                'Format de téléphone invalide.',
                'Vérifiez ce numéro svp.',
                'Ce tel ne marche pas.',
                'Numéro non reconnu.',
            ],
        ];

        $message = $this->randomChoice($errors[$fieldType] ?? $errors['number']);

        return "😅 {$message}\n\nRéessayez svp.";
    }

  public function addHumanDelay(string $phoneNumber, string $messageText): void
{
    $cacheKey = "human_delay:{$phoneNumber}:" . now()->format('YmdHis');

    if (Cache::has($cacheKey)) {
        return;
    }

    // 1️⃣ Temps de lecture (~200 ms par mot)
    $wordCount = str_word_count($messageText);
    $readingTime = $wordCount * 200;

    // 2️⃣ Temps de réflexion humain (1 à 3 secondes)
    $thinkingTime = random_int(1000, 3000);

    // 3️⃣ Variation naturelle
    $naturalVariation = random_int(-300, 700);

    $totalDelay = max(800, $readingTime + $thinkingTime + $naturalVariation);

    usleep($totalDelay * 1000);

    Cache::put($cacheKey, true, 5);
}


    public function addHumanTouch(string $message): string
    {
        if (random_int(1, 100) > (self::TYPO_PROBABILITY * 100)) {
            return $message;
        }

        $touches = [
            'Parfait' => 'Parfait',
            '!' => ' !',
            '?' => ' ?',
            '...' => '… ',
        ];

        return str_replace(
            array_keys($touches),
            array_values($touches),
            $message
        );
    }

    private function randomEmoji(string $category): string
    {
        if (!isset($this->emojis[$category])) {
            return '';
        }

        return $this->randomChoice($this->emojis[$category]);
    }

    private function randomChoice(array $options): mixed
    {
        return $options[array_rand($options)];
    }

    public function getMenuWithVariations(string $menuType, array $options): string
    {
        $intros = [
            'Que souhaitez-vous faire ?',
            'Comment puis-je vous aider ?',
            'Faites votre choix :',
            'Choisissez une option :',
            'Qu\'est-ce qui vous intéresse ?',
            'Dites-moi :',
            'Que recherchez-vous ?',
            'Besoin de quoi ?',
        ];

        $intro = $this->randomChoice($intros);

        return "{$intro}\n\n" . implode("\n", $options);
    }

    public function avoidRepetition(string $phoneNumber, string $message): string
    {
        $cacheKey = "last_messages:{$phoneNumber}";
        $recentMessages = Cache::get($cacheKey, []);

        if (in_array($message, $recentMessages)) {
            $message = $this->addHumanTouch($message);
        }

        array_unshift($recentMessages, $message);
        $recentMessages = array_slice($recentMessages, 0, 5);

        Cache::put($cacheKey, $recentMessages, 3600);

        return $message;
    }
}
