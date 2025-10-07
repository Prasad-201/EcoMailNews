
                        <div class="row">
                            <div class="col">
                                <div class="featured-post22">
                                    <h4><a href="{{route('front.posts.show', $post->slug)}}">{{$post->subtitle ?? $post->title}}</a></h4>
                                    <div class="row">
                                        <div class="col">
                                        <div class="featured-post-img position-relative">
                                            <a href="{{route('front.posts.show', $post->slug)}}"><img src="{{'storage'.$post->banner_img}}" class="img-fluid" alt="featured-image">
                                            <div class="featured-img-type position-absolute">
                                            <span>{{$post->featuredType->name}}</span>
                                            </div>
                                            </a>
                                        </div>
                                        </div>
                                        <div class="col">
                                        <div class="featured-post-desc">
                                            <a href="{{route('front.posts.show', $post->slug)}}">
                                                <div class="post_body_shorter">{!! $post->bodyShorter !!}</div>
                                            </a>
                                        </div>
                                        <div class="title-info">
                                            <div class="row">
                                            <div class="col-4 country">
                                                <a href="{{route('front.posts.categories.show', $post->category->slug)}}">
                                                    {{$post->category->name}}
                                                </a>
                                            </div>
                                            <div class="col-8 publish-time text-end">
                                                <p><i class="fa-regular fa-clock"></i>{{$post->time_ago}}</p>
                                            </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>