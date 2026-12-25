<?php

/**
 * Created by Reliese Model.
 * Date: Sun, 26 Aug 2018 22:11:21 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class User
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $remember_token
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $deleted_at
 * 
 * @property \Illuminate\Database\Eloquent\Collection $log_activities
 * @property \Illuminate\Database\Eloquent\Collection $personnes
 * @property \Illuminate\Database\Eloquent\Collection $roles
 * @property \Illuminate\Database\Eloquent\Collection $trajets
 * @property \Illuminate\Database\Eloquent\Collection $transports
 * @property \Illuminate\Database\Eloquent\Collection $vehicules
 *
 * @package App\Models
 */
class User extends Authenticatable
{
	use \Illuminate\Database\Eloquent\SoftDeletes;
	use Notifiable;

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'email',
		'password',
		'remember_token'
	];

	public function log_activities()
	{
		return $this->hasMany(\App\Models\LogActivity::class, 'user');
	}

	public function personnes()
	{
		return $this->hasMany(\App\Models\Personne::class);
	}

	public function personne()
    {
        return $this->hasOne(\App\Models\Personne::class);
    }

	public function roles()
	{
		return $this->belongsToMany(\App\Models\Role::class)
					->withPivot('id');
	}
	public function role()
    {
        return $this->roles()->first();
    }

    /**
     *
     * @param string|array $roles
     */
    public function authorizeRoles($roles)
    {
        if (is_array($roles)) {
            return $this->hasAnyRole($roles) ||
            abort(401, "Vous n'etes pas autorise.");
        }
        return $this->hasRole($roles) ||
        abort(401,"Vous n'etes pas autorise.");
    }

    /**
     * Check multiple roles
     * @param array $roles
     */
    public function hasAnyRole($roles)
    {
        return null !== $this->roles()->whereIn('name', $roles)->first();
}
    /**
     * Check one role
     * @param string $role
     */
    public function hasRole($role)
    {
        return null !== $this->roles()->where('name', $role)->first();
    }

    /**
     *
     * @param string|array $roles
     */
    public function checkRoles($roles)
    {
        if (is_array($roles)) {
            return $this->hasAnyRole($roles);
        }
        return $this->hasRole($roles);
    }

	public function trajets()
	{
		return $this->hasMany(\App\Models\Trajet::class);
	}

	public function transports()
	{
		return $this->hasMany(\App\Models\Transport::class);
	}

	public function vehicules()
	{
		return $this->hasMany(\App\Models\Vehicule::class);
	}
}
