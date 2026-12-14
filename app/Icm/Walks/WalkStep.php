<?php

namespace App\Icm\Walks;

/**
 * One item of a walk's script. Its turn is its position in the file's script, counting from 1, so the owner can count
 * lines to find it. A customer text carries the words, a wait carries minutes, and a booking carries the time to book
 * or null for the earliest time offered.
 */
readonly class WalkStep
{
    /**
     * The longest digit string that casts to an integer without overflow (PHP_INT_MAX has 19 digits).
     */
    private const MAX_SAFE_DIGITS = 18;

    /**
     * @param  list<WalkCheck>  $checks
     */
    public function __construct(
        public int $turn,
        public WalkStepKind $kind,
        public ?string $says,
        public ?int $waitMinutes,
        public ?string $booksAt,
        public array $checks,
    ) {}

    /**
     * A wait as written ("20 minutes", "2 hours", "1 day") in minutes, or null when it is not a whole number of
     * minutes, hours or days. A wait too long to count in an integer comes back as PHP_INT_MAX, so the walk file
     * check refuses it with the same over-the-limit line as any other wait that is too long.
     */
    public static function waitMinutes(string $text): ?int
    {
        if (preg_match('/^\s*(\d+)\s+(minute|hour|day)s?\s*$/i', $text, $matches) !== 1) {
            return null;
        }

        $digits = ltrim($matches[1], '0');
        $minutesPerUnit = match (strtolower($matches[2])) {
            'minute' => 1,
            'hour' => 60,
            default => 1440,
        };

        if (strlen($digits) > self::MAX_SAFE_DIGITS || (int) $digits > intdiv(PHP_INT_MAX, $minutesPerUnit)) {
            return PHP_INT_MAX;
        }

        return (int) $digits * $minutesPerUnit;
    }
}
