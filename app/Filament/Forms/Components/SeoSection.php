<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class SeoSection
{
    public static function make(string $resourcePath = 'products'): Section
    {
        return Section::make('Search Engine Optimization (Google SERP & AI Search)')
            ->description('Live Google Search preview and metadata optimization')
            ->icon('heroicon-o-magnifying-glass')
            ->collapsible()
            ->schema([
                TextInput::make('meta_title')
                    ->label('Custom SEO Meta Title')
                    ->maxLength(70)
                    ->placeholder('Leave blank to use item title / name')
                    ->live(debounce: 300)
                    ->helperText('Recommended: 50–60 characters. Displayed as the primary clickable headline in search results.'),

                Textarea::make('meta_description')
                    ->label('Custom SEO Meta Description')
                    ->maxLength(160)
                    ->rows(3)
                    ->placeholder('Leave blank to auto-generate from content summary')
                    ->live(debounce: 300)
                    ->helperText('Recommended: 120–155 characters. Enticing snippet summarizing the offering to drive clicks.'),

                Placeholder::make('google_serp_preview')
                    ->label('Live Google Search Result Preview')
                    ->columnSpanFull()
                    ->content(function (Get $get) use ($resourcePath): HtmlString {
                        $rawTitle = $get('meta_title') ?: ($get('name') ?: $get('title') ?: 'Preview Title');
                        $displayTitle = e($rawTitle) . ' | HS Creations Sydney';
                        
                        $rawDesc = $get('meta_description');
                        if (empty($rawDesc)) {
                            $fallback = $get('short_description') ?: $get('excerpt') ?: $get('description') ?: $get('body') ?: 'Custom printing, signage, and visual branding solutions crafted in Rockdale and Riverwood.';
                            $rawDesc = Str::limit(strip_tags((string) $fallback), 150);
                        }
                        $displayDesc = e($rawDesc);

                        $slug = e($get('slug') ?: 'item-slug');
                        $url = "https://hscreations.com.au &rsaquo; {$resourcePath} &rsaquo; {$slug}";

                        $titleLen = mb_strlen($rawTitle);
                        $descLen = mb_strlen($rawDesc);

                        // Color coding for title
                        if ($titleLen === 0) {
                            $titleBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-100 text-gray-600">Auto-Generated</span>';
                        } elseif ($titleLen >= 40 && $titleLen <= 65) {
                            $titleBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-700">' . $titleLen . ' / 60 chars (Optimal)</span>';
                        } else {
                            $titleBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-700">' . $titleLen . ' / 60 chars</span>';
                        }

                        // Color coding for description
                        if ($descLen >= 110 && $descLen <= 155) {
                            $descBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-700">' . $descLen . ' / 155 chars (Optimal)</span>';
                        } elseif ($descLen > 155) {
                            $descBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-100 text-rose-700">' . $descLen . ' / 155 chars (Too Long)</span>';
                        } else {
                            $descBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-700">' . $descLen . ' / 155 chars</span>';
                        }

                        return new HtmlString(<<<HTML
                            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm font-sans max-w-2xl">
                                <div class="flex items-center justify-between gap-2 mb-3 pb-2 border-b border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-slate-900 flex items-center justify-center text-[10px] font-bold text-white">G</div>
                                        <span class="text-xs font-semibold text-slate-700">Google SERP Snippet Preview</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        {$titleBadge}
                                        {$descBadge}
                                    </div>
                                </div>
                                
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2 text-[12px] text-slate-600">
                                        <div class="w-4 h-4 rounded bg-brand-600 flex items-center justify-center text-[9px] font-black text-white">HS</div>
                                        <span class="text-slate-800 font-medium">HS Creations</span>
                                        <span class="text-slate-400">·</span>
                                        <span class="text-slate-500 truncate text-[11px]">{$url}</span>
                                    </div>

                                    <h3 class="text-lg font-normal text-[#1a0dab] hover:underline cursor-pointer leading-snug tracking-normal">
                                        {$displayTitle}
                                    </h3>

                                    <p class="text-xs text-[#4d5156] leading-relaxed line-clamp-2 pt-0.5">
                                        {$displayDesc}
                                    </p>
                                </div>
                            </div>
                        HTML);
                    }),
            ]);
    }
}