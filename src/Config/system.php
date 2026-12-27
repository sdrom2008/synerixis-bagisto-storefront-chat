<?php

/**
 * Admin > Configuration > Synerixis Storefront Chat.
 */
return [
    [
        'key' => 'synerixis_storefront_chat',
        'name' => 'synerixis_storefront_chat::app.admin.configuration.menu',
        'info' => 'synerixis_storefront_chat::app.admin.configuration.menu-info',
        'sort' => 11,
        'icon' => 'settings/store.svg',
    ], [
        'key' => 'synerixis_storefront_chat.settings',
        'name' => 'synerixis_storefront_chat::app.admin.configuration.settings',
        'info' => 'synerixis_storefront_chat::app.admin.configuration.settings-info',
        'sort' => 1,
        'icon' => 'settings/store.svg',
    ], [
        'key' => 'synerixis_storefront_chat.settings.connection',
        'name' => 'synerixis_storefront_chat::app.admin.configuration.connection',
        'info' => 'synerixis_storefront_chat::app.admin.configuration.connection-info',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'intro',
                'title' => 'synerixis_storefront_chat::app.admin.configuration.product',
                'type' => 'blade',
                'path' => 'synerixis_storefront_chat::admin.configuration.intro',
            ], [
                'name' => 'enabled',
                'title' => 'synerixis_storefront_chat::app.admin.configuration.enabled',
                'info' => 'synerixis_storefront_chat::app.admin.configuration.enabled-info',
                'type' => 'boolean',
                'default' => 0,
                'channel_based' => true,
            ], [
                'name' => 'widget_key',
                'title' => 'synerixis_storefront_chat::app.admin.configuration.widget-key',
                'info' => 'synerixis_storefront_chat::app.admin.configuration.widget-key-info',
                'type' => 'textarea',
                'channel_based' => true,
            ], [
                'name' => 'shop_address',
                'title' => 'synerixis_storefront_chat::app.admin.configuration.shop-address',
                'info' => 'synerixis_storefront_chat::app.admin.configuration.shop-address-info',
                'type' => 'text',
                'channel_based' => true,
            ], [
                'name' => 'limitation',
                'title' => 'synerixis_storefront_chat::app.admin.configuration.limitation',
                'type' => 'blade',
                'path' => 'synerixis_storefront_chat::admin.configuration.limitation',
            ],
        ],
    ],
];
