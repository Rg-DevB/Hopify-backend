<?php

namespace App\Modules\Patient\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;
use App\Shared\Traits\BelongsToTenant;
use Illuminate\Support\Str;
use App\Shared\Enums\BloodType;
use App\Shared\Enums\Gender;
use App\Modules\Patient\Models\Allergy;
use App\Modules\Patient\Models\MedicalAntecedent;
use App\Modules\Patient\Models\PatientContact;
use App\Modules\Patient\Models\PatientInsurance;


class Patient extends Model
{
    use HasFactory, HasUuids, SoftDeletes, BelongsToTenant;

    protected $primaryKey = 'uuid'; // Re-passage à uuid
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        // Explicit uuid assignment is supported (imports, fixtures);
        // HasUuids only generates one when none is provided. API
        // input never reaches this model unvalidated (FormRequest + DTO).
        'uuid',
        'tenant_id',
        'user_id',
        'mrn',
        'fname',
        'lname',
        'dob',
        'gender',
        'blood_type',
        'phone',
        'email',
        'address',
        'city',
        'nationality',
        'is_deceased',
        'deceased_at',
        'metadata',
    ];

    protected $casts = [
        'dob' => 'date',
        'is_deceased' => 'boolean',
        'deceased_at' => 'datetime',
        'metadata' => 'json',
        'address' => 'json',
        'gender' => Gender::class,
        'blood_type' => BloodType::class,
    ];

    protected static function booted(): void
    {
        // MRN is NOT NULL in the schema: always generate one when
        // the caller (action, factory, seeder) did not provide it.
        static::creating(function (Patient $patient) {
            if (empty($patient->mrn)) {
                $patient->mrn = 'PAT-' . date('Ym') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    // --- Relations ---


    public function contacts(): HasMany
    {
        return $this->hasMany(PatientContact::class, 'patient_uuid', 'uuid');
    }

    public function insurances(): HasMany
    {
        return $this->hasMany(PatientInsurance::class, 'patient_uuid', 'uuid');
    }

    public function allergies(): HasMany
    {
        return $this->hasMany(Allergy::class, 'patient_uuid', 'uuid')->where('is_active', true);
    }

    public function antecedents(): HasMany
    {
        return $this->hasMany(MedicalAntecedent::class, 'patient_uuid', 'uuid');
    }

    // --- Accessors ---

    public function getFullNameAttribute(): string
    {
        return "{$this->fname} {$this->lname}";
    }
    public function getAgeAttribute(): ?int 
    {
        return $this->dob ? $this->dob->age : null;
    }

    // --- Scopes ---

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function($q) use ($term) {
            $q->where('fname', 'like', "%{$term}%")
              ->orWhere('lname', 'like', "%{$term}%")
              ->orWhere('mrn', 'like', "%{$term}%");
        });
    }

    public function scopeAlive(Builder $q): Builder { return $q->where('is_deceased', false); }
}
