<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_title',
        'story_text',
        'story_text2',
        'mission_text',
        'vision_text',
        'values_text',
        'established_year',
        'active_members_count',
        'expert_coaches_count',
        'equipment_count',
        'experience_years',
        'story_image',
        'is_active',
    ];

    protected $casts = [
        'active_members_count' => 'integer',
        'expert_coaches_count' => 'integer',
        'equipment_count'      => 'integer',
        'experience_years'     => 'integer',
        'is_active'            => 'boolean',
    ];

    public function getStoryImageUrlAttribute(): string
    {
        if ($this->story_image) {
            if (str_starts_with($this->story_image, 'http')) {
                return $this->story_image;
            }
            return asset('uploads/about/' . $this->story_image);
        }
        return 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=600&auto=format&fit=crop';
    }
}
