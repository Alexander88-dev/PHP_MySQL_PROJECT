<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    public const STATUS_PLANNED = 'planned';
    public const STATUS_PURCHASED = 'purchased';

    protected $fillable = [
        'name',
        'category',
        'quantity',
        'status',
        'notes'
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_PLANNED => 'Запланировано',
            self::STATUS_PURCHASED => 'Куплено',
        ];
    }

    public function getStatusLabelAttribute() : string{
        return self::statuses()[$this->status] ?? 'Неизвестный статус';
    }

    public function getStatusBootstrapClassAttribute() : string {
        return match ($this->status){
            self::STATUS_PLANNED => 'secondary',
            self::STATUS_PURCHASED => 'warning',
            default => 'dark',
        };
    }

    public function scopeSearch(
        Builder $query,
        ?string $search
    ): Builder {
        return $query->when(
            $search,
            function (Builder $query) : void {
                $query->where(function(Builder $query): void {
                    $query 
                        ->where('name', 'like', '%{$search}%');
                });
            }
        );
    }

    public function scopeStatus(
        Builder $query,
        ?string $status
    ): Builder {
        return $query->when(
            $status,
            fn(Builder $query, string $status): Builder =>
                $query->where('status', $status)
        );
    }
}
