<?php

/**
 * Created by Reliese Model.
 * Date: Sun, 26 Aug 2018 22:11:21 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;

/**
 * Class Vehicule
 * 
 * @property int $id
 * @property int $user_id
 * @property string $image
 * @property string $libelle
 * @property string $modele
 * @property int $porte
 * @property int $siege
 * @property string $volume
 * @property string $boite_vitesse
 * @property string $climatisation
 * @property string $prix
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $deleted_at
 * 
 * @property \App\Models\User $user
 * @property \Illuminate\Database\Eloquent\Collection $locations
 *
 * @package App\Models
 */
class Vehicule extends Eloquent
{
	use \Illuminate\Database\Eloquent\SoftDeletes;

	protected $casts = [
		'user_id' => 'int',
		'porte' => 'int',
		'siege' => 'int'
	];

	protected $fillable = [
		'user_id',
		'image',
		'libelle',
		'modele',
		'porte',
		'siege',
		'volume',
		'boite_vitesse',
		'climatisation',
		'prix',
		'type',
		'immatriculation'
	];

	public function user()
	{
		return $this->belongsTo(\App\Models\User::class);
	}

	public function locations()
	{
		return $this->hasMany(\App\Models\Location::class);
	}
}
