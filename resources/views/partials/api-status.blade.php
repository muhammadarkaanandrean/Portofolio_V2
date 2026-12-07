{{-- Panel status API (bukti pengerjaan Latihan 5a). Dipanggil dari welcome.blade.php --}}
<div style="position:fixed; bottom:20px; left:20px; z-index:9999; background:#0f172a; color:#f1f5f9;
            padding:20px 24px; border-radius:12px; font-family:monospace; font-size:13px;
            box-shadow:0 4px 24px rgba(0,0,0,0.4); max-width:340px; line-height:1.7;">
    <div style="color:#38bdf8; font-weight:bold; font-size:14px; margin-bottom:8px;">
        🚀 API Status — Latihan 5a
    </div>
    <div>🎓 <strong>Muhammad Arkaan Andrean</strong></div>
    <div>🆔 NPM: <strong>24312242</strong></div>
    <div>📦 Laravel: <strong>{{ app()->version() }}</strong></div>
    <hr style="border-color:#334155; margin:10px 0;">
    <div style="color:#86efac; font-size:12px; font-weight:bold; margin-bottom:4px;">ENDPOINT AKTIF:</div>
    @foreach ([
        '/api/portfolio/profile',
        '/api/portfolio/skills',
        '/api/portfolio/projects',
        '/api/portfolio/experiences',
        '/api/portfolio/certificates',
    ] as $endpoint)
        <div>
            <span style="color:#fbbf24;">GET</span>
            <a href="{{ url($endpoint) }}" target="_blank" style="color:#93c5fd; text-decoration:none;">{{ $endpoint }}</a>
        </div>
    @endforeach
</div>
