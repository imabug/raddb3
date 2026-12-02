<?php

namespace App\Models;

use App\Enums\Status;
use Carbon\CarbonImmutable;
use Database\Factories\MachineFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[UseFactory(MachineFactory::class)]
class Machine extends Model implements HasMedia
{
    /** @use HasFactory<MachineFactory> */
    use HasFactory;

    use InteractsWithMedia;
    use SoftDeletes;

    /**
     * Eager loaded relationships
     * Warniing: Don't eager load the testDate() relationship.  It might seems like a good
     * idea, but this will cause a recursive loop because the TestDate model
     * is eager loading the machine() relationship
     * Probably should just load the relationships as needed instead of doing
     * automatic eager loading
     *
     * @var array
     */
    protected $with = [
        'facility',
        'location',
        'modality',
        'manufacturer',
        // 'tube',
        //        'opnote',
    ];

    /**
     * Attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'facility_id',
        'location_id',
        'modality_id',
        'manufacturer_id',
        'description',
        'vend_site_id',
        'model',
        'serial_number',
        'manuf_date',
        'install_date',
        'remove_date',
        'room',
        'machine_status',
        'software_version',
        'pacs_station',
        'notes',
        'op_notes',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'machine_status' => Status::class,
            'op_notes' => 'array',
            'created_at' => 'datetime',
            'deleted_at' => 'datetime',
            'updated_at' => 'datetime',
            'manuf_date' => 'date:Y-m-d',
            'install_date' => 'date:Y-m-d',
            'remove_date' => 'date:Y-m-d',
        ];
    }

    /**
     * Accessors to append to the model.
     *
     * @var array<string>
     */
    protected $appends = ['age', 'survey_status'];

    public function registerMediaCollections(?Media $media = null): void
    {
        $this->addMediaCollection('machine_photos')
            ->useDisk('MachinePhotos');
    }

    /*
     * Relationships
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function modality(): BelongsTo
    {
        return $this->belongsTo(Modality::class);
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function tube(): HasMany
    {
        return $this->hasMany(Tube::class);
    }

    public function tubes(): HasMany
    {
        return $this->hasMany(Tube::class);
    }

    public function opNote(): HasMany
    {
        return $this->hasMany(OpNote::class);
    }

    public function testDate(): HasMany
    {
        return $this->hasMany(TestDate::class);
    }

    public function thisyear(): HasMany
    {
        return $this->hasMany(ThisYearView::class);
    }

    public function lastyear(): HasMany
    {
        return $this->hasMany(LastYearView::class);
    }

    public function surveySchedule(): HasOne
    {
        return $this->hasOne(SurveyScheduleView::class, 'id');
    }

    /*
     * Scopes
     */

    /**
     * Scope function to return active machines
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('machine_status', Status::Active);
    }

    /**
     * Scope function to return inactive machines
     */
    #[Scope]
    protected function inactive(Builder $query): void
    {
        $query->where('machine_status', Status::Inactive);
    }

    /**
     * Scope function to return removed machines
     */
    #[Scope]
    protected function removed(Builder $query): void
    {
        $query->where('machine_status', Status::Removed);
    }

    /**
     * Scope function to return test equipment
     */
    #[Scope]
    protected function testEquipment(Builder $query): void
    {
        // If the modality_id for test equipment is something other than 19
        // change the value in the where clause appropriately
        $query->where('modality_id', 19);
    }

    /**
     * Scope function to exclude test equipment
     */
    #[Scope]
    protected function noTestEquipment(Builder $query): void
    {
        // If the modality_id for test equipment is something other than 19
        // change the value in the where clause appropriately
        $query->where('modality_id', '<>', 19);
    }
    /*
     * Mutators
     */

    /**
     * Add an age attribute based on either install or manufacture date.
     */
    protected function age(): Attribute
    {
        // Calculate the age of the unit based on manuf_date or install_date
        return Attribute::make(
            get: function ($value, $attributes) {
                if (! is_null($attributes['manuf_date'])) {
                    return CarbonImmutable::createFromFormat('Y-m-d', $attributes['manuf_date'])->age;
                } elseif (! is_null($attributes['install_date'])) {
                    return CarbonImmutable::createFromFormat('Y-m-d', $attributes['install_date'])->age;
                }
            },
        );
    }

    /**
     * Add a survey status attribute based on the most recent survey date
     */
    protected function surveyStatus(): Attribute
    {
        // Get the most recent survey date for the machine
        return Attribute::make(
            get: function ($value, $attributes) {
                $today = CarbonImmutable::today();
                $t = TestDate::without('machine')
                    ->where('machine_id', $attributes['id'])
                    ->latest()
                    ->first();
                if (is_null($t)) {
                    return Status::Pending;
                } else {
                    $testDate = $t->test_date;
                    $days = $testDate->diff($today)->format('%a');
                    if ($days < 335) {
                        $status = ($testDate > $today) ? Status::Scheduled : Status::Current;
                    } elseif (($days >= 335) && ($days < 365)) {
                        $status = Status::Due30d;
                    } elseif (($days >= 365) && ($days < 395)) {
                        $status = Status::Overdue13m;
                    } elseif ($days > 395) {
                        $status = Status::Overdue;
                    } else {
                        $status = Status::NeedInfo;
                    }
                }

                return $status;
            },
        );
    }
}
