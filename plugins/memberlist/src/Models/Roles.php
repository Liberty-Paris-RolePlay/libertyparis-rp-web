<?php

namespace Azuriom\Plugin\Memberlist\Models;


use Azuriom\Models\Traits\HasTablePrefix;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $answer
 * @property int $position
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Roles extends Model
{

    use HasTablePrefix;


    protected $table = 'roles';

    /**
     * The table prefix associated with the model.
     *
     * @var string
     */
    protected $prefix = '';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 
        'id',
    ];


   

   
}
