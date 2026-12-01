<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // User Types Constants
    const TYPE_USER = 'user';
    const TYPE_ADMIN = 'admin';
    const TYPE_AGENT = 'agent';
    const TYPE_BLOG_EDITOR = 'blog_editor';

    protected $fillable = [
        'user_type',
        'first_name',
        'last_name',
        'email',
        'phone',
        'profile_image',
        'date_of_birth',
        'gender',
        'customer_tier',
        'status',
        'password',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'total_bookings',
        'total_spent',
        'average_spending',
        'last_activity',
        'employee_id',
        'hire_date',
        'department',
        'commission_rate',
        'total_sales',
        'total_commission',
        'email_notifications',
        'sms_notifications',
        'marketing_emails',
        'internal_notes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'last_activity' => 'datetime',
        'total_spent' => 'decimal:2',
        'average_spending' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'email_notifications' => 'boolean',
        'sms_notifications' => 'boolean',
        'marketing_emails' => 'boolean',
    ];

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    public function getProfileImageUrlAttribute()
    {
        return $this->profile_image
            ? asset('public/assets/images/' . $this->profile_image)
            : 'https://placehold.co/400';
    }

    // User Type Scopes
    public function scopeCustomers($query)
    {
        return $query->where('user_type', self::TYPE_USER);
    }

    public function scopeAdmins($query)
    {
        return $query->where('user_type', self::TYPE_ADMIN);
    }

    public function scopeAgents($query)
    {
        return $query->where('user_type', self::TYPE_AGENT);
    }

    public function scopeStaff($query)
    {
        return $query->whereIn('user_type', [self::TYPE_ADMIN, self::TYPE_AGENT]);
    }

    // Other Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByTier($query, $tier)
    {
        return $query->where('customer_tier', $tier);
    }

    public function scopeVip($query)
    {
        return $query->where('status', 'vip');
    }

    // User Type Check Methods
    public function isCustomer()
    {
        return $this->user_type === self::TYPE_USER;
    }

    public function isAdmin()
    {
        return $this->user_type === self::TYPE_ADMIN;
    }

    public function isAgent()
    {
        return $this->user_type === self::TYPE_AGENT;
    }

    public function isStaff()
    {
        return in_array($this->user_type, [self::TYPE_ADMIN, self::TYPE_AGENT]);
    }

    public function isBlogEditor()
    {
        return $this->user_type === self::TYPE_BLOG_EDITOR;
    }

    // ── Admin panel roles ───────────────────────────────────────────────────
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /** Admin-panel accounts (everyone who is not a website customer). */
    public function scopePanelUsers($query)
    {
        return $query->where('user_type', '!=', self::TYPE_USER);
    }

    /** May sign in to the admin panel: an administrator, or staff with a role. */
    public function isPanelUser(): bool
    {
        return $this->user_type !== self::TYPE_USER && ($this->isAdmin() || $this->role !== null);
    }

    /** Module keys from config/admin_modules.php this user may open. */
    public function allowedModules(): array
    {
        if ($this->isAdmin()) {
            return array_keys(config('admin_modules.modules', []));
        }
        return $this->user_type === self::TYPE_USER ? [] : ($this->role?->modules() ?? []);
    }

    public function canAccess(string ...$modules): bool
    {
        return (bool) array_intersect($modules, $this->allowedModules());
    }

    /** Where to send this user after login: the first section their role allows. */
    public function homeUrl(): ?string
    {
        foreach ($this->allowedModules() as $key) {
            $route = config("admin_modules.modules.$key.home");
            if ($route && \Illuminate\Support\Facades\Route::has($route)) {
                return route($route);
            }
        }
        return null;
    }

    public function roleLabel(): string
    {
        return $this->role?->name ?? $this->getUserTypeLabel();
    }

    // app/Models/User.php
    public function blogPosts()
    {
        return $this->hasMany(BlogPost::class, 'author_id');
    }

    // Methods
    public function updateBookingStats($newBookingAmount = 0)
    {
        if ($this->isCustomer()) {
            $this->increment('total_bookings');
            $this->increment('total_spent', $newBookingAmount);
            
            // Update average spending
            $this->average_spending = $this->total_spent / $this->total_bookings;
            $this->last_activity = now();
            $this->save();
        }
    }

    public function updateAgentSales($saleAmount = 0)
    {
        if ($this->isAgent() && $this->commission_rate) {
            $this->increment('total_sales');
            $commission = $saleAmount * ($this->commission_rate / 100);
            $this->increment('total_commission', $commission);
            $this->save();
        }
    }

    public function getStatusBadgeClass()
    {
        return match($this->status) {
            'active' => 'status-active',
            'inactive' => 'status-inactive',
            'suspended' => 'status-suspended',
            'vip' => 'status-vip',
            default => 'status-active'
        };
    }

    public function getTierBadgeClass()
    {
        return match($this->customer_tier) {
            'bronze' => 'tier-bronze',
            'silver' => 'tier-silver',
            'gold' => 'tier-gold',
            'platinum' => 'tier-platinum',
            default => 'tier-bronze'
        };
    }

    public function getUserTypeBadgeClass()
    {
        return match($this->user_type) {
            'admin'       => 'badge bg-danger',
            'agent'       => 'badge bg-warning',
            'user'        => 'badge bg-primary',
            'blog_editor' => 'badge bg-success',
            default       => 'badge bg-secondary'
        };
    }

    public function getUserTypeLabel()
    {
        return match($this->user_type) {
            'admin'       => 'Administrator',
            'agent'       => 'Travel Agent',
            'user'        => 'Customer',
            'blog_editor' => 'Blog Editor',
            default       => 'Unknown'
        };
    }
}