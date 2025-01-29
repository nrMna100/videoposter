<div class="d-flex flex-column grid d-md-grid form-group {{ $align }}"
    @style([
        '--bs-columns: '.count($group),
        'grid-template-columns: '. $widthColumns => $widthColumns !== null,
    ])>
    @foreach($group as $field)
        <div class="{{ $class }}
                    {{ $loop->first && $itemToEnd ? 'ms-auto': '' }}
            ">
            <span class="form-label">{{ $name }}</span>
            {!! $field !!}
        </div>
    @endforeach
</div>
