{{-- Drawer pratinjau cepat. Membutuhkan state Alpine `d` pada elemen induk. --}}
<div x-cloak x-show="d" class="fixed inset-0 z-[60] bg-deep/50 backdrop-blur-sm" @click="d=null" x-transition.opacity></div>
<aside x-cloak x-show="d" role="dialog" aria-modal="true" aria-label="Pratinjau laporan"
       x-transition:enter="transition duration-500 ease-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
       x-transition:leave="transition duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
       class="fixed bottom-3 right-3 top-3 z-[70] w-[calc(100%-1.5rem)] max-w-md overflow-y-auto rounded-[2rem] bg-cream p-7 text-ink shadow-lift">
  <template x-if="d">
    <div>
      <div class="flex items-start justify-between"><p class="meta" x-text="d.ref"></p><button type="button" class="rounded-full p-1 hover:bg-mist" @click="d=null" aria-label="Tutup"><x-icon name="x" :size="18"/></button></div>
      <h3 class="font-display mt-2 text-4xl text-forest" x-text="d.title"></h3>
      <p class="num mt-3 text-3xl font-semibold text-copper" x-text="d.amount"></p>
      <dl class="mt-5 space-y-2 text-sm">
        <div class="flex justify-between"><dt class="text-muted">Sektor</dt><dd x-text="d.sector"></dd></div>
        <div class="flex justify-between"><dt class="text-muted">Vendor</dt><dd x-text="d.vendor"></dd></div>
        <div class="flex justify-between"><dt class="text-muted">Diverifikasi</dt><dd x-text="d.date"></dd></div>
        <div class="flex justify-between"><dt class="text-muted">Verifikator</dt><dd x-text="d.verifier || '—'"></dd></div>
      </dl>
      <div class="mt-6">
        <template x-if="d.doc && d.image"><img :src="d.doc" alt="Pratinjau dokumen" class="w-full rounded-2xl border border-line" loading="lazy"></template>
        <template x-if="d.doc && !d.image"><iframe :src="d.doc" title="Pratinjau dokumen" class="h-72 w-full rounded-2xl border border-line"></iframe></template>
        <template x-if="!d.doc"><p class="rounded-2xl border border-dashed border-line p-4 text-sm text-muted">Dokumen belum tersedia untuk laporan ini.</p></template>
      </div>
      <a :href="d.url" class="btn btn-primary mt-6 w-full">Buka halaman lengkap <span class="arr">→</span></a>
    </div>
  </template>
</aside>
