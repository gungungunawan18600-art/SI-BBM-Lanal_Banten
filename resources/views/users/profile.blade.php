@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f4f7fa] p-4 md:p-8 animate-fade-in text-sm italic">
    
    {{-- ===================== BREADCRUMB & TITLE (Gagah & Tegas) ===================== --}}
    <div class="max-w-6xl mx-auto mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 w-full">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-[10px] font-black uppercase tracking-[0.25em] text-slate-400">
                    <li>SISTEM</li>
                    <li><i class="fas fa-chevron-right text-[7px] mx-1"></i></li>
                    <li class="text-indigo-600">PROFIL PERSONEL</li>
                </ol>
            </nav>
            <h2 class="text-3xl md:text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                ACCOUNT <span class="text-indigo-600">SETTINGS</span>
            </h2>
        </div>
        <div class="flex items-center gap-3 bg-white p-2.5 rounded-2xl shadow-md border border-slate-200 flex-shrink-0">
            <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-700 text-lg">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="pr-4">
                <p class="text-[9px] font-black text-slate-400 uppercase leading-none tracking-wider">Security Level</p>
                <p class="text-[11px] font-black text-emerald-600 uppercase mt-1 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-ping"></span>
                    MAXIMUM VERIFIED
                </p>
            </div>
        </div>
    </div>

    {{-- ===================== GRID UTAMA CONTENT ===================== --}}
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 w-full">
        
        {{-- 🪪 SISI KIRI: PROFILE ID CARD DIGITAL TACTICAL AL --}}
        <div class="lg:col-span-4">
            <div class="sticky top-24">
                <div class="bg-gradient-to-br from-[#000033] via-slate-900 to-[#000022] rounded-[2rem] overflow-hidden shadow-2xl border-b-8 border-indigo-700 text-white border border-white/5">
                    {{-- Banner Top dengan Aksen Carbon Fiber --}}
                    <div class="h-28 bg-gradient-to-r from-indigo-950 via-blue-900 to-indigo-950 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-15" style="background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');"></div>
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
                    </div>
                    
                    <div class="px-6 pb-8 -mt-14 relative z-10 flex flex-col items-center text-center">
                        {{-- Bingkai Avatar Ring Baja Menyala --}}
                        <div class="relative">
                            <div class="absolute -inset-1.5 bg-gradient-to-tr from-indigo-600 via-blue-500 to-amber-500 rounded-[2.2rem] blur opacity-40 animate-pulse"></div>
                            <div class="relative w-28 h-28 bg-slate-950 rounded-[2rem] p-1 shadow-2xl border border-white/20">
                                <div class="w-full h-full bg-gradient-to-b from-slate-900 to-black rounded-[1.7rem] flex items-center justify-center text-4xl font-black text-white shadow-inner tracking-tighter italic">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            </div>
                        </div>

                        <h3 class="mt-5 text-xl font-black text-white uppercase tracking-tighter leading-tight italic">{{ $user->name }}</h3>
                        <p class="text-[9px] font-black text-indigo-400 uppercase tracking-[0.35em] mt-1.5 not-italic">Official Administrator</p>
                        
                        <div class="w-full h-px bg-gradient-to-r from-transparent via-white/10 to-transparent my-5"></div>

                        {{-- Stats Mini Taktis --}}
                        <div class="grid grid-cols-2 gap-3 w-full">
                            <div class="bg-white/5 backdrop-blur-xl rounded-xl p-3 border border-white/10 text-left shadow-inner">
                                <p class="text-[8px] font-black text-slate-500 uppercase tracking-widest leading-none">Authority</p>
                                <p class="text-[11px] font-black text-indigo-300 uppercase mt-1.5 tracking-wide truncate">{{ $user->role ?: 'OPERATOR' }}</p>
                            </div>
                            <div class="bg-white/5 backdrop-blur-xl rounded-xl p-3 border border-white/10 text-left shadow-inner">
                                <p class="text-[8px] font-black text-slate-500 uppercase tracking-widest leading-none">Base</p>
                                <p class="text-[11px] font-black text-amber-400 uppercase mt-1.5 tracking-wide">Lanal Banten</p>
                            </div>
                        </div>

                        {{-- Metadata Info --}}
                        <div class="w-full mt-5 space-y-2.5 bg-black/20 p-3 rounded-xl border border-white/5 text-left">
                            <div class="flex items-center gap-3 text-slate-400 text-xs font-bold truncate">
                                <i class="fas fa-envelope text-indigo-400 w-4 text-center"></i>
                                <span class="truncate tracking-tight lowercase not-italic">{{ $user->email }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 text-xs font-bold">
                                <i class="fas fa-id-badge text-amber-500 w-4 text-center"></i>
                                <span class="uppercase tracking-wide text-[10px]">ID PERS: {{ str_pad($user->id_users, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-400 text-xs font-bold">
                                <i class="fas fa-clock text-emerald-400 w-4 text-center"></i>
                                <span class="tracking-wide text-[10px]">AKTIF SEJAK: {{ $user->created_at ? $user->created_at->format('M Y') : 'APR 2026' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 📝 SISI KANAN: FORM EDIT KREDENSIAL --}}
        <div class="lg:col-span-8">
            {{-- Alert Notifikasi --}}
            @if(session('success'))
                <div class="mb-5 p-4 bg-emerald-600 text-white rounded-2xl shadow-lg font-black text-xs uppercase tracking-wider flex items-center gap-3">
                    <i class="fas fa-check-circle text-xl"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-200 p-6 md:p-10 relative overflow-hidden w-full">
                {{-- Watermark Latar Belakang Taktis --}}
                <div class="absolute -bottom-12 -right-12 opacity-[0.02] rotate-12 pointer-events-none">
                    <i class="fas fa-user-shield text-[16rem]"></i>
                </div>

                <form action="{{ route('users.update', $user->id_users) }}" method="POST" class="relative z-10 space-y-6">
                    @csrf
                    @method('PUT')
                    
                    {{-- ── SEKSI 1: INFORMASI DASAR ── --}}
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 border-l-4 border-indigo-600 pl-3 mb-4">
                            <h4 class="text-xs font-black text-slate-800 uppercase tracking-[0.25em]">Informasi Dasar Personel</h4>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Input Nama --}}
                            <div class="group flex flex-col gap-1.5">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-3 group-focus-within:text-indigo-600 transition-colors">Nama Lengkap</label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors text-base"></i>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white focus:shadow-[0_0_15px_rgba(79,70,229,0.1)] rounded-xl pl-12 pr-5 py-3.5 font-black text-slate-800 outline-none transition-all uppercase shadow-inner">
                                </div>
                            </div>

                            {{-- Input Email --}}
                            <div class="group flex flex-col gap-1.5">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-3 group-focus-within:text-indigo-600 transition-colors">E-Mail Address</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors text-base"></i>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white focus:shadow-[0_0_15px_rgba(79,70,229,0.1)] rounded-xl pl-12 pr-5 py-3.5 font-black text-slate-800 outline-none transition-all lowercase not-italic shadow-inner">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── SEKSI 2: KREDENSIAL KEAMANAN ── --}}
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between gap-3 border-l-4 border-rose-600 pl-3 mb-4">
                            <h4 class="text-xs font-black text-slate-800 uppercase tracking-[0.25em]">Kredensial Keamanan Akun</h4>
                            <span class="text-[8px] bg-rose-50 text-rose-600 px-2.5 py-0.5 rounded-md font-black uppercase tracking-wider italic border border-rose-200">Optional Update</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Input Password Baru --}}
                            <div class="group flex flex-col gap-1.5">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-3 group-focus-within:text-rose-600 transition-colors">Password Baru</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-rose-500 transition-colors text-base"></i>
                                    <input type="password" name="password" 
                                           class="w-full bg-slate-50 border-2 border-slate-50 focus:border-rose-600 focus:bg-white focus:shadow-[0_0_15px_rgba(244,63,94,0.1)] rounded-xl pl-12 pr-5 py-3.5 font-bold text-slate-800 outline-none transition-all shadow-inner" placeholder="••••••••">
                                </div>
                            </div>

                            {{-- Input Konfirmasi Password --}}
                            <div class="group flex flex-col gap-1.5">
                                <label class="text-[10px] font-black uppercase text-slate-400 ml-3 group-focus-within:text-rose-600 transition-colors">Konfirmasi Password</label>
                                <div class="relative">
                                    <i class="fas fa-shield-alt absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-rose-500 transition-colors text-base"></i>
                                    <input type="password" name="password_confirmation" 
                                           class="w-full bg-slate-50 border-2 border-slate-50 focus:border-rose-600 focus:bg-white focus:shadow-[0_0_15px_rgba(244,63,94,0.1)] rounded-xl pl-12 pr-5 py-3.5 font-bold text-slate-800 outline-none transition-all shadow-inner" placeholder="••••••••">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Hidden Role input --}}
                    <input type="hidden" name="role" value="{{ $user->role }}">

                    {{-- Tombol Submit Taktis --}}
                    <div class="pt-6">
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-slate-900 to-slate-950 hover:from-indigo-700 hover:to-indigo-800 text-white py-5 rounded-xl font-black uppercase tracking-[0.25em] shadow-xl transition-all duration-300 hover:scale-[1.01] active:scale-95 flex items-center justify-center gap-3 border-b-4 border-slate-950 hover:border-indigo-900">
                            <div class="bg-white/10 w-7 h-7 rounded-lg flex items-center justify-center border border-white/20">
                                <i class="fas fa-sync-alt animate-spin-slow text-xs"></i>
                            </div>
                            Update Database Personel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes spin-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    .animate-spin-slow { animation: spin-slow 10s linear infinite; }
    
    input::placeholder { font-size: 11px; letter-spacing: 3px; color: #cbd5e1; }
    .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
</style>
@endsection