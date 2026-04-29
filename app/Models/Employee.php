<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Employee
 * 
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string|null $phone
 * @property string $department
 * @property string $position
 * @property float $salary
 * @property Carbon $hire_date
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Employee extends Model
{
	use HasFactory;
	protected $table = 'employees';

	protected $casts = [
		'salary' => 'float',
		'hire_date' => 'date'
	];

	protected $fillable = [
		'first_name',
		'last_name',
		'email',
		'phone',
		'department',
		'position',
		'salary',
		'hire_date',
		'status'
	];

	public function getFullNameAttribute()
	{
		return $this->first_name . ' ' . $this->last_name;
	}

	//Scope fot search
	public function scopeSearch($query, $search)
	{
		$query->where('first_name', 'like', "%{$search}%")
			->orWhere('last_name', 'like', "%{$search}%")
			->orWhere('email', 'like', "%{$search}%")
			->orWhere('phone', 'like', "%{$search}%")
			->orWhere('department', 'like', "%{$search}%")
			->orWhere('position', 'like', "%{$search}%")
			->orWhere('salary', 'like', "%{$search}%")
			->orWhere('hire_date', 'like', "%{$search}%")
			->orWhere('status', 'like', "%{$search}%");
	}
	
}
