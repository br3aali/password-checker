<?php

declare(strict_types=1);

/**
 * Checks whether the given password matches a known common weak password.
 */
function isCommonPassword(string $password): bool
{
    $commonPasswords = [
        'password',
        'p@ssw0rd',
        'p@ssword',
        '123456',
        '12345678',
        'qwerty',
        'qwerty123',
        'admin123',
        'letmein',
        'welcome',
        'password1',
    ];

    return in_array(strtolower($password), $commonPasswords, true);
}

/**
 * Maps a numeric password score to an Arabic strength label.
 */
function determineStrengthLevel(int $score): string
{
    if ($score >= 5) {
        return 'قوية';
    }
    if ($score >= 3) {
        return 'متوسطة';
    }

    return 'ضعيفة';
}

/**
 * Evaluates password strength and returns the level alongside improvement tips.
 *
 * @return array{level: string, tips: list<string>}
 */
function checkPassword(string $password): array
{
    if (isCommonPassword($password)) {
        return [
            'level' => 'ضعيفة',
            'tips' => ['تجنب كلمات المرور الشائعة والمعروفة'],
        ];
    }

    $score = 0;
    $tips = [];

    if (strlen($password) >= 8) {
        $score++;
    } else {
        $tips[] = 'استخدم 8 أحرف على الأقل';
    }

    if (strlen($password) >= 12) {
        $score++;
    } else {
        $tips[] = 'الأفضل 12 حرفاً أو أكثر';
    }

    $patternRules = [
        '/[a-z]/' => 'أضف حرفاً صغيراً',
        '/[A-Z]/' => 'أضف حرفاً كبيراً',
        '/[0-9]/' => 'أضف رقماً',
        '/[^a-zA-Z0-9]/' => 'أضف رمزاً خاصاً',
    ];

    foreach ($patternRules as $pattern => $tip) {
        if (preg_match($pattern, $password) === 1) {
            $score++;
        } else {
            $tips[] = $tip;
        }
    }

    return [
        'level' => determineStrengthLevel($score),
        'tips' => $tips,
    ];
}

/**
 * Picks a single character from a non-empty character set using a CSPRNG.
 */
function pickRandomChar(string $chars): string
{
    $index = random_int(0, strlen($chars) - 1);

    return $chars[$index];
}

/**
 * Shuffles a single-byte string using Fisher-Yates and random_int().
 */
function secureShuffle(string $text): string
{
    $chars = str_split($text);
    for ($i = count($chars) - 1; $i > 0; $i--) {
        $j = random_int(0, $i);
        [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
    }

    return implode('', $chars);
}

/**
 * Generates a cryptographically secure random password containing all character classes.
 */
function generatePassword(int $length = 12): string
{
    $targetLength = max(4, $length);
    $sets = [
        'abcdefghijklmnopqrstuvwxyz',
        'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
        '0123456789',
        '!@#$%^&*',
    ];

    $password = '';
    foreach ($sets as $set) {
        $password .= pickRandomChar($set);
    }

    $allChars = implode('', $sets);
    while (strlen($password) < $targetLength) {
        $password .= pickRandomChar($allChars);
    }

    return secureShuffle($password);
}
