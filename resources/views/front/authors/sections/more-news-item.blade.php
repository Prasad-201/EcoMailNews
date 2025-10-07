                    <div class="owl-item">
                        <div class="bottom-featured-post-img">
                            <a href="{{route('front.posts.show', $post->slug)}}"><img src="{{asset('storage'.$post->banner_img)}}" class="img-fluid" alt="featured-image"></a>
                        </div>
                        <div class="bottom-featured-post-info">
                            <div class="row">
                                <div class="col-4 country">
                                    <p>{{$post->category->name}}</p>
                                </div>
                                <div class="col-8 publish-time text-end">
                                    <p><i class="fa-regular fa-clock"></i>{{$post->time_ago}}</p>
                                </div>
                            </div>
                        </div>
                        <h4><a href="{{route('front.posts.show', $post->slug)}}">{{$post->subtitle ?? $post->title}}</a></h4>
                    </div>