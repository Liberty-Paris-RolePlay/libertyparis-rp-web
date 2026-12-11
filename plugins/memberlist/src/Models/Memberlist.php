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
class Memberlist extends Model
{

    use HasTablePrefix;


    protected $table = 'users';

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
        'email',
        'role_id',
        'money',
        'game_id',
        'avatar',
        'last_login_ip',
        'last_login_at',
        'is_banned',
    ];


     // erstelle eine relation zu tabelle users
     public function roles()
     {
         return $this->belongsTo(Roles::class, 'role_id');
         //assuming your user model name is User and both models are in the same namespace. if not, adjust according to your structure. 
     }

     // erstelle eine relation zu tabelle users
     public function bans()
     {
         return $this->belongsTo(Bans::class, 'id', 'user_id');
         //assuming your user model name is User and both models are in the same namespace. if not, adjust according to your structure. 
     }
   

   
}
