<link rel="preload" href="{{ asset('storage/languages/en.svg') }}" as="image">
<style>
.language-switch { position:relative; display:inline-grid; grid-template-columns:repeat(3,72px); align-items:center; flex:none; padding:4px; border:0; border-radius:9999px; background:#fdfdfd; box-shadow:0 4px 16px rgb(15 23 42 / .1); }
.language-thumb { position:absolute; top:4px; left:4px; z-index:0; width:72px; height:36px; border-radius:9999px; background:#f1f3f5; transform:translateX(calc(var(--language-index) * 100%)); transition:transform 250ms ease,background-color 180ms; pointer-events:none; }
.language-option { position:relative; z-index:1; display:inline-flex; align-items:center; justify-content:center; gap:6px; width:72px; height:36px; padding:0; border:0; border-radius:9999px; background:transparent; color:#6b7280; font-size:14px; font-weight:400; white-space:nowrap; cursor:pointer; transition:color 180ms; }
.language-option.is-active { color:#111827; font-weight:600; }
.language-option:focus-visible { outline:2px solid #0150f5; outline-offset:2px; }
.language-option:disabled { cursor:default; }
.language-option img { width:20px; height:20px; flex:none; object-fit:cover; border-radius:50%; }
.dark .language-switch { background:#1f2937; box-shadow:0 4px 16px rgb(0 0 0 / .24); }
.dark .language-thumb { background:#374151; }
.dark .language-option { color:#9ca3af; }
.dark .language-option.is-active { color:#f9fafb; }
@media (max-width:390px) { .language-switch { grid-template-columns:repeat(3,58px); padding:4px; } .language-thumb { width:58px; } .language-option { width:58px; gap:4px; font-size:12px; } .language-option img { width:18px; height:18px; } }
@media (prefers-reduced-motion:reduce) { .language-thumb, .language-option { transition:none; } }
</style>
