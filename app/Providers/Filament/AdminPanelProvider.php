<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Support\HtmlString;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('HS Creations Sydney')
            ->brandLogo(fn () => view('filament.components.brand-logo'))
            ->brandLogoHeight('2.5rem')
            ->favicon('/images/logo.png')
            ->font('Plus Jakarta Sans')
            ->login()
            ->darkMode(false)
            ->colors([
                'primary' => [
                    50 => '#fff1f2',
                    100 => '#ffe4e6',
                    200 => '#fecdd3',
                    300 => '#fda4af',
                    400 => '#fb7185',
                    500 => '#e11d48',
                    600 => '#c8102e',
                    700 => '#a60c23',
                    800 => '#8b0d20',
                    900 => '#74101e',
                    950 => '#43030b',
                ],
                'gray' => Color::Slate,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->collapsibleNavigationGroups(false)
            ->navigationGroups([
                'Website Pages',
                'Products & Catalog',
                'Blog',
                'Orders & Quotes',
                'Settings & Admin',
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                fn (): HtmlString => new HtmlString('
                    <script>
                        // Enforce 100% Light Mode
                        document.documentElement.classList.remove("dark");
                        try {
                            localStorage.setItem("theme", "light");
                            if (!localStorage.getItem("_x_collapsedGroups") || localStorage.getItem("_x_collapsedGroups") === "null") {
                                localStorage.setItem("_x_collapsedGroups", JSON.stringify([]));
                            }
                            if (!localStorage.getItem("collapsedGroups") || localStorage.getItem("collapsedGroups") === "null") {
                                localStorage.setItem("collapsedGroups", JSON.stringify([]));
                            }
                        } catch (e) {}

                        document.addEventListener("alpine:init", function() {
                            function patchSidebarStore() {
                                if (window.Alpine && window.Alpine.store("sidebar")) {
                                    var store = window.Alpine.store("sidebar");
                                    if (!store.collapsedGroups || !Array.isArray(store.collapsedGroups)) {
                                        store.collapsedGroups = [];
                                    }
                                    var origIsCollapsed = store.groupIsCollapsed;
                                    store.groupIsCollapsed = function(group) {
                                        if (!this.collapsedGroups || !Array.isArray(this.collapsedGroups)) {
                                            return false;
                                        }
                                        return this.collapsedGroups.includes(group);
                                    };
                                }
                            }
                            patchSidebarStore();
                            setTimeout(patchSidebarStore, 0);
                            setTimeout(patchSidebarStore, 50);
                        });
                    </script>
                '),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('
                    <style>
                        /* =========================================================
                           Clean Enterprise Light Theme (High Craft & Modern Interaction)
                           ========================================================= */
                        :root {
                            color-scheme: light !important;
                            --fi-body-bg: #f8fafc;
                        }
                        
                        html, body {
                            background-color: #f8fafc !important;
                            color: #0f172a !important;
                            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
                        }

                        /* Topbar: Minimal Elevated Glass Surface */
                        .fi-topbar {
                            background-color: rgba(255, 255, 255, 0.94) !important;
                            backdrop-filter: blur(12px) !important;
                            -webkit-backdrop-filter: blur(12px) !important;
                            border-bottom: 1px solid #e2e8f0 !important;
                            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02) !important;
                        }

                        /* Sidebar: Crisp Architecture with Subtle Hairline Border */
                        .fi-sidebar {
                            background-color: #ffffff !important;
                            border-right: 1px solid #e2e8f0 !important;
                            box-shadow: 1px 0 3px 0 rgba(0, 0, 0, 0.01) !important;
                        }

                        /* Navigation Section Headers */
                        .fi-sidebar-group-label {
                            font-size: 0.6875rem !important;
                            font-weight: 700 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.06em !important;
                            color: #94a3b8 !important;
                            padding-left: 0.75rem !important;
                            margin-top: 0.5rem !important;
                            margin-bottom: 0.25rem !important;
                        }

                        /* Sidebar Navigation Items: Interactive Pill Feedback */
                        .fi-sidebar-item-button {
                            border-radius: 0.625rem !important;
                            font-weight: 500 !important;
                            font-size: 0.8125rem !important;
                            color: #334155 !important;
                            transition: all 140ms cubic-bezier(0.23, 1, 0.32, 1) !important;
                            border: 1px solid transparent !important;
                        }
                        .fi-sidebar-item-button:hover {
                            background-color: #f1f5f9 !important;
                            color: #0f172a !important;
                            transform: translateX(2px);
                        }

                        /* Active Sidebar Item: Clean Brand Red Soft Highlight */
                        .fi-sidebar-item-active .fi-sidebar-item-button {
                            background-color: #fff1f2 !important;
                            color: #c8102e !important;
                            font-weight: 700 !important;
                            border-color: #fecdd3 !important;
                            box-shadow: 0 1px 2px 0 rgba(200, 16, 46, 0.04) !important;
                            transform: none !important;
                        }
                        .fi-sidebar-item-active .fi-sidebar-item-button svg {
                            color: #c8102e !important;
                        }

                        /* Polished Clean White Cards, Sections, & Tables */
                        .fi-section, 
                        .fi-wi-widget > div, 
                        .fi-ta-ctn {
                            background-color: #ffffff !important;
                            border-radius: 1rem !important;
                            border: 1px solid #e2e8f0 !important;
                            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03), 0 4px 12px -2px rgba(0, 0, 0, 0.02) !important;
                            overflow: hidden;
                        }

                        /* Stats Overview Cards: Interactive Hover Lift */
                        .fi-wi-stats-overview-stat-card {
                            background-color: #ffffff !important;
                            border-radius: 1rem !important;
                            border: 1px solid #e2e8f0 !important;
                            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02) !important;
                            transition: transform 180ms cubic-bezier(0.23, 1, 0.32, 1), box-shadow 180ms ease, border-color 180ms ease !important;
                        }
                        .fi-wi-stats-overview-stat-card:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 10px 25px -4px rgba(0, 0, 0, 0.06), 0 4px 6px -2px rgba(0, 0, 0, 0.02) !important;
                            border-color: #cbd5e1 !important;
                        }

                        /* Interactive Table Rows: Subtle High-Craft Zebra & Hover */
                        .fi-ta-row {
                            transition: background-color 100ms ease !important;
                        }
                        .fi-ta-row:hover {
                            background-color: #f8fafc !important;
                        }
                        .fi-ta-header-cell {
                            background-color: #f8fafc !important;
                            border-bottom: 1px solid #e2e8f0 !important;
                            font-size: 0.6875rem !important;
                            font-weight: 700 !important;
                            text-transform: uppercase !important;
                            letter-spacing: 0.05em !important;
                            color: #64748b !important;
                        }

                        /* Sleek Modern Badges */
                        .fi-badge {
                            border-radius: 9999px !important;
                            font-weight: 700 !important;
                            font-size: 0.6875rem !important;
                            letter-spacing: 0.02em !important;
                            padding: 0.25rem 0.625rem !important;
                            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.02) !important;
                        }

                        /* Buttons: Snappy Tactile Feel */
                        .fi-btn {
                            border-radius: 0.625rem !important;
                            font-weight: 600 !important;
                            transition: transform 100ms cubic-bezier(0.23, 1, 0.32, 1), box-shadow 100ms ease !important;
                        }
                        .fi-btn:active {
                            transform: scale(0.97) !important;
                        }

                        /* Global Search Input Sleek Look */
                        .fi-global-search-field input {
                            border-radius: 0.75rem !important;
                            background-color: #f1f5f9 !important;
                            border: 1px solid #e2e8f0 !important;
                            font-size: 0.8125rem !important;
                            transition: all 0.18s ease !important;
                        }
                        .fi-global-search-field input:focus {
                            background-color: #ffffff !important;
                            border-color: #c8102e !important;
                            box-shadow: 0 0 0 3px rgba(200, 16, 46, 0.12) !important;
                        }

                        /* Custom Minimal Smooth Scrollbar */
                        ::-webkit-scrollbar {
                            width: 6px;
                            height: 6px;
                        }
                        ::-webkit-scrollbar-track {
                            background: transparent;
                        }
                        ::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 9999px;
                        }
                        ::-webkit-scrollbar-thumb:hover {
                            background: #94a3b8;
                        }
                    </style>
                '),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
