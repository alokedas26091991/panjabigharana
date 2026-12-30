<?php
declare(strict_types=1);

namespace App\Utility;

use Cake\Utility\Security;

/**
 * Generates and verifies HMAC-signed anti-bot challenges (math question + time trap).
 */
class AntiBot
{
    /**
     * Create a new math challenge and signed token.
     *
     * @return array{question: string, token: string, timestamp: int}
     */
    public static function createChallenge(): array
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        $ts = time();
        $answer = (string)($a + $b);

        return [
            'question' => "Human check: What is {$a} + {$b}?",
            'timestamp' => $ts,
            'token' => self::sign($ts, $answer),
        ];
    }

    /**
     * Verify the submitted challenge token, answer, timestamp, honeypot, and JS token.
     *
     * @param string $tsRaw Submitted timestamp.
     * @param string $token Submitted HMAC token.
     * @param string $answer Submitted math answer.
     * @param string $jsToken Submitted JS token.
     * @param string $honeypot Submitted honeypot field (must be empty).
     * @return string|null Error message if verification fails, or null when valid.
     */
    public static function verify(
        string $tsRaw,
        string $token,
        string $answer,
        string $jsToken,
        string $honeypot
    ): ?string {
        if ($honeypot !== '') {
            return 'Spam detected. Please reload the page and try again.';
        }

        if (!ctype_digit($tsRaw) || $token === '') {
            return 'Security check missing. Please reload the page and try again.';
        }

        $ts = (int)$tsRaw;
        $elapsed = time() - $ts;
        if ($elapsed < 3) {
            return 'Submitted too quickly. Please take a moment and try again.';
        }
        if ($elapsed > 86400) {
            return 'Form expired. Please reload the page and try again.';
        }

        if ($jsToken !== 'pg-' . $tsRaw) {
            return 'Browser verification failed. Please enable JavaScript and reload.';
        }

        $cleanAnswer = trim($answer);
        if (!ctype_digit($cleanAnswer)) {
            return 'Please answer the human check math question correctly.';
        }

        $expected = self::sign($ts, $cleanAnswer);
        if (!hash_equals($expected, $token)) {
            return 'Incorrect answer to the human check question. Please try again.';
        }

        return null;
    }

    private static function sign(int $ts, string $answer): string
    {
        $salt = (string)Security::getSalt();

        return hash_hmac('sha256', $ts . '|' . $answer, $salt);
    }
}
