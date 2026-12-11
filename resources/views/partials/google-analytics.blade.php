@php
    $gaMeasurementId = trim((string) config('services.analytics.measurement_id'));
    $gaEnabled = (bool) config('services.analytics.enabled', true);
@endphp
@if($gaEnabled && $gaMeasurementId !== '')
    <!-- Google Analytics 4 (gtag.js) with Consent Mode v2 -->
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}

        (function () {
            var analyticsStorage = 'granted';
            var adStorage = 'granted';

            try {
                var savedConsent = localStorage.getItem('brx_cookie_consent');
                if (savedConsent) {
                    var prefs = JSON.parse(savedConsent);
                    if (typeof prefs.analytics === 'boolean') {
                        analyticsStorage = prefs.analytics ? 'granted' : 'denied';
                    }
                    if (typeof prefs.marketing === 'boolean') {
                        adStorage = prefs.marketing ? 'granted' : 'denied';
                    }
                }
            } catch (e) {}

            gtag('consent', 'default', {
                'analytics_storage': analyticsStorage,
                'ad_storage': adStorage,
                'ad_user_data': adStorage,
                'ad_personalization': adStorage
            });
        })();

        window.addEventListener('brx:cookieConsentChanged', function (event) {
            if (!event || !event.detail || typeof window.gtag !== 'function') {
                return;
            }
            var analyticsStorage = event.detail.analytics ? 'granted' : 'denied';
            var adStorage = event.detail.marketing ? 'granted' : 'denied';
            window.gtag('consent', 'update', {
                'analytics_storage': analyticsStorage,
                'ad_storage': adStorage,
                'ad_user_data': adStorage,
                'ad_personalization': adStorage
            });
        });
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gaMeasurementId) }}"></script>
    <script>
        gtag('js', new Date());
        gtag('config', @json($gaMeasurementId));
    </script>
@endif
