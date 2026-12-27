<?php

namespace Synerixis\StorefrontChat\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Synerixis\StorefrontChat\Support\Widget;

class StorefrontChatServiceProvider extends ServiceProvider
{
    /**
     * Register the settings page in the Bagisto admin configuration.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/system.php', 'core');
    }

    /**
     * Load views and translations, and add the chat button to storefront pages.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'synerixis_storefront_chat');
        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'synerixis_storefront_chat');

        // Storefront layout, after the footer and outside the Vue #app element.
        Event::listen('bagisto.shop.layout.body.after', function ($viewRenderEventManager): void {
            if (Widget::values() === null) {
                return;
            }

            $viewRenderEventManager->addTemplate('synerixis_storefront_chat::shop.widget');
        });
    }
}
