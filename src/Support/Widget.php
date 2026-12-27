<?php

namespace Synerixis\StorefrontChat\Support;

/**
 * Shop identity and widget settings for Synerixis Storefront Chat.
 *
 * The package stores no Synerixis password or service secret. The widget key is
 * the public key that appears in the page HTML of any storefront widget.
 */
class Widget
{
    public const API_BASE = 'https://api.synerixis.com';

    public const SCRIPT_URL = 'https://api.synerixis.com/static/shoplazza/synerixis-chat.js';

    public const STYLE_URL = 'https://api.synerixis.com/static/shoplazza/synerixis-chat.css';

    /**
     * Intended inbound path for Bagisto storefronts.
     * Present in the local Synerixis service; the live service does not serve it until that change is deployed.
     */
    public const BAGISTO_CHAT_PATH = '/api/webhook/bagisto/chat';

    public const CONFIG_PREFIX = 'synerixis_storefront_chat.settings.connection.';

    private const WIDGET_KEY_RE = '/^[A-Za-z0-9._-]{8,256}$/';

    private const LABEL = '[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?';

    /**
     * Return host[:port][/path] in lowercase, without scheme, query or credentials.
     * Returns '' when the value is empty or not a usable shop identity.
     */
    public static function normalizeShopIdentity(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $text = strtolower(trim($value));

        if ($text === '') {
            return '';
        }

        if (! str_contains($text, '://')) {
            $text = 'https://'.$text;
        }

        $parts = parse_url($text);

        if (! is_array($parts) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return '';
        }

        $host = strtolower($parts['host']);
        $hostRe = '/^(?:'.self::LABEL.'\.)+'.self::LABEL.'$/';

        if ($host !== 'localhost' && ! preg_match('/^(?:[0-9]{1,3}\.){3}[0-9]{1,3}$/', $host) && ! preg_match($hostRe, $host)) {
            return '';
        }

        if (strlen($host) > 253) {
            return '';
        }

        $identity = $host;
        $port = $parts['port'] ?? null;

        if ($port !== null && $port !== 443 && $port >= 1 && $port <= 65535) {
            $identity .= ':'.$port;
        }

        $path = rtrim($parts['path'] ?? '', '/');

        if ($path !== '') {
            foreach (explode('/', ltrim($path, '/')) as $segment) {
                if ($segment === '' || $segment === '.' || $segment === '..' || ! preg_match('/^[a-z0-9._~-]+$/', $segment)) {
                    return '';
                }
            }

            $identity .= $path;
        }

        return $identity;
    }

    /**
     * Accept a widget key, or a pasted chat script that contains data-widget-key.
     */
    public static function extractWidgetKey(mixed $raw): string
    {
        if (! is_string($raw)) {
            return '';
        }

        $text = trim($raw);

        if ($text === '' || strlen($text) > 20000) {
            return '';
        }

        if (preg_match(self::WIDGET_KEY_RE, $text)) {
            return $text;
        }

        if (preg_match('/data-widget-key\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $text, $m)) {
            $key = trim(($m[1] ?? '') !== '' ? $m[1] : ($m[2] ?? ''));

            if (preg_match(self::WIDGET_KEY_RE, $key)) {
                return $key;
            }
        }

        return '';
    }

    /**
     * Read data-shop from a pasted chat script, normalized. '' when absent.
     */
    public static function extractShopFromPaste(mixed $raw): string
    {
        if (! is_string($raw) || trim($raw) === '') {
            return '';
        }

        if (preg_match('/(?<![\w-])data-shop\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $raw, $m)) {
            $shop = trim(($m[1] ?? '') !== '' ? $m[1] : ($m[2] ?? ''));

            return self::normalizeShopIdentity(html_entity_decode($shop, ENT_QUOTES, 'UTF-8'));
        }

        return '';
    }

    /**
     * Public widget values, or null when the chat button must not be shown.
     *
     * @return array{shop: string, widget_key: string, api_base: string, chat_url: string, direct_path: string, script_url: string, style_url: string}|null
     */
    public static function values(): ?array
    {
        $enabled = core()->getConfigData(self::CONFIG_PREFIX.'enabled');

        if (! filter_var($enabled, FILTER_VALIDATE_BOOLEAN)) {
            return null;
        }

        $rawKey = core()->getConfigData(self::CONFIG_PREFIX.'widget_key');
        $key = self::extractWidgetKey($rawKey);

        if ($key === '') {
            return null;
        }

        $shop = self::normalizeShopIdentity(core()->getConfigData(self::CONFIG_PREFIX.'shop_address'));

        if ($shop === '') {
            $shop = self::extractShopFromPaste($rawKey);
        }

        if ($shop === '') {
            $shop = self::normalizeShopIdentity(request()->getHttpHost());
        }

        if ($shop === '') {
            return null;
        }

        return [
            'shop' => $shop,
            'widget_key' => $key,
            'api_base' => self::API_BASE,
            'chat_url' => self::API_BASE.self::BAGISTO_CHAT_PATH,
            'direct_path' => self::BAGISTO_CHAT_PATH,
            'script_url' => self::SCRIPT_URL,
            'style_url' => self::STYLE_URL,
        ];
    }
}
