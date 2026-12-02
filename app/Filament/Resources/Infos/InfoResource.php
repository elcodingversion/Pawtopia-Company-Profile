<?php

namespace App\Filament\Resources\Infos;

use App\Filament\Resources\Infos\Pages\CreateInfo;
use App\Filament\Resources\Infos\Pages\EditInfo;
use App\Filament\Resources\Infos\Pages\ManageInfos;
use App\Filament\Resources\Infos\Pages\ViewInfo;
use App\Models\Info;
use App\Models\Staff;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use UnitEnum;

class InfoResource extends Resource
{
    protected static ?string $model = Info::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Info';

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'informasi situs';

    protected static ?string $pluralModelLabel = 'informasi situs';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('section')
                    ->label('Bagian')
                    ->options([
                        'company' => 'Perusahaan',
                        'contact' => 'Kontak',
                        'founder' => 'Pendiri',
                    ])
                    ->required(),
                TextInput::make('setting_key')
                    ->label('Kunci unik')
                    ->required()
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('label')
                    ->label('Nama informasi')
                    ->required()
                    ->maxLength(255),
                Textarea::make('value')
                    ->label('Isi informasi')
                    ->required(fn ($get): bool => $get('setting_key') !== 'founder_photo')
                    ->rows(5)
                    ->columnSpanFull()
                    ->hidden(fn ($get): bool => $get('setting_key') === 'founder_photo'),
                FileUpload::make('value')
                    ->label('Foto pendiri')
                    ->image()
                    ->disk('public')
                    ->directory('founders')
                    ->visibility('public')
                    ->imageEditor()
                    ->imagePreviewHeight('200')
                    ->maxSize(5120)
                    ->required()
                    ->columnSpanFull()
                    ->visible(fn ($get): bool => $get('setting_key') === 'founder_photo'),
                Toggle::make('is_active')
                    ->label('Gunakan di website')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Urutan tampil')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
            ]);
    }

    /**
     * @return array<int, Component>
     */
    public static function getCompanyProfileFormSchema(): array
    {
        return [
            TextInput::make('company_name')
                ->label('Company name')
                ->required()
                ->maxLength(255),
            Textarea::make('company_description')
                ->label('Company desc')
                ->required()
                ->rows(4),
            TextInput::make('company_address')
                ->label('Company address')
                ->required()
                ->maxLength(255),
            Textarea::make('company_vision')
                ->label('Company visi')
                ->required()
                ->rows(3),
            Textarea::make('company_mission')
                ->label('Company misi')
                ->rows(4),
            TextInput::make('company_phone')
                ->label('Company no telp')
                ->required()
                ->maxLength(255),
            FileUpload::make('founder_photo')
                ->label('Foto pendiri')
                ->image()
                ->disk('public')
                ->directory('founders')
                ->visibility('public')
                ->imageEditor()
                ->imagePreviewHeight('200')
                ->maxSize(5120),
            Textarea::make('founder_description')
                ->label('Company founder desc')
                ->rows(5)
                ->columnSpanFull(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function getCompanyProfileFormData(): array
    {
        return [
            'company_name' => self::getSettingValue('company_name') ?? '',
            'company_description' => self::getSettingValue('company_description') ?? '',
            'company_address' => self::getSettingValue('company_location') ?? '',
            'company_vision' => self::getSettingValue('company_vision') ?? '',
            'company_mission' => self::getCompanyMissionForForm(),
            'company_phone' => self::getSettingValue('contact_phone') ?? '',
            'founder_photo' => self::getSettingValue('founder_photo') ?? '',
            'founder_description' => self::getFounderDescription() ?? '',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function saveCompanyProfile(array $data): Info
    {
        $founder = Staff::query()->where('is_founder', true)->first();
        $founderDescription = (string) ($data['founder_description'] ?? '');
        $missions = preg_split('/\R/u', trim((string) ($data['company_mission'] ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (filled($founderDescription) && ! $founder) {
            throw ValidationException::withMessages([
                'founder_description' => 'Tambahkan data pendiri melalui menu Staff terlebih dahulu.',
            ]);
        }

        if (count($missions) > 3) {
            throw ValidationException::withMessages([
                'company_mission' => 'Maksimal tiga misi.',
            ]);
        }

        return DB::transaction(function () use ($data, $founder, $founderDescription, $missions): Info {
            $settings = [
                'company_name' => ['field' => 'company_name', 'section' => 'company', 'label' => 'Nama perusahaan', 'sort_order' => 1],
                'company_description' => ['field' => 'company_description', 'section' => 'company', 'label' => 'Deskripsi singkat', 'sort_order' => 2],
                'company_location' => ['field' => 'company_address', 'section' => 'company', 'label' => 'Lokasi perusahaan', 'sort_order' => 5],
                'company_vision' => ['field' => 'company_vision', 'section' => 'company', 'label' => 'Visi', 'sort_order' => 6],
                'contact_phone' => ['field' => 'company_phone', 'section' => 'contact', 'label' => 'Nomor WhatsApp', 'sort_order' => 2],
                'founder_photo' => ['field' => 'founder_photo', 'section' => 'founder', 'label' => 'Foto pendiri', 'sort_order' => 1],
            ];

            foreach ($settings as $settingKey => $setting) {
                Info::query()->updateOrCreate(
                    ['setting_key' => $settingKey],
                    [
                        'section' => $setting['section'],
                        'label' => $setting['label'],
                        'value' => (string) ($data[$setting['field']] ?? ''),
                        'is_active' => true,
                        'sort_order' => $setting['sort_order'],
                    ],
                );
            }

            foreach ([1, 2, 3] as $missionNumber) {
                $settingKey = "company_mission_{$missionNumber}";
                $mission = trim((string) ($missions[$missionNumber - 1] ?? ''));

                if ($mission === '') {
                    Info::query()->where('setting_key', $settingKey)->delete();

                    continue;
                }

                Info::query()->updateOrCreate(
                    ['setting_key' => $settingKey],
                    [
                        'section' => 'company',
                        'label' => "Misi {$missionNumber}",
                        'value' => $mission,
                        'is_active' => true,
                        'sort_order' => 6 + $missionNumber,
                    ],
                );
            }

            $founder?->update(['bio' => $founderDescription]);

            return Info::query()->where('setting_key', 'company_name')->firstOrFail();
        });
    }

    public static function deleteCompanyProfile(): bool
    {
        return DB::transaction(fn (): int => Info::query()
            ->whereIn('setting_key', [
                'company_name',
                'company_description',
                'company_location',
                'company_vision',
                'company_mission_1',
                'company_mission_2',
                'company_mission_3',
                'contact_phone',
                'founder_photo',
            ])
            ->delete()) > 0;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('company_name')
                    ->label('Company name')
                    ->state(fn (): ?string => self::getSettingValue('company_name')),
                TextEntry::make('company_description')
                    ->label('Company desc')
                    ->state(fn (): ?string => self::getSettingValue('company_description'))
                    ->columnSpanFull(),
                TextEntry::make('company_address')
                    ->label('Company address')
                    ->state(fn (): ?string => self::getSettingValue('company_location')),
                TextEntry::make('company_vision')
                    ->label('Company visi')
                    ->state(fn (): ?string => self::getSettingValue('company_vision')),
                TextEntry::make('company_mission')
                    ->label('Company misi')
                    ->state(fn (): string => self::getCompanyMission())
                    ->columnSpanFull(),
                TextEntry::make('company_phone')
                    ->label('Company no telp')
                    ->state(fn (): ?string => self::getSettingValue('contact_phone')),
                ImageEntry::make('value')
                    ->label('Foto pendiri')
                    ->disk('public')
                    ->visibility('public')
                    ->state(fn (): ?string => self::getSettingValue('founder_photo')),
                TextEntry::make('founder_description')
                    ->label('Company founder desc')
                    ->state(fn (): ?string => self::getFounderDescription())
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->label('Diperbarui pada')
                    ->dateTime(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('setting_key', 'company_name'))
            ->columns([
                TextColumn::make('company_name')
                    ->label('Company name')
                    ->state(fn (): ?string => self::getSettingValue('company_name'))
                    ->searchable(query: fn (Builder $query, string $search): Builder => self::applyProfileSearch($query, $search)),
                TextColumn::make('company_description')
                    ->label('Company desc')
                    ->state(fn (): ?string => self::getSettingValue('company_description'))
                    ->limit(40),
                TextColumn::make('company_address')
                    ->label('Company address')
                    ->state(fn (): ?string => self::getSettingValue('company_location')),
                TextColumn::make('company_vision')
                    ->label('Company visi')
                    ->state(fn (): ?string => self::getSettingValue('company_vision'))
                    ->limit(40),
                TextColumn::make('company_mission')
                    ->label('Company misi')
                    ->state(fn (): string => self::getCompanyMission())
                    ->limit(40),
                TextColumn::make('company_phone')
                    ->label('Company no telp')
                    ->state(fn (): ?string => self::getSettingValue('contact_phone')),
                ImageColumn::make('founder_photo')
                    ->label('Foto pendiri')
                    ->disk('public')
                    ->state(fn (): ?string => self::getSettingValue('founder_photo')),
                TextColumn::make('founder_description')
                    ->label('Company founder desc')
                    ->state(fn (): ?string => self::getFounderDescription())
                    ->limit(40),
            ])
            ->recordActions([
                ViewAction::make()
                    ->url(fn (Info $record): string => ViewInfo::getUrl(['record' => $record])),
                EditAction::make()
                    ->schema(self::getCompanyProfileFormSchema())
                    ->fillForm(fn (): array => self::getCompanyProfileFormData())
                    ->using(fn (array $data): Info => self::saveCompanyProfile($data)),
                DeleteAction::make()
                    ->using(fn (): bool => self::deleteCompanyProfile()),
            ]);
    }

    private static function getSettingValue(string $settingKey): ?string
    {
        return Info::query()
            ->where('setting_key', $settingKey)
            ->value('value');
    }

    private static function getCompanyMission(): string
    {
        return Info::query()
            ->whereIn('setting_key', ['company_mission_1', 'company_mission_2', 'company_mission_3'])
            ->orderBy('sort_order')
            ->pluck('value')
            ->implode(' / ');
    }

    private static function getCompanyMissionForForm(): string
    {
        return Info::query()
            ->whereIn('setting_key', ['company_mission_1', 'company_mission_2', 'company_mission_3'])
            ->orderBy('sort_order')
            ->pluck('value')
            ->implode(PHP_EOL);
    }

    private static function getFounderDescription(): ?string
    {
        return Staff::query()
            ->where('is_founder', true)
            ->value('bio');
    }

    private static function applyProfileSearch(Builder $query, string $search): Builder
    {
        $searchTerm = "%{$search}%";

        return $query->where(function (Builder $query) use ($searchTerm): void {
            $query
                ->whereExists(function (QueryBuilder $query) use ($searchTerm): void {
                    $query
                        ->selectRaw('1')
                        ->from('infos as profile_search')
                        ->whereIn('profile_search.setting_key', [
                            'company_name',
                            'company_description',
                            'company_location',
                            'company_vision',
                            'company_mission_1',
                            'company_mission_2',
                            'company_mission_3',
                            'contact_phone',
                            'founder_photo',
                        ])
                        ->where('profile_search.value', 'like', $searchTerm);
                })
                ->orWhereExists(function (QueryBuilder $query) use ($searchTerm): void {
                    $query
                        ->selectRaw('1')
                        ->from('staff as founder_search')
                        ->where('founder_search.is_founder', true)
                        ->where('founder_search.bio', 'like', $searchTerm);
                });
        });
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageInfos::route('/'),
            'create' => CreateInfo::route('/create'),
            'view' => ViewInfo::route('/{record}'),
            'edit' => EditInfo::route('/{record}/edit'),
        ];
    }
}
