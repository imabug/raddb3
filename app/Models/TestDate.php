<?php

namespace App\Models;

use App\Enums\Status;
use Database\Factories\TestDateFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class TestDate extends Model implements HasMedia
{
    /** @use HasFactory<TestDateFactory> */
    use HasFactory;

    use InteractsWithMedia;
    use SoftDeletes;

    /**
     * Eager loaded relationships
     *
     * @var array
     */
    protected $with = [
        'machine',
        'testType',
    ];

    /**
     * Attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'machine_id',
        'test_type_id',
        'test_date',
        'accession',
        'notes',
    ];

    /*
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'test_date' => 'datetime',
            'created_at' => 'datetime',
            'deleted_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(?Media $media = null): void
    {
        $this->addMediaCollection('survey_reports')
            ->useDisk('SurveyReports');
    }

    /*
     * Relationships
     */
    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function testType(): BelongsTo
    {
        return $this->belongsTo(TestType::class);
    }

    public function thisYear(): HasOne
    {
        return $this->hasOne(ThisYearView::class, 'survey_id');
    }

    public function lastYear(): HasOne
    {
        return $this->hasOne(LastYearView::class, 'survey_id');
    }

    public function user(): BelongsToMany
    {
        return $this->belongsToMany(
            related: User::class,
            table: 'testdate_user',
            foreignPivotKey: 'testdate_id',
            relatedPivotKey: 'user_id')
            ->withTimestamps()
            ->using(TestDateUser::class)
            ->chaperone('user', 'testDate');
    }

    public function testDateUser(): HasMany
    {
        return $this->hasMany(TestDateUser::class, foreignKey: 'testdate_id');
    }

    /**
     * Scope function to return the test date year
     */
    #[Scope]
    protected function year(Builder $query, int $y): void
    {
        $query->whereYear('test_date', '=', $y);
    }

    /**
     * Scope function to return pending test dates (scheduled after the current date).
     */
    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->where('test_date', '>=', date('Y-m-d'));
    }

    /**
     * Scope function to return the n most recent routine annual survey test dates.
     *
     * @param  int  $n
     */
    #[Scope]
    protected function recent(Builder $query, $n): void
    {
        $query->where('test_type_id', 1)
            ->orderby('test_date', 'desc')
            ->limit($n);
    }

    /**
     * Scope function to return surveys for active machines.
     */
    #[Scope]
    protected function activeMachines(Builder $query): void
    {
        $query->whereHas('machine', function ($q) {
            $q->where('machine_status', Status::Active);
        });
    }
}
