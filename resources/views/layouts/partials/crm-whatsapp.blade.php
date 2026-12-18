{{--
    The CRM's "Write to us in WhatsApp" widget (CRM: Settings -> WhatsApp widget): a round
    floating button on every page. Off until CRM_WA_WIDGET_KEY is set.
    The site shares its domain with the app (/mileage), so a user signed in there has the
    app's JWT in the "token" cookie; the app signs them at /api/crm/whatsapp-sign and the
    widget then opens WhatsApp without a form. The widget reads window.CrmWhatsAppSettings
    at every click.
--}}
@if (config('services.crm.wa_widget_key'))
<script>
  (function () {
    var settings = window.CrmWhatsAppSettings = window.CrmWhatsAppSettings || {};
    // The visitor as the site knows it: the click can be followed back to the visits.
    settings.visitor = @json((string) request()->cookie('ic_settings_id', ''));

    function cookie(name) {
      var match = document.cookie.match('(?:^|; )' + name + '=([^;]*)');
      return match ? decodeURIComponent(match[1]) : null;
    }

    var token = cookie('token');
    if (!token || !window.fetch) {
      return;
    }
    fetch('/api/crm/whatsapp-sign', {
      headers: { Authorization: 'Bearer ' + token, Accept: 'application/json' },
      credentials: 'same-origin'
    })
      .then(function (response) { return response.ok ? response.json() : null; })
      .then(function (data) {
        if (data && data.p && data.s) {
          settings.p = data.p;
          settings.s = data.s;
        }
      })
      .catch(function () {});
  })();
</script>
<script async src="{{ rtrim(config('services.crm.url'), '/') }}/wa/widget.js?site={{ urlencode(config('services.crm.wa_widget_key')) }}"></script>
@endif
