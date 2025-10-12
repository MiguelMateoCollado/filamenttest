<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarritoItemResource\Pages;
use App\Filament\Resources\CarritoItemResource\RelationManagers;
use App\Models\CarritoItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CarritoItemResource extends Resource
{
    protected static ?string $model = CarritoItem::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Carrito de Compras';
    protected static ?string $modelLabel = 'Item del Carrito';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('usuario_id')
                    ->relationship('usuario', 'name')
                    ->label('Usuario')
                    ->nullable(),
    
                Forms\Components\TextInput::make('sesion_id')
                    ->label('ID de Sesión')
                    ->maxLength(36)
                    ->nullable(),
    
                Forms\Components\Select::make('producto_id')
                    ->relationship('producto', 'nombre')
                    ->label('Producto')
                    ->required(),
    
                Forms\Components\TextInput::make('cantidad')
                    ->numeric()
                    ->minValue(1)
                    ->label('Cantidad')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('usuario.name')->label('Usuario'),
                Tables\Columns\TextColumn::make('producto.nombre')->label('Producto'),
                Tables\Columns\TextColumn::make('cantidad')->label('Cantidad'),
                Tables\Columns\TextColumn::make('created_at')->label('Fecha')->dateTime(),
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
            'index' => Pages\ListCarritoItems::route('/'),
            'create' => Pages\CreateCarritoItem::route('/create'),
            'edit' => Pages\EditCarritoItem::route('/{record}/edit'),
        ];
    }
}
