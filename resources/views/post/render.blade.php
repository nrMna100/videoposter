<fieldset class="mb-3">
    <div class="bg-white rounded shadow-sm p-4">
        <a href="{{$post->renderUrl()}}" data-fancybox>
            @if($post->render_type === 'image')
                <img src="{{$post->renderUrl()}}" style="max-height: 600px" class="img-fluid" alt="{{$post->name}}">
            @else
                <video src="{{$post->renderUrl()}}" style="max-height: 600px" class='img-fluid'></video>
            @endif
        </a>
    </div>
</fieldset>
