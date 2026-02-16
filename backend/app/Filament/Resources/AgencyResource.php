<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\AgencyResource\Pages\ListAgencies;
use App\Filament\Resources\AgencyResource\Pages\CreateAgency;
use App\Filament\Resources\AgencyResource\Pages\EditAgency;
use App\Models\Agency;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AgencyResource extends Resource
{
    protected static ?string $model = Agency::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string | \UnitEnum | null $navigationGroup = 'Gestion';

    protected static ?string $navigationLabel = 'Agences';

    protected static ?string $modelLabel = 'Agence';

    protected static ?string $pluralModelLabel = 'Agences';

    protected static ?int $navigationSort = 1;

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->components([
                Section::make('Informations générales')
                    ->description('Identité de l\'agence immobilière')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nom de l\'agence')
                                ->required()
                                ->maxLength(255)
                                ->placeholder('Ex: Rif Immobilier'),
                            TextInput::make('email')
                                ->label('Email')
                                ->email()
                                ->required()
                                ->maxLength(255),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('phone')
                                ->label('Téléphone')
                                ->tel()
                                ->maxLength(20),
                            TextInput::make('city')
                                ->label('Ville')
                                ->maxLength(100)
                                ->placeholder('Ex: Nador'),
                        ]),
                        Textarea::make('address')
                            ->label('Adresse')
                            ->rows(2)
                            ->maxLength(500),
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->disk('public')
                            ->directory('agencies/logos')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth('200')
                            ->imageResizeTargetHeight('200'),
                    ]),

                Section::make('Abonnement & Limites')
                    ->description('Configuration du plan et des limites')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('status')
                                ->label('Statut')
                                ->options([
                                    'active' => '✅ Active',
                                    'suspended' => '⛔ Suspendue',
                                    'pending' => '⏳ En attente',
                                ])
                                ->default('active')
                                ->required(),
                            Select::make('subscription_plan')
                                ->label('Plan')
                                ->options([
                                    'free' => 'Gratuit',
                                    'starter' => 'Starter',
                                    'pro' => 'Professionnel',
                                    'enterprise' => 'Entreprise',
                                ])
                                ->default('free')
                                ->required(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('max_agents')
                                ->label('Max. Agents')
                                ->numeric()
                                ->default(5)
                                ->minValue(1)
                                ->maxValue(500),
                            TextInput::make('max_properties')
                                ->label('Max. Propriétés')
                                ->numeric()
                                ->default(50)
                                ->minValue(1)
                                ->maxValue(10000),
                        ]),
                    ]),
            ]);
    }

    public static function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('')
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl(fn () => 'https://ui-avatars.com/api/?name=A&background=4f46e5&color=fff&size=40'),
                TextColumn::make('name')
                    ->label('Agence')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('city')
                    ->label('Ville')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('phone')
                    ->label('Téléphone')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'suspended' => 'danger',
                        'pending' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Active',
                        'suspended' => 'Suspendue',
                        'pending' => 'En attente',
                        default => $state,
                    }),
                TextColumn::make('subscription_plan')
                    ->label('Plan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'enterprise' => 'primary',
                        'pro' => 'info',
                        'starter' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                TextColumn::make('members_count')
                    ->label('Membres')
                    ->counts('members')
                    ->sortable(),
                TextColumn::make('listings_count')
                    ->label('Annonces')
                    ->counts('listings')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'active' => 'Active',
                        'suspended' => 'Suspendue',
                        'pending' => 'En attente',
                    ]),
                SelectFilter::make('subscription_plan')
                    ->label('Plan')
                    ->options([
                        'free' => 'Gratuit',
                        'starter' => 'Starter',
                        'pro' => 'Professionnel',
                        'enterprise' => 'Entreprise',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAgencies::route('/'),
            'create' => CreateAgency::route('/create'),
            'edit' => EditAgency::route('/{record}/edit'),
        ];
    }
}
