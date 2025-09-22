<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OffertsResource\Pages;
use App\Models\Offerts;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\KeyValue;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BooleanColumn;

class OffertsResource extends Resource
{
    protected static ?string $model = Offerts::class;
    protected static ?string $navigationLabel = 'Ofertas';
    protected static ?string $navigationIcon = 'heroicon-o-tag';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->required(),

                TextInput::make('name')->required(),
                Textarea::make('description'),

                Select::make('discount_type')
                    ->options([
                        'percent' => 'Porcentaje',
                        'fixed'   => 'Monto fijo',
                    ])
                    ->required(),

                TextInput::make('discount_value')->numeric()->required(),

                DateTimePicker::make('starts_at'),
                DateTimePicker::make('ends_at'),

                TextInput::make('usage_limit')->numeric(),
                TextInput::make('times_used')->numeric()->disabled(),

                Toggle::make('is_active'),

                KeyValue::make('meta')->label('Metadatos extra'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')->label('Producto'),
                TextColumn::make('name'),
                TextColumn::make('discount_type'),
                TextColumn::make('discount_value'),
                TextColumn::make('starts_at')->dateTime(),
                TextColumn::make('ends_at')->dateTime(),
                TextColumn::make('usage_limit'),
                TextColumn::make('times_used'),
                BooleanColumn::make('is_active'),   
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOfferts::route('/'),
            'create' => Pages\CreateOfferts::route('/create'),
            'edit' => Pages\EditOfferts::route('/{record}/edit'),
        ];
    }
}
