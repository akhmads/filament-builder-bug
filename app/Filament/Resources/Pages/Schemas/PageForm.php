<?php

namespace App\Filament\Resources\Pages\Schemas;

// use App\Models\Faq;
use App\Models\Page;
use Illuminate\Support\Str;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Builder;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\EmptyState;
use Filament\Forms\Components\Builder\Block;
use Filament\Schemas\Components\Utilities\Set;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['xl' => 3])
            ->components([
                Section::make()
                    ->columnSpan(['xl' => 2])
                    ->columns(['xl' => 2])
                    ->schema([
                        TextInput::make('title')
                            ->columnSpanFull()
                            ->required()
                            ->live(onBlur: true)
                            ->maxLength(255)
                            ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                        TextInput::make('slug')
                            ->columnSpanFull()
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->maxLength(255)
                            ->unique(Page::class, 'slug', ignoreRecord: true),
                    ]),

                Section::make()
                    ->columns(1)
                    ->schema([
                        Toggle::make('is_active'),
                        // Toggle::make('is_home'),
                    ]),

                Fieldset::make('Contents')
                    ->columnSpan(2)
                    ->columns(1)
                    ->schema([
                        Builder::make('content')
                            ->hiddenLabel()
                            ->collapsible()
                            ->collapsed()
                            ->cloneable()
                            ->columnSpan(2)
                            ->blockIcons()
                            ->blockNumbers(false)
                            ->blockPickerColumns(3)
                            ->blocks(self::blocks()),
                    ]),
            ]);
    }

    public static function toolbars()
    {
        return [['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
            ['alignStart', 'alignCenter', 'alignEnd', 'bulletList', 'orderedList', 'clearFormatting']];
    }

    public static function blocks()
    {
        return [

            Block::make('hero')
                ->icon(Heroicon::OutlinedComputerDesktop)
                ->columns(1)
                ->schema([
                    // TextInput::make('badge-title')
                    //     ->required(),
                    // Textarea::make('subheading')
                    //     ->autosize()
                    //     ->required(),
                    FileUpload::make('images')
                        ->required()
                        ->directory('images')
                        ->disk('public')
                        ->image()
                        ->panelLayout('grid')
                        ->reorderable()
                        ->appendFiles()
                        ->openable()
                        ->multiple(),
                ]),

            Block::make('form')
                ->icon(Heroicon::OutlinedBolt)
                ->columns(1)
                ->schema([
                    // EmptyState::make('Nothing to configure')
                    //     ->description('This component has no parameters that can be filled in.')
                    //     ->icon(Heroicon::OutlinedBoltSlash),
                ]),

            Block::make('about')
                ->icon(Heroicon::OutlinedBars3)
                ->columns(1)
                ->schema([
                    TextInput::make('heading')
                        ->required(),
                    RichEditor::make('body')
                        ->required()
                        ->toolbarButtons(self::toolbars()),
                    TextInput::make('button-label')
                        ->required(),
                    TextInput::make('button-url')
                        ->required(),
                    Textarea::make('video')
                        ->autosize()
                        ->required(),
                ]),

            Block::make('why')
                ->icon(Heroicon::OutlinedBars3)
                ->columns(1)
                ->schema([
                    TextInput::make('heading')
                        ->required(),
                    Repeater::make('lists')
                        ->hiddenLabel()
                        ->required()
                        ->collapsible()
                        ->collapsed()
                        ->schema([
                            TextInput::make('title')
                                ->required(),
                            Textarea::make('body')
                                ->autosize()
                                ->required(),
                            FileUpload::make('image')
                                ->required()
                                ->directory('images')
                                ->disk('public')
                                ->image()
                                ->imagePreviewHeight('100px'),
                        ])
                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'New list'),
                ]),

            Block::make('coverage')
                ->icon(Heroicon::OutlinedBars3)
                ->columns(1)
                ->schema([
                    TextInput::make('heading')
                        ->required(),
                    RichEditor::make('body')
                        ->required()
                        ->toolbarButtons(self::toolbars()),
                    TextInput::make('button-label')
                        ->required(),
                    TextInput::make('button-url')
                        ->required(),
                    Repeater::make('lists')
                        ->hiddenLabel()
                        ->required()
                        ->collapsible()
                        ->collapsed()
                        ->grid(3)
                        ->schema([
                            TextInput::make('title')
                                ->required(),
                            FileUpload::make('image')
                                ->required()
                                ->directory('images')
                                ->disk('public')
                                ->image()
                                ->imagePreviewHeight('100px'),
                        ])
                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'New list'),
                ]),

            Block::make('tiktok')
                ->icon(Heroicon::OutlinedMusicalNote)
                ->columns(1)
                ->schema([

                ]),

            Block::make('testimonials')
                ->icon(Heroicon::OutlinedChatBubbleBottomCenterText)
                ->columns(1)
                ->schema([
                    Repeater::make('right-moving')
                            ->required()
                            ->collapsible()
                            ->collapsed()
                            ->schema([
                                TextInput::make('name')
                                    ->required(),
                                Textarea::make('body')
                                    ->autosize()
                                    ->required(),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'New'),

                    Repeater::make('left-moving')
                            ->required()
                            ->collapsible()
                            ->collapsed()
                            ->schema([
                                TextInput::make('name')
                                    ->required(),
                                Textarea::make('body')
                                    ->autosize()
                                    ->required(),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'New'),
                ]),

            Block::make('home-faq')
                ->icon(Heroicon::QuestionMarkCircle)
                ->columns(1)
                ->schema([
                    TextInput::make('heading')
                        ->required(),
                    Repeater::make('content')
                            ->required()
                            ->collapsible()
                            ->collapsed()
                            ->schema([
                                TextInput::make('question')
                                    ->required(),
                                RichEditor::make('answer')
                                    ->required()
                                    ->toolbarButtons(self::toolbars()),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['question'] ?? null),
                ]),

            // Block::make('hero')
            //     ->icon(Heroicon::ComputerDesktop)
            //     ->columns(1)
            //     ->schema([
            //         TextInput::make('badge-title')
            //             ->required(),
            //         TextInput::make('heading')
            //             ->required(),
            //         Textarea::make('subheading')
            //             ->rows(3),
            //         FileUpload::make('image')
            //             ->required()
            //             ->directory('images')
            //             ->disk('public')
            //             ->image(),
            //     ]),

            Block::make('about')
                ->icon(Heroicon::OutlinedBars3)
                ->columns(1)
                ->schema([
                    RichEditor::make('body')
                        ->required()
                        ->toolbarButtons(self::toolbars()),
                    RichEditor::make('vision')
                        ->required()
                        ->toolbarButtons(self::toolbars()),
                    RichEditor::make('mission')
                        ->required()
                        ->toolbarButtons(self::toolbars()),
                    FileUpload::make('images')
                        ->required()
                        ->directory('images')
                        ->disk('public')
                        ->image()
                        ->panelLayout('grid')
                        ->reorderable()
                        ->appendFiles()
                        ->openable()
                        ->multiple(),
                ]),

            Block::make('services')
                ->icon(Heroicon::OutlinedBars3)
                ->columns(1)
                ->schema([
                    RichEditor::make('body')
                        ->required()
                        ->toolbarButtons(self::toolbars()),
                    TextInput::make('quote')
                        ->required(),
                    FileUpload::make('image')
                        ->required()
                        ->directory('images')
                        ->disk('public')
                        ->image(),
                    TextInput::make('why-heading')
                        ->required(),
                    Repeater::make('lists')
                            ->required()
                            ->collapsible()
                            ->collapsed()
                            ->schema([
                                TextInput::make('title')
                                    ->required(),
                                RichEditor::make('body')
                                    ->required()
                                    ->toolbarButtons(self::toolbars()),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'New list'),
                ]),

            Block::make('contact')
                ->icon(Heroicon::OutlinedBars3)
                ->columns(1)
                ->schema([
                    TextInput::make('name')
                        ->required(),
                    Textarea::make('address')
                        ->rows(3),
                    TextInput::make('phone')
                        ->tel()
                        ->required(),
                    TextInput::make('email')
                        ->email()
                        ->required(),
                ]),

        ];
    }
}
