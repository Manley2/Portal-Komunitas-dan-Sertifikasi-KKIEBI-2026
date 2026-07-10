<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ $title ?? 'Poster Sertifikasi' }}</title>

        <style>
            :root {
                color-scheme: light;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #f4f6fb;
                font-family: "Instrument Sans", system-ui, -apple-system, BlinkMacSystemFont,
                    "Segoe UI", sans-serif;
                color: #0f172a;
                padding: 24px;
            }

            .poster-wrap {
                max-width: min(100%, 1200px);
                max-height: calc(100vh - 80px);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .poster-image {
                width: 100%;
                max-width: 100%;
                max-height: calc(100vh - 80px);
                object-fit: contain;
                border-radius: 16px;
                box-shadow: 0 24px 50px rgba(15, 23, 42, 0.18);
                background: #ffffff;
            }

            .close-button {
                position: fixed;
                top: 20px;
                right: 20px;
                width: 44px;
                height: 44px;
                border-radius: 999px;
                background: #ffffff;
                border: 1px solid rgba(15, 23, 42, 0.12);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                line-height: 1;
                text-decoration: none;
                color: #0f172a;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
            }

            .close-button:hover {
                background: #e2e8f0;
            }

            .close-button:focus-visible {
                outline: 2px solid #2563eb;
                outline-offset: 2px;
            }
        </style>
    </head>
    <body>
        <a
            href="{{ $backUrl ?? route('admin.sertifikasi') }}"
            class="close-button"
            aria-label="Kembali ke dashboard admin"
            title="Kembali ke dashboard admin"
            data-back-url="{{ $backUrl ?? route('admin.sertifikasi') }}"
        >
            &times;
        </a>

        <div class="poster-wrap">
            <img src="{{ $posterUrl }}" alt="Poster Sertifikasi" class="poster-image" />
        </div>

        <script>
            const closeButton = document.querySelector('.close-button');
            if (closeButton) {
                closeButton.addEventListener('click', (event) => {
                    event.preventDefault();
                    const fallbackUrl = closeButton.dataset.backUrl || closeButton.getAttribute('href');
                    if (window.history.length > 1) {
                        window.history.back();
                    } else if (fallbackUrl) {
                        window.location.href = fallbackUrl;
                    }
                });
            }
        </script>
    </body>
</html>
