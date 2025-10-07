
                    <div class="bottom-featured">
                        <div class="bottom-featured-post-img position-relative">
                        <a href="{{route('front.posts.show', $post->slug)}}"><img src="{{asset('storage'.$post->banner_img)}}" class="img-fluid" alt="featured-image">
                        <div class="featured-img-type position-absolute">
                            <span>New Arrival</span>
                        </div>
                        </a>
                        </div>
                        <div class="bottom-featured-post-info">
                        <div class="row">
                            <div class="col-4 country">
                            <p>{{$post->category->name}}</p>
                            </div>
                            <div class="col-8 publish-time text-end">
                            <p><i class="fa-regular fa-clock"></i> {{$post->time_ago}}</p>
                            </div>
                        </div>
                        </div>
                        <h4><a href="{{route('front.posts.show', $post->slug)}}">{{$post->subtitle ?? $post->title}}</a></h4>
                    </div>