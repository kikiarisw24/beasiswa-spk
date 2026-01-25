<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'kode_beasiswa',
        'nama_beasiswa',
        'tahun',
        'kuota',
        'status',
        'deskripsi', // tambahkan jika belum ada
        'tanggal_mulai', // tambahkan jika belum ada
        'tanggal_selesai', // tambahkan jika belum ada
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function participants()
    {
        return $this->belongsToMany(
            Participant::class,
            'participant_scholarships'
        );
    }

    public function participantScholarships()
    {
        return $this->hasMany(ParticipantScholarship::class);
    }

    /**
     * Helper: Cek apakah beasiswa aktif/dibuka
     */
    public function isActive()
    {
        return $this->status === 'active' || $this->status === 1;
    }

    /**
     * Helper: Cek apakah masih dalam periode pendaftaran
     */
    public function isOpen()
    {
        if (!$this->isActive()) {
            return false;
        }

        // Jika ada field tanggal_mulai dan tanggal_selesai
        if ($this->tanggal_mulai && $this->tanggal_selesai) {
            return now()->between($this->tanggal_mulai, $this->tanggal_selesai);
        }

        // Jika tidak ada field tanggal, default aktif
        return $this->isActive();
    }

    /**
     * Helper: Sisa hari pendaftaran
     */
    public function daysRemaining()
    {
        if (!$this->tanggal_selesai) {
            return null;
        }

        if (now()->gt($this->tanggal_selesai)) {
            return 0;
        }

        return now()->diffInDays($this->tanggal_selesai, false);
    }

    /**
     * Helper: Status badge
     */
    public function getStatusBadgeAttribute()
    {
        if ($this->isOpen()) {
            return 'Dibuka';
        } elseif ($this->isActive()) {
            return 'Aktif';
        } else {
            return 'Ditutup';
        }
    }

    /**
     * Helper: Cek apakah user sudah daftar
     */
    public function hasUserRegistered($userId)
    {
        return ParticipantScholarship::whereHas('participant', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('scholarship_id', $this->id)
            ->exists();
    }
}
