<?php

namespace App\Traits;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait BasemodelTrait
{
    /**
     * @return bool
     */

    protected function has_uuid(): bool
    {
        return false;
    }

    protected static function booted()
    {
        if (method_exists(static::class, 'localBooted')) {
            static::localBooted();
        }

        static::creating(function ($data) {
            if ($data->has_uuid()) {
                $data->attributes['uuid'] = Str::uuid();
            }
        });
    }

    public function scopeByUuid($query, $uuid)
    {
        if ($this->has_uuid()) {
            return $query->where('uuid', $uuid);
        }

        return null;
    }

    public function getByUuid($uuid, $orFail = false)
    {
        if ($this->has_uuid()) {
            $query = $this->where('uuid', $uuid);
            if ($orFail) {
                return $query->firstOrFail();
            } else {
                return $query->first();
            }
        }

        return null;
    }

    // public function setCreatedAtAttribute($value)
    // {
    //     $this->attributes['created_at'] = time_by_location_time_zone();
    // }

    // public function setUpdatedAtAttribute($value)
    // {
    //     $this->attributes['updated_at'] = time_by_location_time_zone();
    // }
}
