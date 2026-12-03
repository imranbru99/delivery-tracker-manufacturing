<?php

namespace App\Filament\Books;

use App\Filament\Books\DeliveryTrackerManufacturingPartyResource\Pages;
use App\Models\DeliveryTrackerManufacturingParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DeliveryTrackerManufacturingPartyResource extends Resource
{
    protected static ?string $model = DeliveryTrackerManufacturingParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Delivery Tracker Manufacturing';

    protected static ?string $modelLabel = 'Accounts · Delivery Tracker Manufacturing';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('channel_name')->label('Channel')->required()->maxLength(180),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('channel_name')->label('Channel')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
