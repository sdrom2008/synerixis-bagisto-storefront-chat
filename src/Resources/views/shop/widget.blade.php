{{--
    Storefront chat button for buyers. Same markup and attributes as the existing
    Synerixis storefront chat snippet. No product notice, registration link or ad.
--}}
@php($synerixisChat = \Synerixis\StorefrontChat\Support\Widget::values())
@if ($synerixisChat)
<!-- synerixis-bagisto-package:start -->
<link rel="stylesheet" type="text/css" id="synerixis-storefront-chat-css" href="{{ $synerixisChat['style_url'] }}">
<div id="synerixis-chat-root"
     class="synerixis-chat-root"
     data-synerixis-chat="1"
     data-synerixis-bagisto-package="1"
     data-shop="{{ $synerixisChat['shop'] }}"
     data-api-base="{{ $synerixisChat['api_base'] }}"
     data-chat-path="{{ $synerixisChat['chat_url'] }}"
     data-widget-key="{{ $synerixisChat['widget_key'] }}"
     data-direct-path="{{ $synerixisChat['direct_path'] }}">
  <button type="button"
          class="synerixis-chat-toggle"
          data-synerixis-toggle="1"
          aria-label="Open chat"
          aria-expanded="false">
    <svg class="sx-icon-chat" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v7A2.5 2.5 0 0 1 17.5 16H9l-3.8 3.2c-.7.6-1.7.1-1.7-.8V6.5Z" fill="currentColor"/>
      <circle cx="9" cy="10" r="1.15" fill="#fff"/>
      <circle cx="12" cy="10" r="1.15" fill="#fff"/>
      <circle cx="15" cy="10" r="1.15" fill="#fff"/>
    </svg>
    <svg class="sx-icon-close" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <path d="M6.5 6.5l11 11M17.5 6.5l-11 11" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
    </svg>
  </button>
  <div class="synerixis-chat-panel" data-synerixis-panel="1" role="dialog" aria-label="Chat" hidden>
    <header class="synerixis-chat-header">
      <div class="synerixis-chat-avatar" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v7A2.5 2.5 0 0 1 17.5 16H9l-3.8 3.2c-.7.6-1.7.1-1.7-.8V6.5Z" fill="currentColor"/>
        </svg>
      </div>
      <div class="synerixis-chat-header-text">
        <p class="synerixis-chat-title">Chat with us</p>
        <p class="synerixis-chat-subtitle">We typically reply in a few minutes</p>
      </div>
      <button type="button" class="synerixis-chat-close" data-synerixis-close="1" aria-label="Close chat">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M6.5 6.5l11 11M17.5 6.5l-11 11" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
      </button>
    </header>
    <div class="synerixis-chat-messages" data-synerixis-messages="1">
      <div class="synerixis-chat-welcome" data-synerixis-welcome="1">
        <strong>Hi there</strong>
        <p>Ask about your order, shipping, or anything else.</p>
      </div>
    </div>
    <div class="synerixis-chat-preview" data-synerixis-preview="1" hidden></div>
    <form class="synerixis-chat-form" data-synerixis-form="1">
      <input type="file" class="synerixis-chat-file" data-synerixis-file="1"
             accept="image/jpeg,image/png,image/webp,image/gif" multiple hidden aria-hidden="true" />
      <button type="button" class="synerixis-chat-attach" data-synerixis-attach="1" aria-label="Attach image" title="Attach image">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M8 12.5 14.5 6A3.2 3.2 0 1 1 19 10.5l-8.2 8.2a4.5 4.5 0 0 1-6.4-6.4L13 3.7"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
      <input type="text" class="synerixis-chat-input" data-synerixis-input="1" name="message"
             placeholder="Type a message..." autocomplete="off" maxlength="2000" aria-label="Message" />
      <button type="submit" aria-label="Send">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M4.5 12h12M12.5 6.5 18 12l-5.5 5.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
    </form>
  </div>
</div>
<script type="text/javascript">
/*
 * Keeps one chat button on the page.
 * If the page also contains a chat widget that this package did not add
 * (for example a script pasted into the theme or into custom JavaScript),
 * remove the package's widget and its stylesheet and chat script tag.
 *
 * The check runs right after the package widget, and again when the document is
 * ready, because a script pasted into custom JavaScript is printed after this point.
 * The chat script starts on DOMContentLoaded too; this listener is registered
 * while the page is parsed, before the deferred chat script runs, so it runs first.
 */
(function () {
    'use strict';

    var ROOT_SEL = '.synerixis-chat-root, [data-synerixis-chat], #synerixis-chat-root';
    var MARK = 'data-synerixis-bagisto-package';

    function dedupe() {
        var packageRoots = document.querySelectorAll('[' + MARK + '="1"]');
        if (!packageRoots.length) { return; }

        var all = document.querySelectorAll(ROOT_SEL);
        var external = false;
        for (var i = 0; i < all.length; i++) {
            if ('1' !== all[i].getAttribute(MARK)) {
                external = true;
                break;
            }
        }
        if (!external) { return; }

        for (var j = 0; j < packageRoots.length; j++) {
            if (packageRoots[j].parentNode) { packageRoots[j].parentNode.removeChild(packageRoots[j]); }
        }

        var assets = [
            document.getElementById('synerixis-storefront-chat-css'),
            document.getElementById('synerixis-storefront-chat-js')
        ];
        for (var k = 0; k < assets.length; k++) {
            if (assets[k] && assets[k].parentNode) { assets[k].parentNode.removeChild(assets[k]); }
        }
    }

    dedupe();

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', dedupe);
    }
})();
</script>
<script type="text/javascript" defer id="synerixis-storefront-chat-js" src="{{ $synerixisChat['script_url'] }}"></script>
<!-- synerixis-bagisto-package:end -->
@endif
