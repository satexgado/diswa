<?php

/**
 * Created by Reliese Model.
 * Date: Sun, 26 Aug 2018 22:11:20 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;

/**
 * Class Personne
 * 
 * @property int $id
 * @property int $user_id
 * @property string $nom
 * @property string $ville
 * @property string $numero_piece
 * @property string $prenom
 * @property string $type_piece
 * @property string $adresse
 * @property string $telephone
 * @property string $email
 * @property int $age
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $deleted_at
 * 
 * @property \App\Models\User $user
 * @property \Illuminate\Database\Eloquent\Collection $clients
 *
 * @package App\Models
 */
class Personne extends Eloquent
{
	use \Illuminate\Database\Eloquent\SoftDeletes;

	protected $casts = [
		'user_id' => 'int',
		'age' => 'int'
	];

	protected $fillable = [
		'user_id',
		'nom',
		'ville',
		'numero_piece',
		'prenom',
		'type_piece',
		'adresse',
		'telephone',
		'email',
		'age'
	];

	public function user()
	{
		return $this->belongsTo(\App\Models\User::class);
	}

	public function clients()
	{
		return $this->hasMany(\App\Models\Client::class);
	}
}
