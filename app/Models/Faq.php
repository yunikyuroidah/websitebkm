<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Faq extends Model
{
    protected $fillable = [
        'user_id',
        'pertanyaan',
        'jawaban',
        'urutan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::saving(function (self $faq): void {
            if ($faq->urutan) {
                $query = self::where('urutan', $faq->urutan);
                if ($faq->exists) {
                    $query->where('id', '!=', $faq->id);
                }
                if ($query->exists()) {
                    throw ValidationException::withMessages([
                        'urutan' => ['Urutan ' . $faq->urutan . ' sudah digunakan oleh FAQ lain. Silakan gunakan nomor urutan yang berbeda.'],
                    ]);
                }
            }

            $validator = Validator::make(
                $faq->attributesToArray(),
                self::validationRules(),
                self::validationMessages()
            );

            if ($validator->fails()) {
                throw ValidationException::withMessages($validator->errors()->toArray());
            }
        });
    }

    public static function validationRules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'pertanyaan' => ['required', 'string', 'min:8', 'max:200'],
            'jawaban' => ['required', 'string', 'min:10', 'max:2000'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:999'],
        ];
    }

    public static function validationMessages(): array
    {
        return [
            'urutan.integer' => 'Urutan harus berupa angka.',
        ];
    }

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan', 'asc');
    }
}
