@if ($members->isNotEmpty())
<x-section id="team" title="The people you will work with" intro="You talk directly to the team that plans, builds and supports your project." soft :more="['Meet the team' => route('team')]">
    <ul class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($members as $member)
            <li><x-card.member :$member brief heading="h3" /></li>
        @endforeach
    </ul>
</x-section>
@endif
