<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $fillable = ['profile_key', 'name', 'npsn', 'nss', 'accreditation', 'address', 'postal_code', 'phone', 'email', 'website', 'principal_name', 'principal_photo_path', 'principal_message', 'history', 'vision', 'mission', 'facilities', 'organization_structure', 'logo_path', 'hero_image_path'];

    protected function casts(): array
    {
        return ['mission' => 'array', 'facilities' => 'array', 'organization_structure' => 'array'];
    }
}
