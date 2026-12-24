<article class="card project"><figure>{{ photo($project->image, trim($project->tr('title').' '.$project->tr('client'))) }}</figure><div class="project-body"><small>{{ $project->tr('title') }}</small><h3>{{ $project->tr('client') ?: $project->tr('title') }}</h3>
@if ($project->capacity || $project->technology || $project->standard)
<dl class="specs">@foreach ([[t('Công suất'), $project->tr('capacity')], [t('Công nghệ'), $project->tr('technology')], [t('Đầu ra'), $project->tr('standard')]] as [$label, $value])@if ($value)<dt>{{ $label }}</dt><dd>{{ $value }}</dd>@endif @endforeach</dl>
@endif
@if ($project->description)<p class="project-scope">{{ $project->tr('description') }}</p>@endif
</div></article>
