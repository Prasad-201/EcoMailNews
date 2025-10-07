@extends('front.layouts.master')

@section('content')
    <!-- content section start here -->
    <div class="container-fluid">
        <section id="content-section">

            <div class="top-content">
            <div class="row">

                <!-- first column start -->
                <div class="col-md-2 content-col1">

                    @foreach ($posts['photolessPosts'] as $photolessPost)
                    <!-- blog start -->
                    <div class="blog">
                        <div class="title">

                        <h4><a href="{{route('front.posts.show', $photolessPost->slug)}}">{{$photolessPost->subtitle ?? $photolessPost->title}}</a></h4>
                        </div>
                        <div class="title-info">
                        <div class="row">
                            <div class="col-md-4 country">
                                <a href="{{route('front.posts.categories.show', $photolessPost->category->slug)}}">
                                    {{$photolessPost->category->name}}
                                </a>
                            </div>
                            <div class="col-md-8 publish-time text-end">
                            <p><i class="fa-regular fa-clock"></i> {{ $photolessPost->time_ago }}
                            
                            </p>
                            </div>
                        </div>
                        </div>
                    </div>
                    @endforeach
                    <!-- blog end -->

                </div>
                <!-- first column end -->

                <!-- second column start -->
                <div class="col-md-6 content-col2">
                <div class="featured-post single-post">
                    <div class="single-post-breadcrumb">
                        @foreach (explode(',', $post->meta_keywords) as $meta_keyword)
                        <span>{{$meta_keyword}}</span>
                        @endforeach
                    </div>
                    <div class="featured-post-title">
                    <h2>{{$post->title}}</h2>
                    </div>
                    <div class="featured-post-img position-relative">
                        <img src="{{ asset('storage' . $post->banner_img) }}" class="img-fluid" alt="featured-image">
                    <p class="image-citation">{{ $post->citation }}</p>

                        @if($post->owner)
                        <div class="featured-img-type img-credit position-absolute">
                            <span>Image Credit: <a href="{{route('front.posts.images.credit', $post->slug)}}">{{$post->owner}}</a></span>
                        </div>
                        @endif
                    </div>
                    <div class="featured-post-info">
                    <div class="row">
                        <div class="col-3 country">
                            <a href="{{route('front.posts.categories.show', $post->category->slug)}}">
                                {{$post->category->name}}
                            </a>
                        </div>
                        <div class="col-9 publish-time text-end">
                        <p><i class="fa-regular fa-clock"></i> <b>{{$post->time_ago}}</b> at {{$post->created_at}} @if($post->author) by <span class="author-name"><a href="{{route('front.authors.show', $post->author->slug)}}">{{$post->author->name}}</a></span>@endif</p>
                        </div>
                    </div>
                    </div>
                  <!--   /*    
                    <div class="featured-pfeature">
                    <div class="bookmarkicon text-start">
                        <i class="fa-regular fa-bookmark"></i>
                    </div>

                    @if($post->summary)
                    <div class="psummery">
                        <p><i class="fa-solid fa-file-lines"></i> Summery</p>
                        <div class="Summerytext">
                        <ul>
                            @foreach (explode(',', $post->summary) as $summary)
                                <li>{{$summary}}</li>
                            @endforeach
                        </ul>
                        </div>
                    </div>
                    @endif

                    <div id="pshare" class="pshare">
                        <p><i class="fa-solid fa-share-nodes"></i> Share</p>
                        <ul class="shareicons">
                        <li><a href="#" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>
                        <li><a href="#" target="_blank"><i class="fa-regular fa-copy"></i></a></li>
                        </ul>
                    </div>

                    <div class="ptext">
                        <p><img src="{{asset('images/texticon.PNG')}}" alt=""> Text Size</p>
                        <div class="textdata">
                        <ul>
                            <li><a href="#">Small</a></li>
                            <li><a href="#">Medium</a></li>
                            <li><a href="#">Large</a></li>
                        </ul>
                        </div>
                    </div>
                    */ 
                    </div>-->

                    <div class="single-post-desc">
                        @if($post->content_type == 'editorjs')
                            <div id="post_body"></div>
                        @else
                            <p>{!! $post->body !!}</p>
                        @endif
                    </div>
                </div>
                <div class="post-prev-next">
                    <div class="row">
                    <div class="col">
                        @if($post->previous)
                        <div class="prev text-start">
                        <p><i class="fa-solid fa-angles-left"></i> Previous Article</p>
                        <div class="prev-post">
                            <h4><a href="{{route('front.posts.show', $post->previous->id)}}">{{$post->previous->title}}</a></h4>
                        </div>
                        </div>
                        @endif
                    </div>
                    <div class="col">
                        @if($post->next)
                        <div class="next text-end">
                        <p>Next Article <i class="fa-solid fa-angles-right"></i></p>
                        <div class="next-post">
                            <h4><a href="{{route('front.posts.show', $post->next->id)}}">{{$post->next->title}}</a></h4>
                        </div>
                        </div>
                        @endif
                    </div>
                    </div>
                </div>
                </div>
                <!-- second column end -->

                <!-- third column start -->
                <div class="col-md-2 content-col3">

                    @foreach ($posts['thirdPosts'] as $thirdPost)
                    <!--- new post---->
                    <div class="row">
                        <div class="col">
                        <div class="new-post single-fpost">
                            <div class="new-post-img position-relative">
                            <a href="{{route('front.posts.show', $thirdPost->slug)}}"><img src="{{asset('storage'.$thirdPost->banner_img)}}" class="img-fluid" alt="featured-image"></a>
                            </div>
                            <div class="new-post-info">
                            <div class="row">
                                <div class="col-4 country">
                                    <a href="{{route('front.posts.categories.show', $thirdPost->category->slug)}}">
                                        {{$thirdPost->category->name}}
                                    </a>
                                </div>
                                <div class="col-8 publish-time text-end">
                                <p><i class="fa-regular fa-clock"></i> {{$thirdPost->time_ago}}</p>
                                </div>
                            </div>
                            <h4><a href="{{route('front.posts.show', $thirdPost->slug)}}">{{$thirdPost->subtitle ?? $thirdPost->title}}</a></h4>
                            </div>
                        </div>
                        </div>
                    </div>
                    <!--- // new post---->
                    @endforeach
                
                </div>
                <!-- third column end -->

                <!-- fourth column start -->
                <div class="col-md-2 content-col4">
                <h4 class="text-center">AD</h4>
                </div>
                <!-- fourth column end -->
            </div>    
            </div>

            <div class="more-news">
            <h2 class="morenews">More in the News</h2>
            <div class="morenews-carousel">
                <div class="owl-carousel owl-theme owl-loaded">
                <div class="owl-stage-outer">
                    <div class="owl-stage">
                        @foreach ($posts['bottomPosts'] as $bottomPost)
                        <div class="owl-item">
                            <div class="bottom-featured-post-img position-relative">
                            <a href="{{route('front.posts.show', $bottomPost->slug)}}"><img src="{{asset('storage'.$bottomPost->banner_img)}}" class="img-fluid" alt="featured-image">
                            <div class="featured-img-type position-absolute">
                                <span>{{$bottomPost->sticker}}</span>
                            </div>
                            </a>
                            </div>
                            <div class="bottom-featured-post-info">
                            <div class="row">
                                <div class="col-4 country">
                                    <a href="{{route('front.posts.categories.show', $bottomPost->category->slug)}}">
                                        {{$bottomPost->category->name}}
                                    </a>
                                </div>
                                <div class="col-8 publish-time text-end">
                                <p><i class="fa-regular fa-clock"></i> {{$bottomPost->time_ago}}</p>
                                </div>
                            </div>
                            </div>
                            <h4><a href="{{route('front.posts.show', $bottomPost->slug)}}">{{$bottomPost->subtitle ?? $bottomPost->title}}</a></h4>
                        </div>
                        @endforeach
                    </div>
                </div>
                </div>
            </div>

            </div>

            <div class="mob-randompost">

                <div class="randompost">
                    @foreach ($posts['bottomPosts'] as $bottomPost)
                    <!-- blog start -->
                    <div class="blog">
                        <div class="title">
                        <h4><a href="{{route('front.posts.show', $bottomPost->slug)}}">{{$bottomPost->subtitle ?? $bottomPost->title}}</a></h4>
                        </div>
                        <div class="title-info">
                        <div class="row">
                            <div class="col-4 country">
                                <a href="{{route('front.posts.categories.show', $bottomPost->category->slug)}}">
                                    {{$bottomPost->category->name}}
                                </a>
                            </div>
                            <div class="col-8 publish-time text-end">
                            <p><i class="fa-regular fa-clock"></i> {{$bottomPost->time_ago}}</p>
                            </div>
                        </div>
                        </div>
                    </div>
                    <!-- blog end -->
                    @endforeach

                </div>

                <div class="randompost-ad">
                <p>ADs</p>
                </div>

            </div>
            <p class="ad text-center">AD</p>

        </section>
    </div>
    <!-- content section end here -->
@endsection
@push('styles')
    <style>
        .image-tool__caption { display: none; }
    </style>
@endpush

@push('footer-script')
    <script>
        $(document).ready(function () {
            const postBody = JSON.parse({!! json_encode($post->body) !!});
            const editor = new EditorJS({
                holder: 'post_body',
                @include('sections.editorjs-config')
                readOnly: true,
                data: postBody
            });
        });
    </script>
@endpush