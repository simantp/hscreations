<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageContactPage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;
    use \Filament\Pages\Concerns\InteractsWithFormActions;

    protected static ?string $navigationIcon = 'heroicon-o-phone';
    protected static ?string $navigationGroup = 'Website Pages';
    protected static ?int $navigationSort = 6;
    protected static ?string $navigationLabel = 'Contact Us';
    protected static ?string $title = 'Contact Page & Customer Inquiries Settings';
    protected static string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $keys = [
            'contact_badge',
            'contact_title',
            'contact_subtitle',
            'contact_meta_title',
            'contact_meta_description',
            'contact_email',
            'contact_response_time',
            'contact_form_recipient',
            'contact_form_success',
        ];

        $state = [];
        foreach ($keys as $k) {
            $state[$k] = setting($k);
        }

        if (empty($state['contact_badge'])) {
            $state['contact_badge'] = 'Direct Local Support';
        }
        if (empty($state['contact_title'])) {
            $state['contact_title'] = 'Contact HS Creations';
        }
        if (empty($state['contact_subtitle'])) {
            $state['contact_subtitle'] = 'Reach our estimation and production teams directly, visit our Sydney workshops in Rockdale and Riverwood, or request an on-site survey.';
        }
        if (empty($state['contact_meta_title'])) {
            $state['contact_meta_title'] = 'Contact HS Creations | Rockdale & Riverwood Print & Signage Workshops Sydney';
        }
        if (empty($state['contact_meta_description'])) {
            $state['contact_meta_description'] = 'Get in touch with HS Creations: 438 Princes Hwy Rockdale (02 8033 7339) & 74A Belmore Rd Riverwood (02 9007 6009). Email info@hscreations.com.au.';
        }
        if (empty($state['contact_email'])) {
            $state['contact_email'] = 'info@hscreations.com.au';
        }
        if (empty($state['contact_response_time'])) {
            $state['contact_response_time'] = 'Fast response within 2 hours during normal business hours.';
        }
        if (empty($state['contact_form_recipient'])) {
            $state['contact_form_recipient'] = 'quotes@hscreations.com.au';
        }
        if (empty($state['contact_form_success'])) {
            $state['contact_form_success'] = 'Thank you! Your message has been received. Our estimation team will review your specs and be in touch promptly.';
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Contact Management')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Header & SEO')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Page Header Banner')
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_badge')
                                            ->label('Top Eyebrow Badge')
                                            ->required(),
                                        Forms\Components\TextInput::make('contact_title')
                                            ->label('Main Page Title')
                                            ->required(),
                                        Forms\Components\Textarea::make('contact_subtitle')
                                            ->label('Page Subtitle')
                                            ->rows(3)
                                            ->required()
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Contact SEO Meta')
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_meta_title')
                                            ->label('Meta Title')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('contact_meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('General Contact & Inquiries')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Forms\Components\Section::make('Communication Channels')
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_email')
                                            ->label('General Public Contact Email')
                                            ->email()
                                            ->required(),
                                        Forms\Components\TextInput::make('contact_response_time')
                                            ->label('Turnaround Time Notice')
                                            ->placeholder('e.g. Fast response within 2 hours during business hours'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Inquiry Form Settings')
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_form_recipient')
                                            ->label('Internal Notification Recipient Email')
                                            ->email()
                                            ->placeholder('quotes@hscreations.com.au')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('contact_form_success')
                                            ->label('Submission Confirmation Message')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Contact Settings')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check-circle'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, 'contact');
        }

        Notification::make()
            ->title('Contact settings saved successfully')
            ->body('Contact page (/contact) has been updated live.')
            ->success()
            ->send();
    }
}
