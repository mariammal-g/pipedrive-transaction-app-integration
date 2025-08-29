<!DOCTYPE html>
<html>
<head>
    <title>Pipedrive Panel</title>
    <script src="https://cdn.jsdelivr.net/npm/@pipedrive/app-extensions-sdk@0/dist/index.umd.js"></script>
</head>
<body>
    <h2>Customer: {{ $email }}</h2>

    @if (!empty($data))
        <h3>Transactions</h3>
        <ul>
            @foreach ($data['charges'] ?? [] as $charge)
                <li>
                    Transaction ID: {{ $charge['id'] }},
                    Amount: ${{ number_format($charge['amount'] / 100, 2) }},
                    Status: {{ $charge['status'] }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No data found for this email.</p>
    @endif

    <script>
        (async function() {
            const sdk = await new AppExtensionsSDK().initialize();
        })();
    </script>
</body>
</html>
