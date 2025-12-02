<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'business_id', 'rating', 'comment', 'sentiment'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    protected static function booted()
    {
        static::creating(function ($review) {
            if (!empty($review->comment)) {
                $sentimentService = app(\App\Services\SentimentService::class);
                $review->sentiment = $sentimentService->analyze($review->comment);
            }
        });
    
        static::updating(function ($review) {
            if (!empty($review->comment)) {
                $sentimentService = app(\App\Services\SentimentService::class);
                $review->sentiment = $sentimentService->analyze($review->comment);
            }
        });
    }
    

}
