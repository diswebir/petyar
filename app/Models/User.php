<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;
    protected $fillable = ['full_name','mobile','username','email','password','is_active','must_change_password','last_login_at','last_login_ip'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array
    {
        return ['password'=>'hashed','is_active'=>'boolean','must_change_password'=>'boolean','last_login_at'=>'datetime'];
    }
    public function roles(): BelongsToMany { return $this->belongsToMany(Role::class,'user_role')->withPivot('assigned_at')->withTimestamps(); }
    public function notifications(): HasMany { return $this->hasMany(\App\Modules\Core\Models\Notification::class)->latest(); }
    public function unreadNotificationsCount(): int { return $this->notifications()->unread()->count(); }
    public function customer(): HasOne { return $this->hasOne(Customer::class); }
    public function doctor(): HasOne { return $this->hasOne(Doctor::class); }
    public function hasRole(string $slug): bool { return $this->roles->contains('slug',$slug); }
    public function primaryRoleSlug(): ?string { return $this->roles->first()?->slug; }
    public function hasPermission(string $slug): bool
    {
        return app(\App\Modules\Auth\Services\PermissionService::class)->userHasPermission($this, $slug);
    }
    public function assignRole(string $slug): void
    {
        $role = Role::where('slug',$slug)->firstOrFail();
        $this->roles()->syncWithoutDetaching([$role->id => ['assigned_at'=>now()]]);
        $this->unsetRelation('roles');
        app(\App\Modules\Auth\Services\PermissionService::class)->forgetRole($role->id);
    }
    public function dashboardPath(): string
    {
        return match($this->primaryRoleSlug()) {
            'doctor' => '/doctor/dashboard',
            'customer' => '/customer/dashboard',
            default => '/admin/dashboard',
        };
    }
}
