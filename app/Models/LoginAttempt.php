<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginAttempt extends Model
{
    public const SHORT_BLOCK_THRESHOLD = 3;
    public const LONG_BLOCK_THRESHOLD = 5;
    public const SHORT_BLOCK_MINUTES = 5;
    public const LONG_BLOCK_DAYS = 3;
    protected $fillable = [
        'device_key',
        'ip_address',
        'user_agent',
        'attempts',
        'blocked_until',
    ];

    protected function casts(): array
    {
        return [
            'blocked_until' => 'datetime',
        ];
    }

    public static function deviceKey(string $ip, ?string $userAgent): string
    {
        return hash('sha256', $ip . '|' . ($userAgent ?? ''));
    }

    public static function activeBlock(string $deviceKey): ?self
    {
        $record = self::where('device_key', $deviceKey)->first();
        if (!$record || !$record->blocked_until) {
            return null;
        }

        return $record->blocked_until->isFuture() ? $record : null;
    }

    public static function isBlocked(string $deviceKey): bool
    {
        return self::activeBlock($deviceKey) !== null;
    }

    public static function recordFailedAttempt(string $deviceKey, string $ip, ?string $userAgent): self
    {
        $record = self::firstOrCreate(
            ['device_key' => $deviceKey],
            ['attempts' => 0, 'ip_address' => $ip, 'user_agent' => $userAgent]
        );

        $record->attempts++;
        $record->ip_address = $ip;
        $record->user_agent = $userAgent;

        if ($record->attempts >= self::LONG_BLOCK_THRESHOLD) {
            $record->blocked_until = now()->addDays(self::LONG_BLOCK_DAYS);
        } elseif ($record->attempts >= self::SHORT_BLOCK_THRESHOLD) {
            $record->blocked_until = now()->addMinutes(self::SHORT_BLOCK_MINUTES);
        }

        $record->save();
        self::cleanup();

        return $record;
    }

    public function remainingBlockMinutes(): int
    {
        if (!$this->blocked_until) {
            return 0;
        }

        $seconds = now()->diffInSeconds($this->blocked_until, false);
        if ($seconds <= 0) {
            return 0;
        }

        return (int) max(1, ceil($seconds / 60));
    }

    public function isLongBlock(): bool
    {
        return $this->attempts >= self::LONG_BLOCK_THRESHOLD;
    }

    public function blockDurationLabel(): string
    {
        if ($this->isLongBlock()) {
            return self::LONG_BLOCK_DAYS . ' hari';
        }

        return $this->remainingBlockMinutes() . ' menit';
    }

    /**
     * Auto-cleanup: delete oldest 100 when count exceeds 500.
     */
    public static function cleanup(): void
    {
        if (self::count() > 500) {
            $idsToDelete = self::orderBy('created_at', 'asc')
                ->limit(100)
                ->pluck('id');
            self::whereIn('id', $idsToDelete)->delete();
        }
    }

    public static function resetAttempts(string $deviceKey): void
    {
        self::where('device_key', $deviceKey)->update(['attempts' => 0, 'blocked_until' => null]);
    }
}
