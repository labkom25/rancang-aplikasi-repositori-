<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KelolaTugasResource\Pages;
use App\Filament\Resources\KelolaTugasResource\RelationManagers;
use App\Models\KelolaTugas;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KelolaTugasResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = KelolaTugas::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getPermissionPrefixes(): array
    {
        return [
            'view',
            'view_any',
            'create',
            'update',
            'delete',
            'delete_any',
            'publish'
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_matakuliah')
                    ->relationship('mata_kuliah', 'nama_matakuliah')
                    ->label('Nama Matakuliah')
                    ->required(),
                Forms\Components\FileUpload::make('berkas_tugas')
                    ->label('Berkas Tugas')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10024)
                    ->required(),
                Forms\Components\Select::make('id_dosen')
                    ->relationship('dosen', 'nama_dosen')
                    ->required(),
                Forms\Components\Hidden::make('id_user')
                    ->default(auth()->id())
                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mata_kuliah.nama_matakuliah')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('dosen.nama_dosen'),
                Tables\Columns\TextColumn::make('berkas_tugas')
                    ->label('Berkas Tugas')
                    ->formatStateUsing(fn($state) => $state ? 'Unduh' : 'Tidak Ada') // Tampilkan "Unduh" jika ada file
                    ->url(fn($record) => asset('storage/' . $record->berkas_tugas), true) // true untuk membuka di tab baru
                    ->openUrlInNewTab()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListKelolaTugas::route('/'),
            'create' => Pages\CreateKelolaTugas::route('/create'),
            'view' => Pages\ViewKelolaTugas::route('/{record}'),
            'edit' => Pages\EditKelolaTugas::route('/{record}/edit'),
        ];
    }
}
