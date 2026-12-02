<div class="my-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach ($stats as $label => $value)
        <div class="flex items-center justify-between rounded-xl p-5 text-white {{ ['bg-karamel', 'bg-tua', 'bg-sage', 'bg-karamel'][$loop->index] }}">
            <div>
                <p class="text-sm font-bold">{{ $label }}</p>
                <p class="font-judul text-4xl font-bold">{{ $value }}</p>
            </div>
            <span class="hidden h-14 w-14 items-center justify-center rounded-full bg-white text-xl text-tua sm:flex">{{ ['▶', '#', '☺', '↗'][$loop->index] }}</span>
        </div>
    @endforeach
</div>