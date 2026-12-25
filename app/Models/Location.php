<?php

/**
 * Created by Reliese Model.
 * Date: Sun, 26 Aug 2018 22:11:20 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;

/**
 * Class Location
 * 
 * @property int $id
 * @property int $client_id
 * @property int $vehicule_id
 * @property int $confirmer
 * @property string $region
 * @property \Carbon\Carbon $date_deb
 * @property \Carbon\Carbon $date_fin
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $deleted_at
 * 
 * @property \App\Models\Client $client
 * @property \App\Models\Vehicule $vehicule
 *
 * @package App\Models
 */
class Location extends Eloquent
{
	use \Illuminate\Database\Eloquent\SoftDeletes;

	protected $casts = [
		'client_id' => 'int',
		'vehicule_id' => 'int',
		'confirmer' => 'int'
	];

	protected $dates = [
		'date_deb',
		'date_fin'
	];

	protected $fillable = [
		'client_id',
		'vehicule_id',
		'prix',
		'confirmer',
		'region',
		'date_deb',
		'date_fin'
	];

	public function client()
	{
		return $this->belongsTo(\App\Models\Client::class);
	}

	public function vehicule()
	{
		return $this->belongsTo(\App\Models\Vehicule::class);
	}
}
