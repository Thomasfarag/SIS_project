<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\StudentDocument;
use App\Models\StudentNote;
use App\Models\StudentStatusHistory;
use App\Models\SensitiveDataRequest;

class Student extends Authenticatable
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'national_id',
        'reference_number',
        'academic_year',
        'program',
        'phone',
        'college',
        'faculty_id',
        'department_id',
        'user_category',
        'special_category',
        'username',
        'password',
        'status',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function internalNotes(): HasMany
    {
        return $this->hasMany(StudentNote::class)->with('user')->latest();
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(StudentStatusHistory::class, 'student_id')->latest();
    }

    public function sensitiveDataRequests(): HasMany
    {
        return $this->hasMany(SensitiveDataRequest::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(\App\Models\SupportTicket::class);
    }

    /**
     * Profile completion percentage (0–100).
     */
    public function completionPercentage(): int
    {
        $fields = ['name', 'national_id', 'phone', 'academic_year', 'program', 'faculty_id'];
        $filled = collect($fields)->filter(fn($f) => !empty($this->$f))->count();
        $docCount = $this->documents()->where('status', 'verified')->count();
        $total = count($fields) + 2; // +2 for at least 2 verified docs
        return (int) round((($filled + min($docCount, 2)) / $total) * 100);
    }

    /**
     * Missing checklist items.
     */
    public function missingChecklist(): array
    {
        $items = [];
        $fieldLabels = [
            'name'          => 'الاسم الكامل',
            'national_id'   => 'الرقم القومي',
            'phone'         => 'رقم الهاتف',
            'academic_year' => 'الفرقة الدراسية',
            'program'       => 'التخصص / البرنامج',
            'faculty_id'    => 'الكلية',
        ];
        foreach ($fieldLabels as $field => $label) {
            if (empty($this->$field)) {
                $items[] = ['label' => $label];
            }
        }
        // Check for required documents
        $docTypes = ['national_id' => 'بطاقة الرقم القومي', 'personal_photo' => 'الصورة الشخصية'];
        foreach ($docTypes as $type => $label) {
            $doc = $this->documents->where('type', $type)->first();
            if (!$doc) {
                $items[] = ['label' => $label];
            } elseif ($doc->status === 'rejected') {
                $items[] = ['label' => $label, 'status' => 'rejected', 'reason' => $doc->rejection_reason ?? ''];
            }
        }
        return $items;
    }

    /**
     * Display name for faculty — prefers the related model, falls back to the legacy 'college' string.
     */
    public function facultyName(): string
    {
        return $this->faculty?->name ?? $this->college ?? '—';
    }

    /**
     * Display name for department — prefers the related model, falls back to 'program' string.
     */
    public function departmentName(): string
    {
        return $this->department?->name ?? $this->program ?? '—';
    }
}
