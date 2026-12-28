@if (config("services.turnstile.site_key"))
  <div class="cf-turnstile" data-sitekey="{{ config("services.turnstile.site_key") }}" data-language="es"></div>
  @error("turnstile")<p class="lead-error">{{ $message }}</p>@enderror
  @once
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  @endonce
@endif
