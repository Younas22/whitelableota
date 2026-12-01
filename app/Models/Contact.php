<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'service',
        'subject',
        'message',
        'status',
        'priority',
        'replied_at',
        'archived_at',
        'admin_notes',
    ];

    protected $casts = [
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'replied_at'  => 'datetime',
        'archived_at' => 'datetime',
    ];

    public const STATUSES = ['new' => 'New', 'read' => 'Read', 'replied' => 'Replied'];
    public const PRIORITIES = ['normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'];

    public function replies()
    {
        return $this->hasMany(ContactReply::class)->latest();
    }

    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        return strtoupper(mb_substr($parts[0] ?? '?', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
    }

    // Scope to get new contacts
    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    // Scope to get read contacts
    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    // Scope to get replied contacts
    public function scopeReplied($query)
    {
        return $query->where('status', 'replied');
    }

    // Mark as read
    public function markAsRead()
    {
        $this->update(['status' => 'read']);
    }

    // Mark as replied
    public function markAsReplied()
    {
        $this->update(['status' => 'replied']);
    }
}