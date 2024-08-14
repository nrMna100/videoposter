@if(isset($image_posts))
    <fieldset class="mb-3">
        <div class="bg-white rounded shadow-sm p-4 py-4 d-flex flex-column gap-3">
            <div class="row">
                @foreach($image_posts as $post)
                    @php($post_url_prefix = env('APP_ENV') === 'local' ? 'http://localhost:8000' : 'https://videoposter.dk.agency')
                    <div class="col-xl-2 col-md-4 col-12">
                        <a href="{{$post_url_prefix}}{{$post->url}}" data-fancybox>
                            <img src="{{$post_url_prefix}}{{$post->url}}" class="img-fluid" alt="">
                        </a>
                        <div class="nav command-bar justify-content-center d-flex align-items-center gap-2 flex-wrap-reverse flex-sm-nowrap">
                            <div class="form-group mb-0 mt-2">
                                <button data-controller="button"
                                        data-turbo="true"
                                        class="btn btn-link"
                                        type="submit"
                                        form="post-form"
                                        formaction="/admin/tour/1/edit/sendImagePost?url={{$post_url_prefix}}{{$post->url}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                        <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76z"/>
                                    </svg>
                                    <span>Отправить</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </fieldset>
@endif
