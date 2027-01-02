<div>
    <label for="{{ $id }}" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">{{ $label }}</label>
    <div class="relative">
        <input id="{{ $id }}" type="password" name="{{ $name }}" @required($required ?? true)
               @if(!empty($autocomplete)) autocomplete="{{ $autocomplete }}" @endif
               placeholder="{{ $placeholder }}"
               class="w-full pl-4 pr-11 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
        <button type="button"
                data-password-toggle="{{ $id }}"
                aria-label="Show {{ strtolower($label) }}"
                aria-pressed="false"
                title="Show / Hide password"
                class="password-toggle-btn absolute inset-y-0 right-0 px-3.5 flex items-center justify-center text-slate-400 hover:text-orange-500 focus:outline-none transition">
            <svg class="icon-eye w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <svg class="icon-eye-off w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
            </svg>
        </button>
    </div>
</div>

@once
    <style>
        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }
    </style>
    @push('scripts')
    <script>
        (function () {
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.password-toggle-btn');
                if (!btn) return;
                const input = document.getElementById(btn.dataset.passwordToggle);
                if (!input) return;

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                btn.querySelector('.icon-eye')?.classList.toggle('hidden', isHidden);
                btn.querySelector('.icon-eye-off')?.classList.toggle('hidden', !isHidden);
                btn.classList.toggle('text-orange-500', isHidden);
                btn.classList.toggle('text-slate-400', !isHidden);
            });
        })();
    </script>
    @endpush
@endonce
