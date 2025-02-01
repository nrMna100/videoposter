@if(Storage::disk('public')->exists("/post/{$post->id}/render.png"))
    <fieldset class="mb-3">
        <div class="bg-white rounded shadow-sm p-4">
            @php($host = app()->env === 'local' ? 'http://localhost:8000' : 'https://videoposter.dk.agency')
            <a href="{{$host}}/storage/post/{{$post->id}}/render.png" data-fancybox>
                <img src="{{$host}}/storage/post/{{$post->id}}/render.png" style="max-height: 600px" class="img-fluid" alt="{{$post->name}}">
            </a>
        </div>
    </fieldset>
@endif
@if(Storage::disk('public')->exists("/post/{$post->id}/render.mp4"))
    <fieldset class="mb-3">
        <div class="bg-white rounded shadow-sm p-4">
            @php($host = app()->env === 'local' ? 'http://localhost:8000' : 'https://videoposter.dk.agency')
            <a href="{{$host}}/storage/post/{{$post->id}}/render.mp4" data-fancybox>
                <video src="{{$host}}/storage/post/{{$post->id}}/render.mp4" style="max-height: 600px" class='img-fluid'></video>
            </a>
        </div>
    </fieldset>
@endif
