{{-- The GoHighLevel chat bubble. Loaded after the visitor first interacts (or after 6s) so it never slows the page. --}}
@php $widget = \App\Models\SiteSetting::get('chat_widget_id'); @endphp
@if ($widget)
<script>
    (function () {
        var done = false;
        function load() {
            if (done) return; done = true;
            var s = document.createElement('script');
            s.src = 'https://widgets.leadconnectorhq.com/loader.js';
            s.setAttribute('data-resources-url', 'https://widgets.leadconnectorhq.com/chat-widget/loader.js');
            s.setAttribute('data-widget-id', @json($widget));
            document.body.appendChild(s);
        }
        ['scroll', 'pointerdown', 'keydown', 'touchstart'].forEach(function (e) { window.addEventListener(e, load, { once: true, passive: true }); });
        setTimeout(load, 6000);
    })();
</script>
@endif
