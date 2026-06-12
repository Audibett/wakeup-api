<?php
namespace App\Policies;

use App\Models\Alarm;
use App\Models\User;

class AlarmPolicy
{
    public function view(User $user, Alarm $alarm): bool   { return $user->id === $alarm->user_id; }
    public function update(User $user, Alarm $alarm): bool { return $user->id === $alarm->user_id; }
    public function delete(User $user, Alarm $alarm): bool { return $user->id === $alarm->user_id; }
}