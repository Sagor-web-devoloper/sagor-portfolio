<section aria-label="Portfolio work filter">
    <label for="wf-search">Search projects</label>
    <input id="wf-search" class="input" type="search" placeholder="Search by name or type..."
        wire:model.live.debounce.300ms="search">

    <nav aria-label="Project categories">
        <button type="button" class="pill" wire:click="$set('category', '')"
            aria-pressed="{{ $category === '' ? 'true' : 'false' }}">All</button>
        @foreach ($categories as $cat)
            <button type="button" class="pill" wire:click="$set('category', @js($cat))"
                aria-pressed="{{ $category === $cat ? 'true' : 'false' }}">{{ $cat }}</button>
        @endforeach
    </nav>

    @if ($projects->isEmpty())
        <p>No projects match your search yet. Try another category.</p>
    @else
        <ul>
            @foreach ($projects as $project)
                <li class="card">
                    <article>
                        @if ($project->image)
                            <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" loading="lazy">
                        @endif
                        <h3><a href="{{ route('project.show', $project->slug) }}">{{ $project->title }}</a></h3>
                        @if ($project->category)<span class="pill">{{ $project->category }}</span>@endif
                        @if ($project->is_concept)<span class="pill">Concept</span>@endif
                        <p>{{ $project->summary }}</p>
                        <a class="btn" href="{{ route('project.show', $project->slug) }}">View case study</a>
                    </article>
                </li>
            @endforeach
        </ul>
    @endif
</section>
