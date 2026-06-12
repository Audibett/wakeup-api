<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alarm extends Model
{
    protected $fillable = ['user_id', 'label', 'alarm_time', 'days_of_week', 'is_active'];
    protected $casts = ['days_of_week' => 'array', 'is_active' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
    public function scanTarget() { return $this->hasOne(ScanTarget::class); }
    public function scanLogs() { return $this->hasMany(ScanLog::class); }
}