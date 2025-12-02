<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use App\Models\Report;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class UploadReport extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static string $view = 'filament.pages.upload-report';
    protected static ?string $navigationLabel = 'Upload Excel Report';
    protected static ?string $title = 'Upload Excel Report';

    public ?array $data = [];
    public $businessReports = [];

    public function mount(): void
    {
        $this->form->fill();
        $this->loadBusinessReports();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('titleInput')
                    ->label('Report Title')
                    ->required(),

                Forms\Components\FileUpload::make('file')
                    ->label('Excel File')
                    ->required()
                    ->acceptedFileTypes([
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'application/vnd.ms-excel'
                    ])
                    ->disk('public')
                    ->directory('admin_reports'),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        if (!empty($data['file'])) {
            // create a report record with admin_file_path
            Report::create([
                'title' => $data['titleInput'],
                'admin_file_path' => $data['file'],
            ]);

            Notification::make()
                ->title('Excel report uploaded successfully!')
                ->success()
                ->send();

            $this->form->fill();
            $this->loadBusinessReports();
        }
    }

    // Load reports uploaded BY BUSINESS OWNERS for the admin to download
    public function loadBusinessReports(): void
    {
        $this->businessReports = Report::whereNotNull('owner_file_path')
            ->orderByDesc('created_at')
            ->get();
    }

    // Download function (admin downloads owner uploads)
    public function downloadReport($filePath)
    {
        if (Storage::disk('public')->exists($filePath)) {
            return response()->download(storage_path('app/public/' . $filePath));
        }
    
        Notification::make()
            ->title('File not found!')
            ->danger()
            ->send();
    }
    
}
