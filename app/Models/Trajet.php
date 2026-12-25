<?php

/**
 * Created by Reliese Model.
 * Date: Sun, 26 Aug 2018 22:11:21 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;

/**
 * Class Trajet
 * 
 * @property int $id
 * @property int $user_d
 * @property int $place
 * @property string $type
 * @property string $depart
 * @property string $arrivee
 * @property string $prix
 * @property \Carbon\Carbon $date
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $deleted_at
 * 
 * @property \App\Models\User $user
 *
 * @package App\Models
 */
class Trajet extends Eloquent
{
	use \Illuminate\Database\Eloquent\SoftDeletes;

	protected $casts = [
		'user_d' => 'int',
		'place' => 'int'
	];

	protected $dates = [
		'date'
	];

	protected $fillable = [
		'user_d',
		'place',
		'type',
		'depart',
		'arrivee',
		'prix',
		'date'
	];

	public function user()
	{
		return $this->belongsTo(\App\Models\User::class, 'user_d');
	}
}
