@if ($cars->count() === 0)
    <div class="text-primary text-2xl text-center col-span-full">
        No related cars found!
    </div>
@else
    @forelse ($cars as $key => $driver)
        <div class="col-span-4">
            <x-cards.car-card :vehicle="$driver" />
        </div>
    @empty
        <div class="text-primary text-2xl text-center col-span-full">
            No related cars found!
        </div>
    @endforelse
@endif