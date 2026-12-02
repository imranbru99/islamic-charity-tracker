<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CharityGiftResource\Pages;
use App\Models\CharityGift;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CharityGiftResource extends Resource
{
    protected static ?string $model = CharityGift::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'Charity';

    protected static ?string $modelLabel = 'Islamic Charity Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('gift_label')->label('Gift')->required()->maxLength(180),
                Forms\Components\Select::make('kind')->label('Kind')->options(['zakat' => 'Zakat', 'sadaqah' => 'Sadaqah', 'fidya' => 'Fidya', 'kaffara' => 'Kaffara'])->required(),
                Forms\Components\DatePicker::make('given_on')->label('Given'),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\Select::make('recipient')->label('Recipient')->options(['poor' => 'Poor', 'masjid' => 'Masjid', 'student' => 'Student', 'relative' => 'Relative', 'orphan' => 'Orphan'])->required(),
                Forms\Components\Toggle::make('handed')->label('Handed over'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('gift_label')->label('Gift')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kind')->label('Kind')->badge()->searchable(),
                Tables\Columns\TextColumn::make('given_on')->label('Given')->date()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('recipient')->label('Recipient')->badge()->searchable(),
                Tables\Columns\IconColumn::make('handed')->label('Handed over')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
