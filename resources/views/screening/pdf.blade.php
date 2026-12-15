<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EarlyConnect Screening Report - {{ $record['id'] }}</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="p-4" onload="window.print()">
    <div class="container">
        <h4 class="fw-bold mb-1">EarlyConnect — M-CHAT-R™ Screening Report</h4>
        <p class="small text-muted">Record ID: {{ $record['id'] }} | Date: {{ $record['date'] }}</p>
        <hr>
        <p><strong>Child:</strong> {{ $record['child_name'] }} ({{ $record['age_months'] }} months)<br>
           <strong>Score:</strong> {{ $record['score'] }} / 20<br>
           <strong>Risk Level:</strong> {{ $record['risk_level'] }}</p>
        <div class="alert alert-secondary small">{{ $record['recommendation'] }}</div>
        <p class="small text-muted">Screening results only, not a diagnosis.</p>
    </div>
</body>
</html>
