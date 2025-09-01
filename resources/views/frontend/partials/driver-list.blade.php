@if ($drivers->count() === 0)
    <div class="text-primary text-2xl text-center col-span-full">
        No related Drivers Found !!
    </div>
@else
    @forelse ($drivers as $key => $driver)
        <div class="col-span-4">
            <x-cards.driver-card :driver="$driver" />
        </div>
    @empty
        <div class="text-primary text-2xl text-center col-span-full">
            No related Drivers Found !!
        </div>
    @endforelse
@endif