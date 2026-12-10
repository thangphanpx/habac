<article class="card project"><figure>{{ photo($project->image, trim($project->title.' '.$project->client)) }}</figure><div class="project-body"><small>{{ $project->title }}</small><h3>{{ $project->client ?: $project->title }}</h3>
@if ($project->capacity || $project->technology || $project->standard)
<dl class="specs">@foreach (['Công suất' => $project->capacity, 'Công nghệ' => $project->technology, 'Đầu ra' => $project->standard] as $label => $value)@if ($value)<dt>{{ $label }}</dt><dd>{{ $value }}</dd>@endif @endforeach</dl>
@endif
@if ($project->description)<p class="project-scope">{{ $project->description }}</p>@endif
</div></article>
