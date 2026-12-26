@if ($projects->isNotEmpty())
<x-section id="work" title="Featured projects" intro="Systems we have built for schools, shops and growing teams." soft :more="['All projects' => route('portfolio')]">
    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($projects as $project)
            <li><x-card.project :$project /></li>
        @endforeach
    </ul>
</x-section>
@endif
