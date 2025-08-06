<?php

namespace App\Models;

use App\Traits\BasemodelTrait;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;

class Basemodel extends Model
{
    use BasemodelTrait;

    protected $guarded = ['id', 'uuid'];

    public function getColumns()
    {
        return Schema::getColumnListing($this->getTable());
    }

}
