@extends('layouts.app')
@section('title', 'Konfirmasi Aksi | STIKSAFE-67')

@section('content')
<div class="confirm-wrap">
    <section class="panel confirm-card">
        <span class="eyebrow confirm-eyebrow">KONFIRMASI AKSI</span>
        <h1 style="margin:6px 0 8px">{{ $action === 'delete-scan' ? 'Hapus riwayat scan?' : 'Batalkan scan?' }}</h1>
        <p class="muted" style="margin:0 0 18px">{{ $action === 'delete-scan' ? 'Riwayat akan dihapus dari akun Anda dan file asli segera dibersihkan. Tindakan ini tidak dapat dibatalkan.' : 'Pemindaian berikut akan dihentikan dan tidak dapat dilanjutkan.' }}</p>

        <dl class="confirm-box">
            <dt>ID SCAN</dt>
            <dd class="confirm-id">{{ $scan->id }}</dd>
            <dt>NAMA FILE</dt>
            <dd class="confirm-file">{{ $scan->original_filename }}</dd>
        </dl>

        <form method="post" action="{{ $action === 'delete-scan' ? route('history.destroy', $scan->id) : route('scans.cancel.confirm', $scan->id) }}">
            @csrf
            @if ($action === 'delete-scan')
                @method('DELETE')
            @endif
            <div class="actions">
                <button class="btn danger" type="submit">{{ $action === 'delete-scan' ? 'Ya, hapus riwayat' : 'Ya, batalkan scan' }}</button>
                <a class="btn" href="{{ $action === 'delete-scan' ? route('history') : route('scans.show', $scan->id) }}">Kembali</a>
            </div>
        </form>
    </section>
</div>

<style>
.confirm-wrap { max-width: 560px; margin: 32px auto; }
.confirm-card { padding: 28px; }
.confirm-eyebrow { color: #ba1a1a !important; }
.confirm-box {
    padding: 14px 16px;
    border: 1px solid #fecaca;
    background: #fef2f2;
    border-radius: 8px;
    margin: 0 0 18px;
}
.confirm-box dt {
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    font-weight: 600;
    color: #93000a;
}
.confirm-id {
    margin: 4px 0 12px;
    overflow-wrap: anywhere;
    color: #191c1e;
    font-family: 'JetBrains Mono', monospace;
    font-size: 13px;
}
.confirm-file {
    margin: 4px 0 0;
    color: #191c1e;
    font-weight: 600;
    overflow-wrap: anywhere;
}

body.dark-mode .confirm-eyebrow { color: #f87171 !important; }
body.dark-mode .confirm-box {
    background: #2d1215;
    border-color: #5c2229;
}
body.dark-mode .confirm-box dt { color: #fca5a5; }
body.dark-mode .confirm-id,
body.dark-mode .confirm-file { color: #f8fafc; }
</style>
@endsection
