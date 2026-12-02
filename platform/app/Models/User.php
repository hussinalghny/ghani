<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'name_en', 'phone', 'email', 'password', 'city'];

    protected $hidden = ['password', 'remember_token', 'web_session_id'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'balance' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isReseller(): bool
    {
        return $this->role === 'reseller';
    }

    public function isInstructor(): bool
    {
        return $this->role === 'instructor';
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\ResetPasswordAr($token));
    }

    /** يبطل كل جلسات الويب المفتوحة لهذا الحساب (الخروج، تغيير كلمة المرور، تصفير الأجهزة) */
    public function endWebSessions(): void
    {
        $this->forceFill(['web_epoch' => (int) $this->web_epoch + 1, 'web_session_id' => null])->save();
    }

    public function isSupport(): bool
    {
        return $this->role === 'support';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'instructor'], true);
    }

    public function instructorProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Instructor::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')->withPivot(['expires_at', 'completed_at', 'created_at']);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class)->latest('id');
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    /** هل الطالب يملك وصولا فعالا لهذا الكورس؟ */
    public function hasAccessTo(Course $course): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        // الكورسات المجانية المنشورة مفتوحة لأي حساب، بدون ما الإدارة تسجله
        if ($course->is_published && $course->isFree()) {
            return true;
        }

        return $this->isEnrolled($course);
    }

    /** مشترك فعلا (عنده تسجيل ساري) */
    public function isEnrolled(Course $course): bool
    {
        return $this->enrollments()
            ->where('course_id', $course->id)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->exists();
    }

    /** أول ما يفتح درس أو منهج كورس مجاني ينسجل بيه، حتى يطلع بـ«كورساتي» وينحسب تقدمه وشهادته */
    public function ensureFreeEnrollment(Course $course): void
    {
        if (! $this->isAdmin() && $course->is_published && $course->isFree() && ! $this->isEnrolled($course)) {
            app(\App\Services\EnrollmentService::class)->enroll($this, $course, 'free');
        }
    }

    public function watermarkText(): string
    {
        return $this->name.' · '.$this->phone;
    }
}
