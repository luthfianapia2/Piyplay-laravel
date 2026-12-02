<a href="{{ route('game.show', $game) }}" class="kartu angkat group relative flex flex-col !p-3">
    <span class="label absolute left-5 top-5 z-10 shadow {{ $game->status === 'rilis' ? 'bg-sage text-white' : 'bg-white' }}">
        {{ $game->status === 'rilis' ? '● SIAP MAIN' : '◷ SEGERA' }}
    </span>
    <div class="overflow-hidden rounded-lg [&_img]:transition [&_img]:duration-500 group-hover:[&_img]:scale-110">
        @include('partials.cover', ['ratio' => 'aspect-[4/3]'])
    </div>
    <h3 class="mt-3 font-judul text-xl font-bold">{{ $game->title }}</h3>
    <p class="mb-3 text-sm opacity-70">{{ $game->category->name }}</p>
    <span class="btn mt-auto !rounded-full !py-1.5 group-hover:bg-tua">Lihat detail →</span>
</a>