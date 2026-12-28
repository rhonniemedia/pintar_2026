<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoreSchool extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'core_schools';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = ['id'];

    protected $casts = [
        'establishment_date' => 'date',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static();
    }

    // ========================================================================
    // RELASI PENANDATANGAN SURAT
    // ========================================================================

    public function headmaster(): BelongsTo
    {
        return $this->belongsTo(Data::class, 'headmaster_staff_id');
    }

    public function studentAffairsDeputy(): BelongsTo
    {
        return $this->belongsTo(Data::class, 'student_affairs_deputy_staff_id');
    }

    public function administrationCoordinator(): BelongsTo
    {
        return $this->belongsTo(Data::class, 'administration_coordinator_staff_id');
    }

    // ========================================================================
    // DATA TANDA TANGAN LAPORAN
    // ========================================================================

    public function penandatangan(): \Illuminate\Support\Collection
    {
        $buat = function (?Data $staff, ?string $status, string $jabatan) {
            $awalan = ['plt' => 'Plt. ', 'plh' => 'Plh. '][$status] ?? '';

            return (object) [
                'jabatan' => $awalan . $jabatan,
                'nama'    => $staff?->name_with_title,
                'nip'     => $staff?->vault?->nip, // didekripsi oleh accessor DataVault
            ];
        };

        $this->loadMissing([
            'headmaster.vault',
            'studentAffairsDeputy.vault',
            'administrationCoordinator.vault',
        ]);

        return collect([
            'kepala_sekolah' => $buat($this->headmaster, $this->headmaster_status, 'Kepala Sekolah'),
            'waka_kesiswaan' => $buat($this->studentAffairsDeputy, $this->student_affairs_deputy_status, 'Waka Kesiswaan'),
            'ka_tu'          => $buat($this->administrationCoordinator, $this->administration_coordinator_status, $this->administration_coordinator_title ?: 'Koordinator Tata Usaha'),
        ]);
    }
}
