@if ($game->cover_image)
    <img src="{{ asset('storage/'.$game->cover_image) }}" alt="Cover {{ $game->title }}" class="{{ $ratio ?? 'aspect-video' }} w-full rounded-lg object-cover">
@else
    <div class="{{ $ratio ?? 'aspect-video' }} flex w-full items-center justify-center rounded-lg bg-garis text-xs text-tua/60">Belum ada cover</div>
@endif