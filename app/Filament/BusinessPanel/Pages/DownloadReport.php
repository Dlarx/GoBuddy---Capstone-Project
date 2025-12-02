<?php

namespace App\Filament\BusinessPanel\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class DownloadReport extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-down';
    protected static string $view = 'filament.business-panel.pages.download-report';
    protected static ?string $navigationLabel = 'Download Report';
    protected static ?string $title = 'Download & Upload Reports';

    public ?Report $latestReport = null;
    public array|string|null $uploadFile = null;

    public function mount(): void
    {
        // fetch the latest ADMIN report (the one owners should download)
        $this->latestReport = Report::whereNotNull('admin_file_path')->orderByDesc('created_at')->first();
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('uploadFile')
                    ->label('Upload Your Completed Report')
                    ->required()
                    ->directory('owner_reports/' . (Auth::id() ?? 'anonymous'))
                    ->acceptedFileTypes([
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'application/vnd.ms-excel'
                    ]),
            ]);
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        if (!empty($data['uploadFile'])) {
            $path = $data['uploadFile'];

            // create a new report row that stores the owner upload in owner_file_path
            Report::create([
                'title' => Auth::user()->name . ' Report Upload',
                'owner_file_path' => $path,
            ]);

            Notification::make()
                ->title('Your report has been uploaded successfully!')
                ->success()
                ->send();

            $this->form->fill(); // Clear form
        }
    }

    // (optional) helper to let owner download the latest admin file via controller response
    public function downloadAdminReport()
    {
        if (! $this->latestReport || ! $this->latestReport->admin_file_path) {
            Notification::make()->title('No admin report found')->danger()->send();
            return;
        }

        $path = $this->latestReport->admin_file_path;

        if (Storage::disk('public')->exists($path)) {
            return response()->download(storage_path('app/public/' . $path));
        }        

        Notification::make()->title('Admin file missing')->danger()->send();
    }
}
