<?php

namespace App\Filament\Raddb\Resources\TestDates\Schemas;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AddReportForm
{
    public static function make(): array
    {
        return [
            TextInput::make('surveyId')
                ->label('Survey ID')
                ->required()
                ->default(function ($record) {
                    return $record->id ?? null;
                })
                ->integer(true)
                ->numeric()
                ->exists('test_dates', 'id'),
            SpatieMediaLibraryFileUpload::make('surveyReport')
                ->disk('SurveyReports')
                ->collection('survey_reports')
                ->multiple(false)
                ->acceptedFileTypes(['application/pdf'])
                ->preserveFilenames()
                ->moveFiles()
                ->customProperties([
                    // TODO: Figure out how to calculate the file hash
                    // 'hash' => function (TemporaryUploadedFile $file): string {
                    //     return hash_file('sha512', $file->getRealPath(), false);
                    // },
                ]),
        ];
    }
}
