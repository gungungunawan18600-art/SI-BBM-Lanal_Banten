<x-guest-layout>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    .login-wrap {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 590px;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 32px 80px rgba(15,23,42,0.18), 0 0 0 0.5px rgba(99,102,241,0.15);
        max-width: 860px;
        width: 100%;
    }

    /* ── PANEL KIRI ── */
    .login-left {
        background: linear-gradient(155deg, #1e1b4b 0%, #1a1040 60%, #0f0a2e 100%);
        padding: 3rem 2.75rem;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        position: relative; overflow: hidden; text-align: center;
    }

    .noise {
        position: absolute; inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
        opacity: 0.4; pointer-events: none;
    }
    .orb { position: absolute; border-radius: 50%; filter: blur(40px); pointer-events: none; }
    .orb1 { width: 260px; height: 260px; top: -80px; left: -60px; background: radial-gradient(circle, rgba(99,102,241,0.25) 0%, transparent 70%); }
    .orb2 { width: 200px; height: 200px; bottom: -60px; right: -40px; background: radial-gradient(circle, rgba(139,92,246,0.2) 0%, transparent 70%); }
    .orb3 { width: 140px; height: 140px; top: 45%; left: 50%; transform: translate(-50%,-50%); background: radial-gradient(circle, rgba(79,70,229,0.15) 0%, transparent 70%); }
    .ring { position: absolute; border-radius: 50%; border: 0.5px solid rgba(165,180,252,0.08); pointer-events: none; }
    .r1 { width: 500px; height: 500px; top: -200px; left: -160px; }
    .r2 { width: 350px; height: 350px; bottom: -150px; right: -120px; }

    .left-content { position: relative; z-index: 2; display: flex; flex-direction: column; align-items: center; }

    .logo-wrap {
        position: relative; margin-bottom: 2rem;
        width: 170px; height: 170px;
        display: flex; align-items: center; justify-content: center;
    }
    .logo-pulse {
        position: absolute; inset: -18px; border-radius: 50%;
        border: 0.5px solid rgba(99,102,241,0.12);
        animation: pulse 3s ease-in-out infinite;
    }
    .logo-pulse2 {
        position: absolute; inset: -8px; border-radius: 50%;
        border: 0.5px solid rgba(99,102,241,0.2);
        animation: pulse 3s ease-in-out infinite 0.5s;
    }
    @keyframes pulse {
        0%, 100% { opacity: 0.4; transform: scale(1); }
        50% { opacity: 1; transform: scale(1.02); }
    }
    .logo-bg {
        width: 150px; height: 150px; border-radius: 50%;
        background: linear-gradient(135deg, rgba(99,102,241,0.15) 0%, rgba(139,92,246,0.1) 100%);
        border: 0.5px solid rgba(165,180,252,0.25);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 0 40px rgba(99,102,241,0.2), inset 0 0 20px rgba(165,180,252,0.05);
    }
    .logo-bg img {
        width: 108px; height: 108px; object-fit: contain;
        filter: drop-shadow(0 4px 20px rgba(99,102,241,0.5));
    }

    .app-chip {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(99,102,241,0.12);
        border: 0.5px solid rgba(99,102,241,0.25);
        border-radius: 20px; padding: 5px 12px; margin-bottom: 0.8rem;
    }
    .app-chip span { font-size: 9px; color: #a5b4fc; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; }
    .chip-dot { width: 4px; height: 4px; border-radius: 50%; background: #6366f1; }

    .sys-title { font-size: 26px; font-weight: 700; color: #eef2ff; line-height: 1.15; letter-spacing: -0.02em; margin-bottom: 0.35rem; }
    .sys-title em { font-style: normal; color: #a5b4fc; }

    .grad-line {
        width: 40px; height: 1.5px;
        background: linear-gradient(90deg, transparent, #6366f1, transparent);
        margin: 0.8rem auto; border-radius: 2px;
    }
    .sys-sub { font-size: 11.5px; color: rgba(148,163,184,0.65); line-height: 1.65; max-width: 200px; }

    .tag-row { display: flex; gap: 7px; margin-top: 1.5rem; flex-wrap: wrap; justify-content: center; }
    .tag {
        font-size: 9.5px; color: #818cf8;
        background: rgba(99,102,241,0.08);
        border: 0.5px solid rgba(99,102,241,0.18);
        border-radius: 20px; padding: 4px 10px;
        display: flex; align-items: center; gap: 4px; letter-spacing: 0.04em;
    }

    .left-foot {
        position: absolute; bottom: 1.25rem; left: 0; right: 0;
        display: flex; align-items: center; justify-content: center; gap: 8px; z-index: 2;
    }
    .sdot-wrap { position: relative; width: 8px; height: 8px; }
    .sdot { width: 6px; height: 6px; border-radius: 50%; background: #4ade80; position: absolute; top: 1px; left: 1px; }
    .sdot-ring { width: 8px; height: 8px; border-radius: 50%; border: 1px solid rgba(74,222,128,0.4); position: absolute; top: 0; left: 0; animation: ping 2s ease-in-out infinite; }
    @keyframes ping { 0%,100%{transform:scale(1);opacity:.6} 50%{transform:scale(1.6);opacity:0} }
    .foot-txt { font-size: 10px; color: rgba(100,116,139,0.55); letter-spacing: 0.08em; }

    /* ── PANEL KANAN ── */
    .login-right {
        background: #ffffff;
        padding: 3rem 2.75rem;
        display: flex; flex-direction: column; justify-content: center;
        position: relative; overflow: hidden;
    }
    .login-right::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, #6366f1, #8b5cf6, #6366f1);
    }

    .portal-badge {
        display: inline-flex; align-items: center; gap: 7px;
        background: linear-gradient(135deg, #eef2ff, #f5f3ff);
        border: 0.5px solid #c7d2fe;
        border-radius: 20px; padding: 6px 14px; margin-bottom: 1.1rem;
    }
    .portal-badge-ico { width: 18px; height: 18px; background: #6366f1; border-radius: 6px; display: flex; align-items: center; justify-content: center; }
    .portal-badge span { font-size: 10px; color: #3730a3; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; }

    .form-title { font-size: 23px; font-weight: 800; color: #0f172a; line-height: 1.2; letter-spacing: -0.025em; margin-bottom: 0.3rem; }
    .form-title .highlight {
        background: linear-gradient(135deg, #4338ca, #7c3aed);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-sep { display: flex; align-items: center; gap: 10px; margin: 0.75rem 0; }
    .sep-line { flex: 1; height: 0.5px; background: linear-gradient(90deg, #e2e8f0, transparent); }
    .sep-line.r { background: linear-gradient(90deg, transparent, #e2e8f0); }
    .sep-badge {
        display: flex; align-items: center; gap: 5px;
        background: #f8fafc; border: 0.5px solid #e2e8f0;
        border-radius: 8px; padding: 4px 10px;
        font-size: 10px; color: #94a3b8;
    }

    .form-sub { font-size: 12px; color: #94a3b8; line-height: 1.65; margin-bottom: 1.75rem; }
    .form-sub b { color: #475569; font-weight: 600; }

    .field { margin-bottom: 1.1rem; }
    .field-label { display: block; font-size: 10px; font-weight: 700; color: #64748b; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 7px; }

    .inp-wrap { position: relative; display: flex; align-items: center; }
    .inp-ico { position: absolute; left: 13px; display: flex; color: #c7d2fe; pointer-events: none; }
    .inp-field {
        width: 100%; background: #f8fafc !important;
        border: 1px solid #e8ecf4 !important;
        border-radius: 11px !important;
        padding: 11.5px 13px 11.5px 40px !important;
        font-size: 13px; color: #0f172a; outline: none;
        transition: all 0.2s; font-family: inherit;
    }
    .inp-field::placeholder { color: #d1d5db; }
    .inp-field:focus {
        border-color: #6366f1 !important;
        background: #fafbff !important;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.1) !important;
    }
    .eye-btn { position: absolute; right: 12px; background: none; border: none; cursor: pointer; color: #c7d2fe; display: flex; padding: 0; transition: color 0.15s; }
    .eye-btn:hover { color: #6366f1; }

    .row-opt { display: flex; align-items: center; margin-bottom: 1.4rem; }
    .chk-label { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #94a3b8; cursor: pointer; }
    .chk-box { width: 13px; height: 13px; accent-color: #6366f1; }

    .btn-submit {
        width: 100%;
        background: linear-gradient(135deg, #312e81 0%, #4338ca 50%, #4f46e5 100%);
        border: none; border-radius: 11px;
        padding: 13px; font-size: 11px; font-weight: 700;
        color: #fff; letter-spacing: 0.18em; text-transform: uppercase; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: all 0.25s; font-family: inherit;
        box-shadow: 0 4px 20px rgba(79,70,229,0.3), 0 1px 0 rgba(255,255,255,0.1) inset;
        position: relative; overflow: hidden;
    }
    .btn-submit::after {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.07));
        border-radius: 11px;
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(79,70,229,0.4); }
    .btn-submit:active { transform: translateY(0); }

    .sec-strip {
        display: flex; align-items: center; justify-content: center; gap: 14px;
        margin-top: 1.4rem; padding-top: 1.1rem;
        border-top: 0.5px solid #f1f5f9;
    }
    .sec-item { display: flex; align-items: center; gap: 5px; font-size: 10.5px; color: #cbd5e1; }
    .sec-sep { width: 1px; height: 11px; background: #e8ecf4; }

    .back-link { text-align: center; margin-top: 1.1rem; }
    .back-link a { font-size: 11px; color: #cbd5e1; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; letter-spacing: 0.05em; transition: color 0.2s; }
    .back-link a:hover { color: #6366f1; }
</style>

<div class="login-wrap">

    {{-- ── PANEL KIRI: Logo & Branding ── --}}
    <div class="login-left">
        <div class="noise"></div>
        <div class="orb orb1"></div>
        <div class="orb orb2"></div>
        <div class="orb orb3"></div>
        <div class="ring r1"></div>
        <div class="ring r2"></div>

        <div class="left-content">
            <div class="logo-wrap">
                <div class="logo-pulse"></div>
                <div class="logo-pulse2"></div>
                <div class="logo-bg">
                    <img src="{{ asset('images/logo_lanal.png') }}" alt="Logo Lanal Banten">
                </div>
            </div>

            <div class="app-chip">
                <div class="chip-dot"></div>
                <span>SI-BBM Lanal Banten</span>
            </div>

            <div class="sys-title">SIP BBM<br><em>LANAL BANTEN</em></div>
            <div class="grad-line"></div>
            <div class="sys-sub">Platform digital terintegrasi pengelolaan BBM TNI Angkatan Laut Banten</div>

            <div class="tag-row">
                <div class="tag">
                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Terenkripsi
                </div>
                <div class="tag">
                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Real-time
                </div>
                <div class="tag">
                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    Terpadu
                </div>
            </div>
        </div>

        <div class="left-foot">
            <div class="sdot-wrap">
                <div class="sdot"></div>
                <div class="sdot-ring"></div>
            </div>
            <span class="foot-txt">Lanal Banten · TNI AL · Sistem Aktif</span>
        </div>
    </div>

    {{-- ── PANEL KANAN: Form Login ── --}}
    <div class="login-right">

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <div class="portal-badge">
            <div class="portal-badge-ico">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <span>Portal Anggota Resmi</span>
        </div>

        <div class="form-title">
            <span class="highlight">Selamat Datang Di SI-BBM Lanal Banten</span>
        </div>

        <div class="form-sep">
            <div class="sep-line"></div>
            <div class="sep-badge">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Akses Aman
            </div>
            <div class="sep-line r"></div>
        </div>

        <div class="form-sub">
            Masukkan <b>NRP atau email resmi</b> yang terdaftar di sistem untuk mengakses dashboard pengelolaan BBM.
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- NRP / Email --}}
            <div class="field">
                <label class="field-label" for="email">NRP / Email Anggota</label>
                <div class="inp-wrap">
                    <span class="inp-ico">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    </span>
                    <input
                        id="email"
                        class="inp-field"
                        type="text"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan NRP atau email"
                        required autofocus autocomplete="username"
                    />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Kata Sandi --}}
            <div class="field">
                <label class="field-label" for="password">Kata Sandi</label>
                <div class="inp-wrap">
                    <span class="inp-ico">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input
                        id="password"
                        class="inp-field"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required autocomplete="current-password"
                    />
                    <button type="button" class="eye-btn" onclick="togglePassword()" aria-label="Tampilkan kata sandi">
                        <svg id="eye-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Ingat Saya --}}
            <div class="row-opt">
                <label class="chk-label">
                    <input class="chk-box" type="checkbox" name="remember">
                    {{ __('Ingat saya di perangkat ini') }}
                </label>
            </div>

            {{-- Tombol Login --}}
            <button type="submit" class="btn-submit">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                {{ __('Masuk ke Sistem') }}
            </button>

            {{-- Security Strip --}}
            <div class="sec-strip">
                <div class="sec-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#c7d2fe" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    SSL Enkripsi
                </div>
                <div class="sec-sep"></div>
                <div class="sec-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#c7d2fe" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/></svg>
                    Server Lokal
                </div>
                <div class="sec-sep"></div>
                <div class="sec-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#c7d2fe" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Data Privat
                </div>
            </div>

        </form>

        <div class="back-link">
            <a href="{{ url('/') }}">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                {{ __('Kembali ke beranda') }}
            </a>
        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const pw = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        if (pw.type === 'password') {
            pw.type = 'text';
            icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
        } else {
            pw.type = 'password';
            icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        }
    }
</script>
</x-guest-layout>