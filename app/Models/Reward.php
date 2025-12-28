<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    protected $fillable = [
        'user_id',
        'points',
        'description',
    ];

    // Define the relationship with the User model
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    protected static function booted()
    {
        // 1. Logic executed *after* a new reward is created: Add points
        static::created(function (self $reward) {
            // Use increment for atomic update
            $reward->user->increment('points', $reward->points);
        });

        // 3. Logic executed *after* a reward is updated: Correct points balance
        static::updated(function (self $reward) {
            // Get the original (old) values before the update
            $oldPoints = $reward->getOriginal('points');
            $oldUserId = $reward->getOriginal('user_id');

            // --- 1. Reverse the Old Transaction ---
            if ($oldUserId) {
                $oldUser = \App\Models\User::find($oldUserId);
                if ($oldUser) {
                    // Subtract the old points from the old user, preventing negative balance
                    $oldUser->points = max(0, $oldUser->points - $oldPoints);
                    $oldUser->save();
                }
            }

            // --- 2. Apply the New Transaction ---
            // Add the new points to the current user (which might be the same user or a new one)
            $reward->user->increment('points', $reward->points);
        });

        // 2. Logic executed *after* a reward is deleted: Subtract points
        static::deleted(function (self $reward) {
            // Get the user instance
            $user = $reward->user;
            if ($user) {
                // Calculate new points with a safety check to prevent negative balances
                $newPoints = $user->points - $reward->points;
                $user->points = max(0, $newPoints); // Ensures points never go below 0
                $user->save();
            }
        });
    }
}
