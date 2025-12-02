<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Panel;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'age',
        'gender',
        'address',
        'phone_number',
        'profile_photo_path',
        'bio',
        'facebook_link',
        'instagram_link',
        'budget_range',
        'accommodation',
        'restaurant_preferences',
        'church_visits',
        'user_classification',
        'activity_preferences',
        'personality',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // Allow only admins to access the admin panel
        if ($panel->getId() === 'admin') {
            return $this->role === 'admin';
        }

        // Allow business users to access the business panel
        if ($panel->getId() === 'business') {
            return $this->role === 'business';
        }

        // Prevent anyone else from accessing any panel
        return false;
    }

    //Business Review
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    
    // User Review
    public function userReviews()
    {
        return $this->hasMany(UserReview::class, 'reviewed_user_id');
    }

    
    public function givenUserReviews()
    {
        return $this->hasMany(UserReview::class, 'reviewer_id');
    }


    public function favorites()
    {
        return $this->belongsToMany(Business::class, 'favorites')->withTimestamps();
    }

    public function visitedPlaces()
    {
        return $this->belongsToMany(Business::class, 'visited_places')->withTimestamps();
    }

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class);
    }

    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo_path) {
            return asset('storage/' . $this->profile_photo_path);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name);
    }




}
