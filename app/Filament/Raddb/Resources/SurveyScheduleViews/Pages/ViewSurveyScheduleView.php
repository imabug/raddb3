<?php

namespace App\Filament\Raddb\Resources\SurveyScheduleViews\Pages;

use App\Filament\Raddb\Resources\SurveyScheduleViews\SurveyScheduleViewResource;
use App\Filament\Raddb\Resources\TestDates\Actions\AddReportAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSurveyScheduleView extends ViewRecord
{
    protected static string $resource = SurveyScheduleViewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AddReportAction::make(),
        ];
    }
}
