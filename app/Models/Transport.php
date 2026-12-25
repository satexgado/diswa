<?php

/**
 * Created by Reliese Model.
 * Date: Sun, 26 Aug 2018 22:11:21 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;

/**
 * Class Transport
 * 
 * @property int $id
 * @property int $user_id
 * @property int $client_id
 * @property int $confirmer
 * @property string $depart
 * @property string $arrivee
 * @property string $type
 * @property int $place
 * @property \Carbon\Carbon $date
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $deleted_at
 * 
 * @property \App\Models\Client $client
 * @property \App\Models\User $user
 *
 * @package App\Models
 */
class Transport extends Eloquent
{
	use \Illuminate\Database\Eloquent\SoftDeletes;

	protected $casts = [
		'user_id' => 'int',
		'client_id' => 'int',
		'confirmer' => 'int',
		'place' => 'int'
	];

	protected $dates = [
		'date',
	];

	protected $fillable = [
		'user_id',
		'client_id',
		'confirmer',
		'depart',
		'arrivee',
		'type',
		'place',
		'date',
		'prix'
	];

	public function client()
	{
		return $this->belongsTo(\App\Models\Client::class);
	}

	public function user()
	{
		return $this->belongsTo(\App\Models\User::class);
	}
}
