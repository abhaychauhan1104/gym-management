<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge_text',
        'title_line1',
        'title_highlight',
        'title_line2',
        'subtitle',
        'btn1_text',
        'btn1_link',
        'btn2_text',
        'btn2_link',
        'stat1_num',
        'stat1_label',
        'stat2_num',
        'stat2_label',
        'stat3_num',
        'stat3_label',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }
            return asset('uploads/hero/' . $this->image);
        }
        return 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=600&auto=format&fit=crop';
    }
}
