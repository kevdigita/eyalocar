<?php

namespace App\Services\WhatsApp;

use App\Enums\ConversationState;
use App\Models\WhatsAppConversation;
use App\Models\RequestCar;
use App\Models\RequestDriver;
use App\Models\RequestGuide;
use App\Models\WhatsAppFleetRequest;
use App\Models\WhatsAppPickupRequest;
use App\Models\User;
use App\Models\Category;
use App\Models\Feedback;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * ConversationStateService
 *
 * Navigation UNIQUEMENT par chiffres (1, 2, 3...).
 * Pas de NLP — robuste, prévisible, sans crash.
 *
 * Commandes globales :
 *   0  → Demander un agent humain  (disponible partout)
 *   9  → Retour au menu principal  (disponible partout sauf état INITIAL)
 */
class ConversationStateService
{
    public function __construct(
        private MessageService $messageService,
        private MenuService    $menuService
    ) {}

    // =========================================================================
    // POINT D'ENTRÉE
    // =========================================================================

    public function processMessage(WhatsAppConversation $conversation, string $message): void
    {
        $input = trim($message);

        // ── Commandes globales (priorité absolue) ─────────────────────────────
        if ($input === '0') {
            $this->handleAgentRequest($conversation);
            return;
        }

        if ($input === '9' && $conversation->state !== ConversationState::INITIAL) {
            $this->showMainMenu($conversation);
            return;
        }

        // ── Router selon l'état courant ───────────────────────────────────────
        match ($conversation->state) {
            ConversationState::INITIAL           => $this->showWelcomeMessage($conversation),
            ConversationState::MAIN_MENU         => $this->handleMainMenu($conversation, $input),
            ConversationState::VEHICLE_MENU      => $this->handleVehicleMenu($conversation, $input),
            ConversationState::VEHICLE_CATEGORY  => $this->handleVehicleCategory($conversation, $input),
            ConversationState::VEHICLE_DAYS      => $this->handleVehicleDays($conversation, $input),
            ConversationState::VEHICLE_YEAR => $this->handleVehicleYear($conversation, $input),
            ConversationState::VEHICLE_BUDGET    => $this->handleVehicleBudget($conversation, $input),
            ConversationState::DRIVER_MENU       => $this->handleDriverMenu($conversation, $input),
            ConversationState::DRIVER_LICENSE    => $this->handleDriverLicense($conversation, $input),
            ConversationState::DRIVER_AGE        => $this->handleDriverAge($conversation, $input),
            ConversationState::GUIDE_MENU        => $this->handleGuideMenu($conversation, $input),
            ConversationState::GUIDE_LOCATION    => $this->handleGuideLocation($conversation, $input),
            ConversationState::GUIDE_LANGUAGE    => $this->handleGuideLanguage($conversation, $input),
            ConversationState::FLEET_MENU        => $this->handleFleetMenuChoice($conversation, $input),
            ConversationState::FLEET_EMAIL       => $this->handleFleetEmail($conversation, $input),
            ConversationState::FLEET_PHONE       => $this->handleFleetPhone($conversation, $input),
            ConversationState::PICKUP_LOCATION   => $this->handlePickupLocation($conversation, $input),
            ConversationState::PICKUP_CLIENT_TYPE => $this->handlePickupClientType($conversation, $input),
            default => $this->messageService->sendMessage(
                $conversation,
                $this->menuService->getErrorMessage()
            ),
        };
    }

    // =========================================================================
    // NAVIGATION PRINCIPALE
    // =========================================================================

    private function showWelcomeMessage(WhatsAppConversation $conversation): void
    {
        $user = $this->findUserByPhone($conversation->phone_number);

        if ($user) {
            $conversation->updateContext(['user_id' => $user->id]);
        }

        $conversation->setState(ConversationState::MAIN_MENU);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getWelcomeMessage($user)
        );
    }

    private function showMainMenu(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::MAIN_MENU);
        $this->messageService->sendMessage($conversation, $this->menuService->getMainMenu());
    }

    /**
     * Menu principal — choix 1 à 5
     *
     * 1 → Véhicules
     * 2 → Chauffeur
     * 3 → Gestion de flotte
     * 4 → Prise en charge
     * 5 → Livraison
     * 6 → Guide touristique
     */
    private function handleMainMenu(WhatsAppConversation $conversation, string $input): void
    {
        match ($input) {
            '1' => $this->showVehicleMenu($conversation),
            '2' => $this->showDriverMenu($conversation),
            '3' => $this->showFleetMenu($conversation),
            '4' => $this->showPickupMenu($conversation),
            '5' => $this->handleDeliveryRequest($conversation),
            '6' => $this->showGuideMenu($conversation),
            default => $this->messageService->sendMessage(
                $conversation,
                "Je n'ai pas compris votre choix. 🤔\n\n"
                . "Tapez un chiffre entre *1* et *6* :\n\n"
                . "1️⃣ Véhicules\n"
                . "2️⃣ Chauffeur\n"
                . "3️⃣ Gestion de flotte\n"
                . "4️⃣ Prise en charge\n"
                . "5️⃣ Livraison\n"
                . "6️⃣ Guide touristique\n\n"
                . "0️⃣ Parler à un agent"
            ),
        };
    }

    // =========================================================================
    // VÉHICULES
    // =========================================================================

    private function showVehicleMenu(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::VEHICLE_MENU);
        $this->messageService->sendMessage($conversation, $this->menuService->getVehicleMenu());
    }

    /**
     * Sous-menu véhicules
     *
     * 1 → Réserver un véhicule  (→ choix catégorie)
     * 2 → Mettre mon véhicule en location  (→ lien externe)
     */
    private function handleVehicleMenu(WhatsAppConversation $conversation, string $input): void
    {
        match ($input) {
            '1' => $this->startVehicleBooking($conversation),
            '2' => $this->handleAddVehicle($conversation),
            default => $this->sendInvalidChoice($conversation, 2),
        };
    }

    private function startVehicleBooking(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::VEHICLE_CATEGORY);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getVehicleCategories()
        );
    }

  private function handleAddVehicle(WhatsAppConversation $conversation): void
{
    $this->messageService->sendMessage(
        $conversation,
        $this->menuService->getExternalLinkMessage('mettre votre véhicule en location', 'ajouter-voiture')
    );
    $this->showMainMenu($conversation);
}

    /**
     * Catégorie de véhicule
     *
     * 1 → Berline
     * 2 → SUV
     * 3 → 4x4
     * 4 → Pick-up
     * 5 → Bus/Mini-bus
     */
    private function handleVehicleCategory(WhatsAppConversation $conversation, string $input): void
    {
        $categories = [
            '1' => 'Berline',
            '2' => 'SUV',
            '3' => '4x4',
            '4' => 'Pick-up',
            '5' => 'Bus/Mini-bus',
        ];

        if (!array_key_exists($input, $categories)) {
            $this->sendInvalidChoice($conversation, 5);
            return;
        }

        $categoryName = $categories[$input];
        $category = Category::where('category_name', $categoryName)
            ->where('category_status', 'Pending')
            ->first();

        if (!$category) {
            $this->messageService->sendMessage(
                $conversation,
                "Désolé, cette catégorie n'est pas disponible actuellement. 😔\n\n"
                . "Veuillez en choisir une autre.\n\n"
                . $this->menuService->getVehicleCategories()
            );
            return;
        }

        $conversation->updateContext([
            'vehicle_category' => $categoryName,
            'category_id'      => $category->id,
        ]);

      $conversation->setState(ConversationState::VEHICLE_YEAR);
$this->messageService->sendMessage(
    $conversation,
    $this->menuService->getValidationMessage('year')
);
    }
private function handleVehicleYear(WhatsAppConversation $conversation, string $input): void
{
    $cleaned     = preg_replace('/[^0-9]/', '', $input);
    $year        = (int) $cleaned;
    $currentYear = (int) now()->year;
    $minAllowed  = $currentYear - 20;

    if (!ctype_digit($cleaned) || $year < $minAllowed || $year > $currentYear) {
        $this->messageService->sendMessage(
            $conversation,
            "Oups ! 😅 Veuillez entrer une année valide entre *{$minAllowed}* et *{$currentYear}*.\n\n"
            . "Exemple : *" . ($currentYear - 3) . "*"
        );
        return;
    }

    $conversation->updateContext(['year_minimum' => $year]);
    $conversation->setState(ConversationState::VEHICLE_DAYS);
    $this->messageService->sendMessage(
        $conversation,
        $this->menuService->getValidationMessage('days')
    );
}
    /**
     * Nombre de jours (saisie libre numérique)
     */
    private function handleVehicleDays(WhatsAppConversation $conversation, string $input): void
    {
        $days = (int) $input;

        if (!ctype_digit($input) || $days < 1 || $days > 365) {
            $this->messageService->sendMessage(
                $conversation,
                "Oups ! 😅 Veuillez entrer un nombre de jours valide (1 à 365).\n\nExemple : *3*"
            );
            return;
        }

        $conversation->updateContext(['rental_days' => $days]);
        $conversation->setState(ConversationState::VEHICLE_BUDGET);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getValidationMessage('budget')
        );
    }

    /**
     * Budget maximum par jour (saisie libre numérique)
     */
    private function handleVehicleBudget(WhatsAppConversation $conversation, string $input): void
    {
        // Accepter les formats : "25000", "25 000", "25.000"
        $cleaned = preg_replace('/[\s.,]/', '', $input);
        $budget  = (int) $cleaned;

        if (!ctype_digit($cleaned) || $budget <= 0) {
            $this->messageService->sendMessage(
                $conversation,
                "Oups ! 😅 Veuillez entrer un budget valide.\n\nExemple : *25000*"
            );
            return;
        }

        $context = $conversation->context;

        $this->handleUserAndEmail($conversation, function (User $user) use ($conversation, $budget, $context) {
           $currentYear = Carbon::now()->year;

            $requestCar = RequestCar::create([
                'user_id'                  => $user->id,
                'category_id'              => $context['category_id'],
                'year_minimum' => $context['year_minimum'] ?? ($currentYear - 7),
'year_maximum' => $currentYear,
                'budget'                   => $budget,
                'status'                   => 'Pending',
                'source'                   => 'whatsapp',
                'phone_number'             => $conversation->phone_number,
                'rental_days'              => $context['rental_days'],
                'whatsapp_conversation_id' => $conversation->id,
                'notes'                    => sprintf(
                    "Catégorie: %s | Durée: %d jours | Budget/jour: %s FCFA | Année: %d - %d",
                    $context['vehicle_category'],
                    $context['rental_days'],
                    number_format($budget, 0, ',', ' '),
                    $currentYear - 7,
                    $currentYear
                ),
            ]);

            event(new \App\Events\NewCarRequestCreated($requestCar));

            $this->messageService->sendMessage(
                $conversation,
                $this->menuService->getRequestConfirmation('location de véhicule', $user)
            );

            $conversation->resetConversation();
        });
    }

    // =========================================================================
    // CHAUFFEUR
    // =========================================================================

    private function showDriverMenu(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::DRIVER_MENU);
        $this->messageService->sendMessage($conversation, $this->menuService->getDriverMenu());
    }

    /**
     * Sous-menu chauffeur
     *
     * 1 → Demander un chauffeur
     * 2 → Devenir chauffeur partenaire (→ lien externe)
     */
    private function handleDriverMenu(WhatsAppConversation $conversation, string $input): void
    {
        match ($input) {
            '1' => $this->startDriverRequest($conversation),
            '2' => $this->handleBecomeDriver($conversation),
            default => $this->sendInvalidChoice($conversation, 2),
        };
    }

    private function startDriverRequest(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::DRIVER_LICENSE);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getDriverLicenseTypes()
        );
    }

    private function handleBecomeDriver(WhatsAppConversation $conversation): void
    {
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getExternalLinkMessage('devenir chauffeur partenaire')
        );
        $this->showMainMenu($conversation);
    }

    /**
     * Type de permis
     *
     * 1 → A  |  2 → B  |  3 → C  |  4 → D  |  5 → E  |  6 → F
     */
    private function handleDriverLicense(WhatsAppConversation $conversation, string $input): void
    {
        $licenses = [
            '1' => 'A',
            '2' => 'B',
            '3' => 'C',
            '4' => 'D',
            '5' => 'E',
            '6' => 'F',
        ];

        if (!array_key_exists($input, $licenses)) {
            $this->sendInvalidChoice($conversation, 6);
            return;
        }

        $conversation->updateContext(['driver_license' => $licenses[$input]]);
        $conversation->setState(ConversationState::DRIVER_AGE);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getValidationMessage('age')
        );
    }

    /**
     * Âge minimum du chauffeur (saisie libre numérique)
     */
    private function handleDriverAge(WhatsAppConversation $conversation, string $input): void
    {
        $age = (int) $input;

        if (!ctype_digit($input) || $age < 18 || $age > 70) {
            $this->messageService->sendMessage(
                $conversation,
                "Oups ! 😅 Veuillez entrer un âge valide (18 à 70 ans).\n\nExemple : *30*"
            );
            return;
        }

        $context = $conversation->context;

        $this->handleUserAndEmail($conversation, function (User $user) use ($conversation, $age, $context) {
            $requestDriver = RequestDriver::create([
                'user_id'                  => $user->id,
                'permis'                   => $context['driver_license'],
                'tranche_age'              => $age,
                'status'                   => 'Pending',
                'source'                   => 'whatsapp',
                'phone_number'             => $conversation->phone_number,
                'whatsapp_conversation_id' => $conversation->id,
                'notes'                    => sprintf(
                    "Permis: %s | Âge minimum: %d ans",
                    $context['driver_license'],
                    $age
                ),
            ]);

            event(new \App\Events\NewDriverRequestCreated($requestDriver));

            $this->messageService->sendMessage(
                $conversation,
                $this->menuService->getRequestConfirmation('demande de chauffeur', $user)
            );

            $conversation->resetConversation();
        });
    }

    // =========================================================================
    // GUIDE TOURISTIQUE
    // =========================================================================

    private function showGuideMenu(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::GUIDE_MENU);
        $this->messageService->sendMessage($conversation, $this->menuService->getGuideMenu());
    }

    /**
     * Sous-menu guide
     *
     * 1 → Demander un guide
     * 2 → Devenir guide partenaire (→ lien externe)
     */
    private function handleGuideMenu(WhatsAppConversation $conversation, string $input): void
    {
        match ($input) {
            '1' => $this->startGuideRequest($conversation),
            '2' => $this->handleBecomeGuide($conversation),
            default => $this->sendInvalidChoice($conversation, 2),
        };
    }

    private function startGuideRequest(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::GUIDE_LOCATION);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getValidationMessage('destination')
        );
    }

    private function handleBecomeGuide(WhatsAppConversation $conversation): void
    {
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getExternalLinkMessage('devenir guide touristique partenaire', 'guide')
        );
        $this->showMainMenu($conversation);
    }

    /**
     * Destination souhaitée (saisie libre : pays / ville)
     */
    private function handleGuideLocation(WhatsAppConversation $conversation, string $input): void
    {
        $conversation->updateContext(['guide_location' => $input]);
        $conversation->setState(ConversationState::GUIDE_LANGUAGE);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getGuideLanguageTypes()
        );
    }

    /**
     * Langue souhaitée pour le guide
     *
     * 1 → fr | 2 → en | 3 → ar | 4 → es | 5 → zh | 6 → autre
     */
    private function handleGuideLanguage(WhatsAppConversation $conversation, string $input): void
    {
        $languages = [
            '1' => 'fr',
            '2' => 'en',
            '3' => 'ar',
            '4' => 'es',
            '5' => 'zh',
            '6' => 'autre',
        ];

        if (!array_key_exists($input, $languages)) {
            $this->sendInvalidChoice($conversation, 6);
            return;
        }

        $context = $conversation->context;
        $location = $context['guide_location'] ?? '';
        $parts = array_map('trim', explode(',', $location, 2));

        $this->handleUserAndEmail($conversation, function (User $user) use ($conversation, $languages, $input, $location, $parts) {
            $requestGuide = RequestGuide::create([
                'user_id'                  => $user->id,
                'country'                  => $parts[0] ?? $location,
                'city'                     => $parts[1] ?? null,
                'language'                 => $languages[$input],
                'status'                   => 'Pending',
                'source'                   => 'whatsapp',
                'phone_number'             => $conversation->phone_number,
                'whatsapp_conversation_id' => $conversation->id,
                'notes'                    => sprintf(
                    "Destination: %s | Langue: %s",
                    $location,
                    $languages[$input]
                ),
            ]);

            event(new \App\Events\NewGuideRequestCreated($requestGuide));

            $this->messageService->sendMessage(
                $conversation,
                $this->menuService->getRequestConfirmation('demande de guide', $user)
            );

            $conversation->resetConversation();
        });
    }

    // =========================================================================
    // GESTION DE FLOTTE
    // =========================================================================

    private function showFleetMenu(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::FLEET_MENU);
        $this->messageService->sendMessage($conversation, $this->menuService->getFleetMenu());
    }

    /**
     * Sous-menu flotte
     *
     * 1 → Rappel assurance / visite technique (→ lien externe)
     * 2 → Renouvellement des pièces (→ collecte email + téléphone)
     */
    private function handleFleetMenuChoice(WhatsAppConversation $conversation, string $input): void
    {
        match ($input) {
            '1' => $this->handleFleetReminder($conversation),
            '2' => $this->handleFleetPartsRenewal($conversation),
            default => $this->sendInvalidChoice($conversation, 2),
        };
    }

    private function handleFleetReminder(WhatsAppConversation $conversation): void
    {
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getExternalLinkMessage("les rappels d'assurance et visite technique")
        );
        $this->showMainMenu($conversation);
    }

    private function handleFleetPartsRenewal(WhatsAppConversation $conversation): void
    {
        $conversation->updateContext(['fleet_request_type' => 'parts_renewal']);
        $conversation->setState(ConversationState::FLEET_EMAIL);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getEmailRequest()
        );
    }

    /**
     * Collecte de l'email (flotte) — gère aussi la saisie du code de confirmation
     */
    private function handleFleetEmail(WhatsAppConversation $conversation, string $input): void
    {
        $context = $conversation->context;

        // ── Mode code de confirmation ──────────────────────────────────────────
        if (!empty($context['waiting_confirmation_code'])) {
            $this->handleConfirmationCode($conversation, $input);
            return;
        }

        // ── Validation email ───────────────────────────────────────────────────
        if (!filter_var($input, FILTER_VALIDATE_EMAIL)) {
            $this->messageService->sendMessage(
                $conversation,
                "Oups ! 😅 L'email semble invalide.\n\nVeuillez réessayer.\n\nExemple : *contact@exemple.com*"
            );
            return;
        }

        // ── Email déjà associé à un autre compte ? ─────────────────────────────
        $existingUser = User::where('email', $input)
            ->where('phone_number', '!=', $conversation->phone_number)
            ->first();

        if ($existingUser) {
            $this->sendConfirmationCode($conversation, $input, $existingUser);
            return;
        }

        // ── Créer/trouver l'utilisateur et continuer ───────────────────────────
        $conversation->updateContext(['email' => $input]);
        $whatsappName = $context['whatsapp_name'] ?? null;

        $result = User::findOrCreateWhatsAppUser(
            $conversation->phone_number,
            $input,
            $whatsappName
        );

        $user        = $result['user'];
        $credentials = $result['credentials'] ?? null;
        $isNew       = $result['is_new'] ?? false;

        if ($credentials) {
            $this->sendCredentialsMessage($conversation, $user, $credentials, $isNew);
            sleep(2);
        }

        // ── Redirection selon l'action en attente ──────────────────────────────
        if (!empty($context['pending_action']) && $context['pending_action'] === 'waiting_for_email') {
            $previousState = ConversationState::from($context['current_service']);
            $conversation->setState($previousState);
            $this->resumeAfterEmailCollection($conversation);
        } else {
            // Flux flotte → demander le téléphone
            $conversation->setState(ConversationState::FLEET_PHONE);
            $this->messageService->sendMessage(
                $conversation,
                "Maintenant, votre numéro de téléphone :\n\nExemple : *97123456*"
            );
        }
    }

    /**
     * Collecte du téléphone (flotte uniquement)
     */
    private function handleFleetPhone(WhatsAppConversation $conversation, string $input): void
    {
        $cleanedPhone = preg_replace('/[^0-9]/', '', $input);

        if (strlen($cleanedPhone) < 8) {
            $this->messageService->sendMessage(
                $conversation,
                "Oups ! 😅 Numéro invalide.\n\nVeuillez réessayer.\n\nExemple : *97123456*"
            );
            return;
        }

        $context = $conversation->context;
        $result  = User::findOrCreateWhatsAppUser($conversation->phone_number, $context['email'] ?? '');

        $fleetRequest = WhatsAppFleetRequest::create([
            'user_id'                  => $result['user']->id,
            'phone_number'             => $cleanedPhone,
            'email'                    => $context['email'] ?? '',
            'request_type'             => $context['fleet_request_type'] ?? 'parts_renewal',
            'whatsapp_conversation_id' => $conversation->id,
            'status'                   => 'Pending',
        ]);

        event(new \App\Events\NewFleetRequestCreated($fleetRequest));

        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getRequestConfirmation('gestion de flotte', $result['user'])
        );

        $conversation->resetConversation();
    }

    // =========================================================================
    // PRISE EN CHARGE
    // =========================================================================

    private function showPickupMenu(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::PICKUP_LOCATION);
        $this->messageService->sendMessage($conversation, $this->menuService->getPickupMenu());
    }

    /**
     * Lieu de prise en charge
     *
     * 1 → Aéroport
     * 2 → Autre lieu
     */
    private function handlePickupLocation(WhatsAppConversation $conversation, string $input): void
    {
        $locations = [
            '1' => 'airport',
            '2' => 'other',
        ];

        if (!array_key_exists($input, $locations)) {
            $this->sendInvalidChoice($conversation, 2);
            return;
        }

        $conversation->updateContext(['pickup_location' => $locations[$input]]);
        $conversation->setState(ConversationState::PICKUP_CLIENT_TYPE);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getClientTypeMenu()
        );
    }

    /**
     * Type de client
     *
     * 1 → Particulier
     * 2 → Entreprise
     */
    private function handlePickupClientType(WhatsAppConversation $conversation, string $input): void
    {
        $clientTypes = [
            '1' => 'individual',
            '2' => 'corporate',
        ];

        if (!array_key_exists($input, $clientTypes)) {
            $this->sendInvalidChoice($conversation, 2);
            return;
        }

        $conversation->updateContext(['client_type' => $clientTypes[$input]]);

        $this->handleUserAndEmail($conversation, function (User $user) use ($conversation) {
            $context = $conversation->context;

            $pickupRequest = WhatsAppPickupRequest::create([
                'user_id'                  => $user->id,
                'phone_number'             => $conversation->phone_number,
                'pickup_location'          => $context['pickup_location'],
                'client_type'              => $context['client_type'],
                'whatsapp_conversation_id' => $conversation->id,
                'status'                   => 'Pending',
            ]);

            event(new \App\Events\NewPickupRequestCreated($pickupRequest));

            $this->messageService->sendMessage(
                $conversation,
                $this->menuService->getRequestConfirmation('prise en charge', $user)
            );

            $conversation->resetConversation();
        });
    }

    // =========================================================================
    // LIVRAISON
    // =========================================================================

 private function handleDeliveryRequest(WhatsAppConversation $conversation): void
{
    $this->messageService->sendMessage(
        $conversation,
        $this->menuService->getExternalLinkMessage('la livraison', 'livraisons')
    );
    $this->showMainMenu($conversation);
}

    // =========================================================================
    // AGENT HUMAIN
    // =========================================================================

    private function handleAgentRequest(WhatsAppConversation $conversation): void
    {
        $conversation->setState(ConversationState::AGENT_REQUEST);

        $user = $this->findUserByPhone($conversation->phone_number)
            ?? User::findOrCreateWhatsAppUser($conversation->phone_number)['user'];

        Feedback::create([
            'user_id'  => $user->id,
            'subject'  => 'Demande agent WhatsApp',
            'feedback' => sprintf(
                "Demande d'assistance agent.\nNuméro: %s\nDate: %s",
                $conversation->phone_number,
                now()->format('d/m/Y H:i')
            ),
            'status' => 'Pending',
        ]);

        event(new \App\Events\AgentRequestReceived($conversation));

        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getAgentRequestMessage($user)
        );

        $conversation->resetConversation();
    }

    // =========================================================================
    // GESTION UTILISATEUR / EMAIL
    // =========================================================================

    /**
     * Vérifie si un utilisateur existe pour ce numéro.
     * Si oui, exécute immédiatement le callback.
     * Sinon, interrompt le flux pour collecter l'email (état FLEET_EMAIL).
     */
    private function handleUserAndEmail(WhatsAppConversation $conversation, callable $callback): void
    {
        $user = $this->findUserByPhone($conversation->phone_number);

        if ($user && $user->email && !str_contains($user->email, '@eyalocar.temp')) {
            $callback($user);
            return;
        }

        // Mémoriser l'état courant pour reprendre après l'email
        $conversation->updateContext([
            'pending_action'  => 'waiting_for_email',
            'current_service' => $conversation->state->value,
        ]);

        $conversation->setState(ConversationState::FLEET_EMAIL);
        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getEmailRequest($user)
        );
    }

    /**
     * Reprend le flux interrompu après la collecte de l'email.
     */
    private function resumeAfterEmailCollection(WhatsAppConversation $conversation): void
    {
        $user = $this->findUserByPhone($conversation->phone_number);

        if (!$user) {
            $this->messageService->sendMessage(
                $conversation,
                "Une erreur est survenue. Tapez *0* pour contacter un agent."
            );
            return;
        }

        match ($conversation->state) {
            ConversationState::VEHICLE_BUDGET    => $this->finalizeVehicleRequest($conversation, $user),
            ConversationState::DRIVER_AGE        => $this->finalizeDriverRequest($conversation, $user),
            ConversationState::GUIDE_LANGUAGE    => $this->finalizeGuideRequest($conversation, $user),
            ConversationState::PICKUP_CLIENT_TYPE => $this->finalizePickupRequest($conversation, $user),
            default => $this->showMainMenu($conversation),
        };
    }

    // ── Finalisation après email ──────────────────────────────────────────────

    private function finalizeVehicleRequest(WhatsAppConversation $conversation, User $user): void
    {
        $context = $conversation->context;
        $currentYear = Carbon::now()->year;

        $requestCar = RequestCar::create([
            'user_id'                  => $user->id,
            'category_id'              => $context['category_id'] ?? null,
            'budget'                   => $context['budget'] ?? 0,
                'year_minimum'             => $currentYear - 7,
                'year_maximum'             => $currentYear,
            'status'                   => 'Pending',
            'source'                   => 'whatsapp',
            'phone_number'             => $conversation->phone_number,
            'rental_days'              => $context['rental_days'] ?? 1,
            'whatsapp_conversation_id' => $conversation->id,
            'notes'                    => sprintf(
                "Catégorie: %s | Durée: %d jours",
                $context['vehicle_category'] ?? 'N/A',
                $context['rental_days'] ?? 0
            ),
        ]);

        event(new \App\Events\NewCarRequestCreated($requestCar));

        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getRequestConfirmation('location de véhicule', $user)
        );

        $conversation->resetConversation();
    }

    private function finalizeDriverRequest(WhatsAppConversation $conversation, User $user): void
    {
        $context = $conversation->context;

        $requestDriver = RequestDriver::create([
            'user_id'                  => $user->id,
            'permis'                   => $context['driver_license'] ?? 'B',
            'tranche_age'              => $context['driver_age'] ?? 25,
            'status'                   => 'Pending',
            'source'                   => 'whatsapp',
            'phone_number'             => $conversation->phone_number,
            'whatsapp_conversation_id' => $conversation->id,
        ]);

        event(new \App\Events\NewDriverRequestCreated($requestDriver));

        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getRequestConfirmation('demande de chauffeur', $user)
        );

        $conversation->resetConversation();
    }

    private function finalizeGuideRequest(WhatsAppConversation $conversation, User $user): void
    {
        $context = $conversation->context;
        $location = $context['guide_location'] ?? '';
        $parts = array_map('trim', explode(',', $location, 2));

        $requestGuide = RequestGuide::create([
            'user_id'                  => $user->id,
            'country'                  => $parts[0] ?? $location,
            'city'                     => $parts[1] ?? null,
            'language'                 => $context['guide_language'] ?? 'fr',
            'status'                   => 'Pending',
            'source'                   => 'whatsapp',
            'phone_number'             => $conversation->phone_number,
            'whatsapp_conversation_id' => $conversation->id,
        ]);

        event(new \App\Events\NewGuideRequestCreated($requestGuide));

        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getRequestConfirmation('demande de guide', $user)
        );

        $conversation->resetConversation();
    }

    private function finalizePickupRequest(WhatsAppConversation $conversation, User $user): void
    {
        $context = $conversation->context;

        $pickupRequest = WhatsAppPickupRequest::create([
            'user_id'                  => $user->id,
            'phone_number'             => $conversation->phone_number,
            'pickup_location'          => $context['pickup_location'] ?? 'other',
            'client_type'              => $context['client_type'] ?? 'individual',
            'whatsapp_conversation_id' => $conversation->id,
            'status'                   => 'Pending',
        ]);

        event(new \App\Events\NewPickupRequestCreated($pickupRequest));

        $this->messageService->sendMessage(
            $conversation,
            $this->menuService->getRequestConfirmation('prise en charge', $user)
        );

        $conversation->resetConversation();
    }

    // =========================================================================
    // CODE DE CONFIRMATION (email déjà existant)
    // =========================================================================

    private function sendConfirmationCode(
        WhatsAppConversation $conversation,
        string $email,
        User $existingUser
    ): void {
        $confirmationService = app(\App\Services\WhatsApp\ConfirmationCodeService::class);
        $code = $confirmationService->storeCode($email, $conversation->phone_number);

        try {
            Mail::to($email)->send(new \App\Mail\ConfirmationCodeMail($code, $existingUser->firstname));

            Log::info('Confirmation code sent', [
                'email' => $email,
                'phone' => substr($conversation->phone_number, -4),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send confirmation code', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            $this->messageService->sendMessage(
                $conversation,
                "Erreur lors de l'envoi du code. ❌\n\nVeuillez réessayer ou tapez *0* pour un agent."
            );
            return;
        }

        $conversation->updateContext([
            'email'                    => $email,
            'waiting_confirmation_code' => true,
            'existing_user_id'         => $existingUser->id,
        ]);

        $this->messageService->sendMessage(
            $conversation,
            "⚠️ Cet email est déjà associé à un compte.\n\n"
            . "📧 Un code de confirmation a été envoyé à *{$email}*\n\n"
            . "🔐 Saisissez le code reçu par email :\n\n"
            . "⏱️ Valide 10 minutes • 3 tentatives\n\n"
            . "Tapez *9* pour annuler"
        );
    }

    private function handleConfirmationCode(WhatsAppConversation $conversation, string $code): void
    {
        $context = $conversation->context;
        $email   = $context['email'] ?? '';

        $confirmationService = app(\App\Services\WhatsApp\ConfirmationCodeService::class);
        $result = $confirmationService->verifyCode($email, trim($code), $conversation->phone_number);

        if (!$result['valid']) {
            $this->messageService->sendMessage($conversation, "❌ " . $result['message']);

            if (in_array($result['error'] ?? '', ['expired', 'too_many_attempts'])) {
                $conversation->updateContext([
                    'email'                    => null,
                    'waiting_confirmation_code' => false,
                    'existing_user_id'         => null,
                ]);
                $this->messageService->sendMessage(
                    $conversation,
                    "Pour recommencer, saisissez à nouveau votre email."
                );
            }
            return;
        }

        $existingUser = User::find($context['existing_user_id']);

        if (!$existingUser) {
            $this->messageService->sendMessage(
                $conversation,
                "Erreur : Utilisateur introuvable. Tapez *0* pour un agent."
            );
            return;
        }

        $existingUser->update(['phone_number' => $conversation->phone_number]);

        $conversation->updateContext([
            'waiting_confirmation_code' => false,
            'existing_user_id'         => null,
        ]);

        $this->messageService->sendMessage(
            $conversation,
            "✅ Code vérifié !\n\n"
            . "📱 Votre compte *{$email}* est maintenant lié à ce numéro.\n\n"
            . "Bienvenue *{$existingUser->firstname}* ! 🎉"
        );

        sleep(2);

        if (!empty($context['pending_action']) && $context['pending_action'] === 'waiting_for_email') {
            $previousState = ConversationState::from($context['current_service']);
            $conversation->setState($previousState);
            $this->resumeAfterEmailCollection($conversation);
        } else {
            $conversation->setState(ConversationState::FLEET_PHONE);
            $this->messageService->sendMessage(
                $conversation,
                "Maintenant, votre numéro de téléphone :\n\nExemple : *97123456*"
            );
        }
    }

    // =========================================================================
    // ENVOI DES CREDENTIALS
    // =========================================================================

    private function sendCredentialsMessage(
        WhatsAppConversation $conversation,
        User $user,
        array $credentials,
        bool $isNew
    ): void {
        if ($isNew) {
            $this->messageService->sendMessage(
                $conversation,
                $this->menuService->getWelcomeCredentialsMessage($credentials, $user->firstname)
            );
            try {
                Mail::to($user->email)->send(new \App\Mail\WelcomeWhatsAppUser($user, $credentials));
            } catch (\Exception $e) {
                Log::error('Failed to send welcome email', [
                    'user_id' => $user->id,
                    'error'   => $e->getMessage(),
                ]);
            }
        } elseif (!empty($credentials['is_updated'])) {
            $this->messageService->sendMessage(
                $conversation,
                $this->menuService->getUpdatedCredentialsMessage($credentials, $user->firstname)
            );
            try {
                Mail::to($user->email)->send(new \App\Mail\WelcomeWhatsAppUser($user, $credentials));
            } catch (\Exception $e) {
                Log::channel('whatsapp')->error('Failed to send updated credentials email', [
                    'user_id' => $user->id,
                    'error'   => $e->getMessage(),
                ]);
            }
        }
    }

    // =========================================================================
    // UTILITAIRES PRIVÉS
    // =========================================================================

    /**
     * Retrouve un utilisateur par son numéro de téléphone
     * (correspondance exacte ou 8 derniers chiffres).
     */
    private function findUserByPhone(string $phoneNumber): ?User
    {
        return User::where('phone_number', $phoneNumber)
            ->orWhere('phone_number', 'LIKE', '%' . substr($phoneNumber, -8))
            ->first();
    }

    /**
     * Message générique pour un choix invalide.
     *
     * @param int $max  Nombre maximum de choix disponibles
     */
    private function sendInvalidChoice(WhatsAppConversation $conversation, int $max): void
    {
        $range = $max === 1 ? '1' : "1 et {$max}";

        $this->messageService->sendMessage(
            $conversation,
            "Choix invalide. 🤔\n\n"
            . "Tapez un chiffre entre *{$range}*.\n\n"
            . "Ou tapez :\n"
            . "• *9* pour le menu principal\n"
            . "• *0* pour un agent"
        );
    }
}
