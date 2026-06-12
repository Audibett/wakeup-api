<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanLog extends Model
{
    protected $fillable = ['user_id', 'alarm_id', 'scanned_code', 'success', 'scanned_at'];

    public function alarm() { return $this->belongsTo(Alarm::class); }
}