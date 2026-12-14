<article class="card project"><figure>{{ photo($project->image, trim($project->tr('title').' '.$project->client)) }}</figure><div class="project-body"><small>{{ $project->tr('title') }}</small><h3>{{ $project->client ?: $project->tr('title') }}</h3>
@if ($project->capacity || $project->technology || $project->standard)
<dl class="specs">@foreach (['Công suất' => $project->tr('capacity'), 'Công nghệ' => $project->tr('technology'), 'Đầu ra' => $project->tr('standard')] as $label => $value)@if ($value)<dt>{{ __($label) }}</dt><dd>{{ $value }}</dd>@endif @endforeach</dl>
@endif
@if ($project->description)<p class="project-scope">{{ $project->tr('description') }}</p>@endif
</div></article>
