<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageBlogPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';
    protected static ?string $navigationGroup = 'Blog';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Blog Page Content';
    protected static ?string $title = 'Blog Page Content';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'blog_badge',
            'blog_title',
            'blog_subtitle',
            'blog_meta_title',
            'blog_meta_description',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        if (empty($state['blog_badge'])) {
            $state['blog_badge'] = 'Commercial Print Knowledge Hub';
        }
        if (empty($state['blog_title'])) {
            $state['blog_title'] = 'Sydney Printing & Signage Guides';
        }
        if (empty($state['blog_subtitle'])) {
            $state['blog_subtitle'] = 'Expert tips, material comparisons, council signage rules, and pre-press advice from our Sydney workshops.';
        }
        if (empty($state['blog_meta_title'])) {
            $state['blog_meta_title'] = 'Sydney Commercial Print & Signage Guides | HS Creations';
        }
        if (empty($state['blog_meta_description'])) {
            $state['blog_meta_description'] = 'Read professional guides on banner materials, business card finishes, vehicle wrapping care, and shopfront signage regulations in Sydney.';
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Blog Index Header & Introduction')
                    ->description('Configure the header banner displayed on the Blog index page (/blog)')
                    ->schema([
                        Forms\Components\TextInput::make('blog_badge')
                            ->label('Top Eyebrow Badge')
                            ->required(),
                        Forms\Components\TextInput::make('blog_title')
                            ->label('Main Page Title')
                            ->required(),
                        Forms\Components\Textarea::make('blog_subtitle')
                            ->label('Page Subtitle / Tagline')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Blog Index SEO Meta')
                    ->schema([
                        Forms\Components\TextInput::make('blog_meta_title')
                            ->label('Meta Title')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('blog_meta_description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Blog Page Content')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'blog');
        }

        Notification::make()
            ->title('Blog page content saved')
            ->body('Blog index page (/blog) has been updated.')
            ->success()
            ->send();
    }
}
