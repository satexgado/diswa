<?php

/**
 * Created by Reliese Model.
 * Date: Sun, 26 Aug 2018 22:11:20 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;

/**
 * Class Client
 * 
 * @property int $id
 * @property int $personne_id
 * @property string $code
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property \App\Models\Personne $personne
 * @property \Illuminate\Database\Eloquent\Collection $locations
 * @property \Illuminate\Database\Eloquent\Collection $transports
 *
 * @package App\Models
 */
class Client extends Eloquent
{
	protected $casts = [
		'personne_id' => 'int'
	];

	protected $fillable = [
		'personne_id',
		'code'
	];

	public function personne()
	{
		return $this->belongsTo(\App\Models\Personne::class);
	}

	public function locations()
	{
		return $this->hasMany(\App\Models\Location::class);
	}

	public function transports()
	{
		return $this->hasMany(\App\Models\Transport::class);
	}
}
