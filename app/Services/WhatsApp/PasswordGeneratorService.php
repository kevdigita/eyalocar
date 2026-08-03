<?php

namespace App\Services\WhatsApp;

class PasswordGeneratorService
{
    /**
     * Génère un mot de passe sécurisé et mémorisable
     * Format : Mot-Nombre-Symbole (ex: Lion2024!)
     *
     * @return string
     */
    public function generateMemorablePassword(): string
    {
        $words = [
            'Lion', 'Aigle', 'Tigre', 'Requin', 'Faucon',
            'Lune', 'Soleil', 'Etoile', 'Ocean', 'Mont',
            'Rose', 'Jade', 'Saphir', 'Rubis', 'Perle',
            'Chef', 'Roi', 'Prince', 'Elite', 'Champion',
            'Eclair', 'Tonnerre', 'Foudre', 'Tempete', 'Vent',
        ];

        $symbols = ['!', '@', '#', '$', '*', '+'];

        $word = $words[array_rand($words)];
        $number = rand(1000, 9999);
        $symbol = $symbols[array_rand($symbols)];

        return $word . $number . $symbol;
    }

    /**
     * Génère un mot de passe totalement aléatoire (plus sécurisé)
     *
     * @param int $length
     * @return string
     */
    public function generateRandomPassword(int $length = 12): string
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%*+';
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $password;
    }

    /**
     * Génère un PIN à 4 chiffres
     *
     * @return string
     */
    public function generatePIN(): string
    {
        return str_pad((string)rand(1000, 9999), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Valide la force d'un mot de passe
     *
     * @param string $password
     * @return array
     */
    public function validatePasswordStrength(string $password): array
    {
        $strength = [
            'score' => 0,
            'feedback' => [],
            'is_strong' => false,
        ];

        // Longueur minimum
        if (strlen($password) >= 8) {
            $strength['score'] += 25;
        } else {
            $strength['feedback'][] = 'Au moins 8 caractères requis';
        }

        // Majuscule
        if (preg_match('/[A-Z]/', $password)) {
            $strength['score'] += 25;
        } else {
            $strength['feedback'][] = 'Au moins une majuscule requise';
        }

        // Minuscule
        if (preg_match('/[a-z]/', $password)) {
            $strength['score'] += 25;
        } else {
            $strength['feedback'][] = 'Au moins une minuscule requise';
        }

        // Chiffre
        if (preg_match('/[0-9]/', $password)) {
            $strength['score'] += 15;
        } else {
            $strength['feedback'][] = 'Au moins un chiffre requis';
        }

        // Caractère spécial
        if (preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            $strength['score'] += 10;
        }

        $strength['is_strong'] = $strength['score'] >= 75;

        return $strength;
    }
}
