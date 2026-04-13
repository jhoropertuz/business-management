@props(['title'])

<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="mb-4 text-lg font-semibold text-slate-900">{{ $title }}</h2>
    <div class="space-y-3 text-slate-700">{{ $slot }}</div>
</div>
