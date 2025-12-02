<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusinessResource\Pages;
use App\Models\Business;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use App\Notifications\BusinessStatusNotification;
use Filament\Notifications\Notification;

class BusinessResource extends Resource
{
    protected static ?string $model = Business::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationLabel = 'Business Approvals';
    protected static ?string $pluralModelLabel = 'Businesses';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('category')->required(),
                Forms\Components\TextInput::make('barangay')->required(),
                Forms\Components\Toggle::make('is_visible')->label('Visible to Public'),
                Forms\Components\Toggle::make('is_featured')
                    ->label('Featured on Homepage')
                    ->helperText('If enabled, this business will appear in the Featured Places section.')
                    ->visible(fn ($record) => $record?->is_visible === true)
                    ->reactive(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
    
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('Business Name')
                    ->limit(25),
    
                Tables\Columns\TextColumn::make('category')
                    ->label('Category')
                    ->sortable(),
    
                Tables\Columns\TextColumn::make('barangay')
                    ->label('Barangay'),
    
                    Tables\Columns\TextColumn::make('approval_status')               
                    ->label('Approval Status')
                    ->badge()
                    ->colors([
                        'gray' => 'draft',
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ])
                    ->icons([
                        'heroicon-o-pencil' => 'draft',
                        'heroicon-o-clock' => 'pending',
                        'heroicon-o-check-circle' => 'approved',
                        'heroicon-o-x-circle' => 'rejected',
                    ])
                    ->sortable(),
    
                Tables\Columns\TextColumn::make('approved_at')
                    ->label('Approved On')
                    ->dateTime()
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->since(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('approval_status')
                    ->options([
                        'draft' => 'Draft',
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

    
            Action::make('approve')
                ->label('Approve')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->visible(fn ($record) => $record->approval_status !== 'approved')
                ->action(function ($record) {
                    $record->update([
                        'approval_status' => 'approved',
                        'is_visible' => true,
                        'is_approved' => true,
                        'approved_by' => Auth::id(),
                        'approved_at' => now(),
                    ]);
                }),
            
            Action::make('reject')
                ->label('Reject')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->visible(fn ($record) => $record->approval_status !== 'rejected')
                ->action(function ($record) {
                    $record->update([
                        'approval_status' => 'rejected',
                        'is_visible' => false,
                        'is_approved' => false,
                    ]);
                }),
            ]);
    }
    

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBusinesses::route('/'),
            'create' => Pages\CreateBusiness::route('/create'),
            'edit' => Pages\EditBusiness::route('/{record}/edit'),
        ];
    }
}
