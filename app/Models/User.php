<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Services\WhatsApp\PasswordGeneratorService;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'firstname',
        'lastname',
        'email',
        'password',
        'role',
        'type_identifier',
        'identifier',
        'city',
        'pin',
        'address',
        'phone_number',
        'about',
        'photo',
        'device_token',
        'bonus',
        'bonus_expiration'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    // ========== RELATIONS WHATSAPP ==========

    public function carRequests(): HasMany
    {
        return $this->hasMany(RequestCar::class);
    }

    public function driverRequests(): HasMany
    {
        return $this->hasMany(RequestDriver::class);
    }

    public function fleetRequests(): HasMany
    {
        return $this->hasMany(WhatsAppFleetRequest::class);
    }

    public function pickupRequests(): HasMany
    {
        return $this->hasMany(WhatsAppPickupRequest::class);
    }

    /**
     * Normalise un numéro de téléphone pour la recherche
     * Enlève tous les caractères non-numériques et gère l'indicatif pays
     *
     * @param string $phoneNumber
     * @return string Numéro normalisé (format : 8 derniers chiffres)
     */
    public static function normalizePhoneNumber(string $phoneNumber): string
    {
        // Retirer tout sauf les chiffres
        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);

        // Retirer l'indicatif pays commun (229 pour Bénin, 33 pour France, etc.)
        $cleaned = preg_replace('/^(229|33|1|44|234)/', '', $cleaned);

        // Retirer les 0 initiaux
        $cleaned = ltrim($cleaned, '0');

        // Prendre les 8 derniers chiffres (standard Bénin)
        return substr($cleaned, -8);
    }

    /**
     * Trouve un utilisateur par numéro de téléphone (tous formats acceptés)
     * Recherche intelligente qui teste plusieurs variantes
     *
     * @param string $phoneNumber
     * @return User|null
     */
    public static function findByPhoneNumber(string $phoneNumber): ?self
    {
        $normalized = self::normalizePhoneNumber($phoneNumber);

        // Générer les variantes possibles du numéro
        $variants = self::generatePhoneVariants($normalized);

        // Chercher dans toutes les variantes
        return self::whereIn('phone_number', $variants)
                   ->orWhere(function($query) use ($normalized) {
                       // Recherche partielle sur les 8 derniers chiffres
                       $query->where('phone_number', 'LIKE', '%' . $normalized);
                   })
                   ->first();
    }

    /**
     * Génère toutes les variantes possibles d'un numéro de téléphone
     *
     * @param string $normalizedNumber (8 chiffres)
     * @return array
     */
    private static function generatePhoneVariants(string $normalizedNumber): array
    {
        return [
            $normalizedNumber,                    // 97123456
            '0' . $normalizedNumber,              // 097123456
            '229' . $normalizedNumber,            // 22997123456
            '00229' . $normalizedNumber,          // 0022997123456
            '+229' . $normalizedNumber,           // +22997123456
            '+229 ' . $normalizedNumber,          // +229 97123456
            '229 ' . $normalizedNumber,           // 229 97123456
        ];
    }

    /**
     * Trouve ou crée un utilisateur WhatsApp avec email et nom WhatsApp
     *
     * @param string $phoneNumber Numéro de téléphone
     * @param string|null $email Email fourni par l'utilisateur
     * @param string|null $whatsappName Nom affiché sur WhatsApp
     * @return array ['user' => User, 'credentials' => array|null, 'is_new' => bool]
     */
    public static function findOrCreateWhatsAppUser(
        string $phoneNumber,
        ?string $email = null,
        ?string $whatsappName = null
    ): array {
        // Nettoyer et normaliser le numéro
        $cleanedPhone = preg_replace('/[^0-9]/', '', $phoneNumber);
        $normalizedPhone = self::normalizePhoneNumber($phoneNumber);

        // Chercher l'utilisateur existant
        $user = self::findByPhoneNumber($phoneNumber);

        if ($user) {
            $credentials = null;

            // Si l'utilisateur existe et qu'on a un nouvel email valide
            if ($email && str_contains($user->email, '@eyalocar.temp')) {
                // Remplacer l'email temporaire par un vrai
                $passwordService = new PasswordGeneratorService();
                $newPassword = $passwordService->generateMemorablePassword();

                // Extraire nom et prénom depuis WhatsApp ou email
                list($firstname, $lastname) = self::extractNames($whatsappName, $email);

                $user->update([
                    'email' => $email,
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'password' => $newPassword,
                ]);

                // Retourner les nouvelles identifiants
                $credentials = [
                    'email' => $email,
                    'password' => $newPassword,
                    'is_updated' => true,
                ];
            } elseif ($email && $user->email !== $email && !str_contains($user->email, '@eyalocar.temp')) {
                // Mettre à jour uniquement l'email si différent
                $user->update(['email' => $email]);
            }

            return [
                'user' => $user,
                'credentials' => $credentials,
                'is_new' => false,
            ];
        }

        // Créer un nouvel utilisateur
        $passwordService = new PasswordGeneratorService();
        $generatedPassword = $passwordService->generateMemorablePassword();

        // Extraire nom et prénom
        list($firstname, $lastname) = self::extractNames($whatsappName, $email);

        $userData = [
            'username' => 'wa_' . substr($normalizedPhone, -8) . '_' . time(),
            'phone_number' => $cleanedPhone, // Sauvegarder le numéro complet
            'role' => 'staff',
            'password' => $generatedPassword,
            'firstname' => $firstname,
            'lastname' => $lastname,
        ];

        $credentials = null;

        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Avec un vrai email
            $userData['email'] = $email;

            // Préparer les identifiants à envoyer
            $credentials = [
                'email' => $email,
                'password' => $generatedPassword,
                'is_updated' => false,
            ];
        } else {
            // Avec email temporaire
            $userData['email'] = 'whatsapp_' . $normalizedPhone . '@eyalocar.temp';
        }

        $newUser = self::create($userData);

        return [
            'user' => $newUser,
            'credentials' => $credentials,
            'is_new' => true,
        ];
    }

    /**
     * Extrait firstname et lastname depuis le nom WhatsApp ou l'email
     *
     * @param string|null $whatsappName Nom affiché sur WhatsApp
     * @param string|null $email Email de l'utilisateur
     * @return array [firstname, lastname]
     */
    private static function extractNames(?string $whatsappName, ?string $email): array
    {
        $firstname = 'Client';
        $lastname = 'WhatsApp';

        // PRIORITÉ 1 : Nom WhatsApp (le plus fiable)
        if ($whatsappName && !empty(trim($whatsappName))) {
            $cleaned = self::cleanWhatsAppName($whatsappName);

            if (!empty($cleaned)) {
                $parts = explode(' ', $cleaned, 2);

                $firstname = ucfirst(strtolower($parts[0]));
                $lastname = isset($parts[1]) ? ucfirst(strtolower($parts[1])) : 'Client';

                return [$firstname, $lastname];
            }
        }

        // PRIORITÉ 2 : Email
        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $localPart = explode('@', $email)[0];

            // Séparer par points ou underscores
            $localPart = str_replace(['.', '_', '-'], ' ', $localPart);
            $parts = explode(' ', $localPart, 2);

            // Nettoyer les chiffres
            $firstPart = preg_replace('/[^a-zA-Z]/', '', $parts[0]);
            $secondPart = isset($parts[1]) ? preg_replace('/[^a-zA-Z]/', '', $parts[1]) : '';

            if (strlen($firstPart) >= 2) {
                $firstname = ucfirst(strtolower($firstPart));
                $lastname = strlen($secondPart) >= 2 ? ucfirst(strtolower($secondPart)) : 'Client';
            }
        }

        return [$firstname, $lastname];
    }

    /**
     * Nettoie le nom WhatsApp en retirant emojis et caractères spéciaux
     *
     * @param string $name
     * @return string
     */
    private static function cleanWhatsAppName(string $name): string
    {
        // Retirer les emojis (caractères Unicode non-ASCII)
        $cleaned = preg_replace('/[\x{1F600}-\x{1F64F}]/u', '', $name); // Emoticons
        $cleaned = preg_replace('/[\x{1F300}-\x{1F5FF}]/u', '', $cleaned); // Symboles
        $cleaned = preg_replace('/[\x{1F680}-\x{1F6FF}]/u', '', $cleaned); // Transport
        $cleaned = preg_replace('/[\x{2600}-\x{26FF}]/u', '', $cleaned); // Divers
        $cleaned = preg_replace('/[\x{2700}-\x{27BF}]/u', '', $cleaned); // Dingbats
        $cleaned = preg_replace('/[\x{1F900}-\x{1F9FF}]/u', '', $cleaned); // Symboles supplémentaires

        // Retirer les caractères spéciaux mais garder les espaces
        $cleaned = preg_replace('/[^a-zA-ZÀ-ÿ\s]/', '', $cleaned);

        // Retirer les espaces multiples
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);

        return trim($cleaned);
    }
    public function livreurProfil()
{
    return $this->hasOne(Livreur::class);
}

public function livraisons()
{
    return $this->hasMany(Livraison::class, 'client_id');
}
}
