<?php

namespace App\Session;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use SessionHandlerInterface;

class CustomDatabaseSessionHandler implements SessionHandlerInterface
{
    protected string $table;
    protected int $minutes;

    public function __construct(string $table, int $minutes)
    {
        $this->table = $table;
        $this->minutes = $minutes;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $session = $this->getQuery()
            ->where('id', $id)
            ->first();

        if ($session) {
            // Check if session is expired
            $lastDate = Carbon::parse($session->tanggal . ' ' . $session->waktu);
            if ($lastDate->addMinutes($this->minutes)->isPast()) {
                $this->destroy($id);
                return '';
            }

            return base64_decode($session->payload ?? '') ?: '';
        }

        return '';
    }

    public function write(string $id, string $data): bool
    {
        $now = Carbon::now();
        $payload = [
            'payload' => base64_encode($data),
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->header('User-Agent'), 0, 500),
            'tanggal' => $now->toDateString(),
            'waktu' => $now->toTimeString(),
        ];

        $exists = $this->getQuery()->where('id', $id)->exists();

        if ($exists) {
            $this->getQuery()->where('id', $id)->update($payload);
        } else {
            $payload['id'] = $id;
            $this->getQuery()->insert($payload);

            // Auto-cleanup: delete oldest 100 when count exceeds 500
            $count = $this->getQuery()->count();
            if ($count > 500) {
                $idsToDelete = $this->getQuery()
                    ->orderBy('tanggal', 'asc')
                    ->orderBy('waktu', 'asc')
                    ->limit(100)
                    ->pluck('id');
                $this->getQuery()->whereIn('id', $idsToDelete)->delete();
            }
        }

        return true;
    }

    public function destroy(string $id): bool
    {
        $this->getQuery()->where('id', $id)->delete();

        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        $cutoff = Carbon::now()->subSeconds($max_lifetime);

        return $this->getQuery()
            ->where(DB::raw("CONCAT(tanggal, ' ', waktu)"), '<', $cutoff->toDateTimeString())
            ->delete();
    }

    protected function getQuery()
    {
        return DB::table($this->table);
    }
}
