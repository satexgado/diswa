<?php

/**
 * Created by Reliese Model.
 * Date: Sat, 08 Sep 2018 11:43:38 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;

/**
 * Class Tarification
 * 
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $deleted_at
 * @property int $id
 * @property string $prix
 * @property string $type
 * @property int $min
 * @property int $max
 *
 * @package App\Models
 */
class Tarification extends Eloquent
{
	//use \Illuminate\Database\Eloquent\SoftDeletes;
	protected $table = 'tarification';

	protected $casts = [
		'min' => 'int',
		'max' => 'int'
	];

	protected $fillable = [
		'prix',
		'type',
		'min',
		'max',
		'depart',
		'arrivee'
	];
}
