<?php

/**
 * Created by Reliese Model.
 * Date: Sun, 26 Aug 2018 22:11:20 +0000.
 */

namespace App\Models;

use Reliese\Database\Eloquent\Model as Eloquent;

/**
 * Class LogActivity
 * 
 * @property int $id
 * @property int $user
 * @property string $description
 * @property string $objet_type
 * @property int $objet_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $deleted_at
 * 
 *
 * @package App\Models
 */
class LogActivity extends Eloquent
{
	use \Illuminate\Database\Eloquent\SoftDeletes;

	protected $casts = [
		'user_id' => 'int',
		'objet_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'description',
		'objet_type',
		'objet_id'
	];

	public function user()
	{
		return $this->belongsTo(\App\Models\User::class);
	}
}
