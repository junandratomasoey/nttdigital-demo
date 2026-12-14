@extends('demo.layout')
@section('judul', 'Data Desa')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
@endpush

@section('konten')
@php
    $statistik = $demo->itemsTipe('statistik');
    $kelompok  = $demo->itemsTipe('penduduk')->groupBy(fn ($p) => $p->d('kelompok', 'Lainnya'));
    $jk        = $kelompok->pull('Jenis kelamin', collect());
    $lokasi    = $demo->itemsTipe('lokasi');
    $peta      = $demo->d('peta', []);
    $angka     = fn ($n) => number_format((int) $n, 0, ',', '.');
@endphp

@include('demo.shared.kepala', ['judul' => 'Data Desa', 'sub' => 'Data kependudukan dan peta wilayah ' . $demo->nama . ', terbuka untuk seluruh warga.'])

{{-- RINGKASAN --}}
<section class="border-b border-stone-200 bg-white">
    <dl class="mx-auto grid max-w-6xl grid-cols-2 divide-x divide-stone-200 md:grid-cols-4">
        @foreach($statistik as $s)
        <div class="px-4 py-6 text-center">
            <dt class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ $s->nama }}</dt>
            <dd class="mt-1 font-display text-3xl font-bold text-c">{{ $s->subjudul }}</dd>
        </div>
        @endforeach
    </dl>
</section>

{{-- PETA WILAYAH --}}
@if($peta)
<section>
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-c">Peta wilayah</p>
                <h2 class="mt-1 font-display text-3xl font-bold text-stone-900">Wilayah & fasilitas desa</h2>
                <p class="mt-2 max-w-2xl text-stone-600">Batas {{ count($peta['dusun'] ?? []) }} dusun dan lokasi fasilitas penting. Klik area atau titik di peta untuk melihat keterangan.</p>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <div class="overflow-hidden rounded-2xl border border-stone-200 lg:col-span-2 lg:self-start">
                <div id="peta-desa" class="w-full" style="height: 460px; z-index: 0;" role="region" aria-label="Peta wilayah {{ $demo->nama }}"></div>
            </div>
            <div class="space-y-3">
                <div class="flex flex-wrap gap-2">
                    @foreach($peta['dusun'] ?? [] as $d)
                    <span class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-3 py-1 text-sm text-stone-700">
                        <span class="h-3 w-3 rounded-full" style="background: {{ $d['warna'] }}"></span>{{ $d['nama'] }}
                    </span>
                    @endforeach
                </div>
                <ul class="divide-y divide-stone-100 rounded-2xl border border-stone-200">
                    @foreach($lokasi as $i => $l)
                    <li>
                        <button type="button" class="flex w-full items-start gap-3 px-4 py-3 text-left hover:bg-stone-50" onclick="window.bukaTitik && window.bukaTitik({{ $i }})">
                            <span class="text-xl" aria-hidden="true">{{ $l->ikon }}</span>
                            <span>
                                <span class="block font-semibold text-stone-900">{{ $l->nama }}</span>
                                <span class="block text-xs text-stone-500">{{ $l->subjudul }}</span>
                            </span>
                        </button>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <p class="mt-4 text-xs text-stone-500">Batas wilayah dan titik lokasi pada demo ini fiktif. Pada website asli, titik lokasi diisi operator desa melalui panel admin.</p>
    </div>
</section>
@endif

{{-- DATA PENDUDUK --}}
<section class="bg-c-soft">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
        <p class="text-sm font-semibold uppercase tracking-wider text-c">Kependudukan</p>
        <h2 class="mt-1 font-display text-3xl font-bold text-stone-900">Data penduduk</h2>

        @if($jk->isNotEmpty())
        @php $totalJk = $jk->sum(fn ($p) => (int) $p->subjudul) ?: 1; $l = $jk->first(); $pr = $jk->last(); $pl = round((int) $l->subjudul / $totalJk * 100); @endphp
        <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div><div class="text-sm text-stone-500">{{ $l->nama }}</div><div class="font-display text-3xl font-bold text-c tabular-nums">{{ $angka($l->subjudul) }}</div></div>
                <div class="text-right"><div class="text-sm text-stone-500">{{ $pr->nama }}</div><div class="font-display text-3xl font-bold text-a tabular-nums">{{ $angka($pr->subjudul) }}</div></div>
            </div>
            <div class="mt-4 flex h-3 overflow-hidden rounded-full bg-stone-100">
                <div class="h-full bg-c" style="width: {{ $pl }}%"></div>
                <div class="h-full bg-a" style="width: {{ 100 - $pl }}%"></div>
            </div>
        </div>
        @endif

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            @foreach($kelompok as $judul => $baris)
            @php $maks = $baris->max(fn ($p) => (int) $p->subjudul) ?: 1; @endphp
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <h3 class="font-display text-xl font-bold text-stone-900">{{ $judul }}</h3>
                <ul class="mt-4 space-y-3">
                    @foreach($baris as $p)
                    <li>
                        <div class="flex justify-between gap-3 text-sm"><span class="text-stone-700">{{ $p->nama }}</span><span class="font-semibold tabular-nums text-stone-900">{{ $angka($p->subjudul) }}</span></div>
                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-stone-100"><div class="h-full rounded-full bg-c" style="width: {{ round((int) $p->subjudul / $maks * 100) }}%"></div></div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>
        <p class="mt-6 text-xs text-stone-500">Angka di halaman demo ini fiktif. Pada website asli, data diperbarui operator desa melalui panel admin.</p>
    </div>
</section>
@endsection

@if($demo->d('peta'))
@php
    $titikPeta = $demo->itemsTipe('lokasi')->map(fn ($l) => [
        'nama' => $l->nama, 'ikon' => $l->ikon, 'jenis' => $l->subjudul, 'ket' => $l->deskripsi,
        'lat' => (float) $l->d('lat'), 'lng' => (float) $l->d('lng'),
    ])->values();
@endphp
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.L || !document.getElementById('peta-desa')) return;
    const peta = @json($demo->d('peta'));
    const titik = @json($titikPeta);
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const map = L.map('peta-desa', { scrollWheelZoom: false, zoomSnap: 0.25 }).setView(peta.pusat, peta.zoom || 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; OpenStreetMap' }).addTo(map);

    const batas = [];
    (peta.dusun || []).forEach(d => {
        const poly = L.polygon(d.batas, { color: d.warna, weight: 2, fillOpacity: 0.18 }).addTo(map).bindPopup('<strong>' + esc(d.nama) + '</strong>');
        batas.push(poly);
    });
    if (batas.length) map.fitBounds(L.featureGroup(batas).getBounds(), { padding: [10, 10] });

    const penanda = titik.filter(t => t.lat && t.lng).map(t => L.marker([t.lat, t.lng], {
        icon: L.divIcon({ className: '', html: '<div style="font-size:22px;line-height:1;filter:drop-shadow(0 1px 2px rgba(0,0,0,.35))">' + esc(t.ikon || '📍') + '</div>', iconSize: [24, 24], iconAnchor: [12, 12] })
    }).addTo(map).bindPopup('<strong>' + esc(t.nama) + '</strong><br><small>' + esc(t.jenis) + '</small><br>' + esc(t.ket)));

    window.bukaTitik = i => { const m = penanda[i]; if (m) { map.setView(m.getLatLng(), 15); m.openPopup(); document.getElementById('peta-desa').scrollIntoView({ behavior: 'smooth', block: 'center' }); } };
});
</script>
@endpush
@endif
