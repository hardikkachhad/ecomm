<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/gmp-logo.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-3xl border border-slate-200 shadow-xl p-8 text-center space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-2xl font-extrabold">
            403
        </div>
        <div class="space-y-2">
            <h1 class="text-2xl font-extrabold text-slate-900">This Page Is Not Accessible</h1>
            <p class="text-sm text-slate-500">
                You do not have permission to access this page. Contact your Admin to request access.
            </p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <button type="button" onclick="window.history.back()"
                    class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                &larr; Go Back
            </button>
            <a href="{{ auth()->check() && auth()->user()->canAccessAdminPanel() ? route(auth()->user()->firstAdminRoute()) : route('home') }}"
               class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition">
                Back to Allowed Page
            </a>
        </div>
    </div>
</body>
</html>
