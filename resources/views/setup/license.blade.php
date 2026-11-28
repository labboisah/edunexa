<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Activate EduNexa</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #152a3a; background: #f2f6f8; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 28px 16px; }
        main { width: min(100%, 980px); display: grid; grid-template-columns: 1fr 1fr; overflow: hidden; border: 1px solid #dce6eb; border-radius: 18px; background: #fff; box-shadow: 0 20px 55px #17364b14; }
        .intro { padding: clamp(28px, 5vw, 54px); color: #fff; background: linear-gradient(145deg, #123d52, #087f79); }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; color: #b9e8df; font-size: 12px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: #70dfb2; box-shadow: 0 0 0 4px #70dfb226; }
        h1 { margin: 28px 0 14px; font-size: clamp(30px, 4vw, 43px); line-height: 1.08; letter-spacing: -.035em; }
        .intro p { max-width: 390px; color: #d6e9ec; line-height: 1.7; }
        ol { display: grid; gap: 16px; margin: 34px 0 0; padding: 0; list-style: none; }
        li { display: flex; align-items: center; gap: 12px; color: #e6f3f3; font-size: 14px; }
        li span { display: grid; width: 28px; height: 28px; place-items: center; border: 1px solid #ffffff55; border-radius: 50%; color: #b9e8df; font-size: 11px; }
        .panel { padding: clamp(26px, 4vw, 42px); }
        .icon { display: grid; width: 44px; height: 44px; place-items: center; border-radius: 13px; color: #087f79; background: #e6f5f1; font-size: 21px; }
        h2 { margin: 18px 0 6px; font-size: 22px; letter-spacing: -.02em; }
        .muted { margin: 0 0 22px; color: #607582; font-size: 14px; line-height: 1.55; }
        .notice { margin: 14px 0; padding: 12px 14px; border: 1px solid #d7e5ec; border-radius: 10px; color: #315363; background: #f2f8fa; font-size: 13px; line-height: 1.5; }
        .success { border-color: #b7e6cf; color: #176341; background: #effaf3; }
        .error { border-color: #f0c6c4; color: #852e2b; background: #fff4f3; }
        .field { margin: 18px 0; }
        label { display: block; margin-bottom: 7px; color: #263f4e; font-size: 13px; font-weight: 700; }
        input { width: 100%; min-height: 45px; padding: 11px 12px; border: 1px solid #cbd9df; border-radius: 9px; color: #193444; background: #fff; font: inherit; font-size: 14px; }
        input:focus { outline: 3px solid #0a958326; border-color: #078a7c; }
        small { display: block; margin-top: 7px; color: #708590; font-size: 12px; line-height: 1.45; }
        button { width: 100%; min-height: 46px; margin-top: 6px; border: 0; border-radius: 9px; color: #fff; background: #087f79; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
        button:hover { background: #066b66; }
        button.secondary { margin-top: 12px; border: 1px solid #ccd9df; color: #365464; background: #fff; }
        .privacy { margin: 20px 0 0; color: #758893; font-size: 11px; line-height: 1.5; }
        footer { grid-column: 1 / -1; padding: 14px; border-top: 1px solid #e7eef1; color: #788b95; text-align: center; font-size: 11px; }
        @media (max-width: 700px) { main { grid-template-columns: 1fr; } .intro { padding: 28px; } h1 { margin-top: 19px; } ol { gap: 11px; margin-top: 22px; } footer { grid-column: auto; } }
    </style>
</head>
<body>
<main>
    <section class="intro">
        <div class="eyebrow"><span class="dot"></span> EduNexa setup</div>
        <h1>Your school workspace starts here.</h1>
        <p>Connect this EduNexa installation to KernelBridge with the activation code issued for your subscription.</p>
        <ol aria-label="Activation steps">
            <li><span>01</span> Enter your private activation code</li>
            <li><span>02</span> Verify this installation with KernelBridge</li>
            <li><span>03</span> Continue to your EduNexa workspace</li>
        </ol>
    </section>
    <section class="panel" aria-labelledby="activation-heading">
        <div class="icon" aria-hidden="true">&#10003;</div>
        <h2 id="activation-heading">{{ $hasUsableLicense ? 'License status' : 'Activate EduNexa' }}</h2>
        <p class="muted">{{ $hasUsableLicense ? 'This installation is connected to KernelBridge.' : 'Enter the license key provided for your EduNexa subscription.' }}</p>

        @if (session('kernelbridge_license_status'))
            <div class="notice success" role="status">{{ session('kernelbridge_license_status') }}</div>
        @endif
        @if (! $hasUsableLicense)
            <div class="notice" role="status">{{ $activationMessage }}</div>
        @endif
        @if ($errors->any())
            <div class="notice error" role="alert">{{ $errors->first() }}</div>
        @endif

        @if ($hasUsableLicense)
            <div class="field"><label for="product-code">Product</label><input id="product-code" value="{{ $productCode }}" readonly></div>
            <div class="field"><label for="license-status">License status</label><input id="license-status" value="{{ ucfirst($state->status) }}" readonly></div>
            <form method="POST" action="{{ route('setup.license.verify') }}">
                @csrf
                <button type="submit">Verify this installation</button>
            </form>
            <form method="POST" action="{{ route('setup.license.deactivate') }}">
                @csrf
                @method('DELETE')
                <button class="secondary" type="submit">Deactivate this installation</button>
            </form>
        @else
            <form method="POST" action="{{ route('setup.license.activate') }}">
                @csrf
                <div class="field">
                    <label for="license_key">License key</label>
                    <input id="license_key" name="license_key" value="{{ old('license_key') }}" required maxlength="255" autocomplete="off" spellcheck="false" placeholder="Paste your private activation key">
                </div>
                <div class="field">
                    <label for="device_name">Computer name</label>
                    <input id="device_name" name="device_name" value="{{ old('device_name', gethostname() ?: config('app.name')) }}" required maxlength="255" autocomplete="off">
                </div>
                <div class="field">
                    <label for="platform_url">EduNexa URL</label>
                    <input id="platform_url" name="platform_url" type="url" value="{{ old('platform_url', config('app.url')) }}" required maxlength="2048" autocomplete="url" placeholder="https://school.example.com">
                    <small>Enter the URL people use to open this EduNexa installation. Do not enter the KernelBridge API URL.</small>
                </div>
                <button type="submit">Activate EduNexa</button>
            </form>
        @endif

        <p class="privacy">Your license key is sent securely to KernelBridge and is never shown after submission. Keep the key and API token private.</p>
    </section>
    <footer>EduNexa licensing · Product {{ $productCode !== '' ? $productCode : 'not configured' }}</footer>
</main>
</body>
</html>
