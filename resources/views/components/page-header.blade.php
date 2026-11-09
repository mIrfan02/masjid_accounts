<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        @if(isset($breadcrumbs))
            <nav aria-label="breadcrumb" class="mb-1">
                <ol class="breadcrumb">
                    @foreach($breadcrumbs as $crumb)
                        @if($loop->last)
                            <li class="breadcrumb-item active">{{ $crumb['title'] }}</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}" class="text-decoration-none">{{ $crumb['title'] }}</a></li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
        <h4 class="fw-bold mb-0">{{ $title }}</h4>
        @if(isset($subtitle))<p class="text-muted small mb-0">{{ $subtitle }}</p>@endif
    </div>
    @if(isset($actions))
        <div class="d-flex gap-2">{{ $actions }}</div>
    @endif
</div>
