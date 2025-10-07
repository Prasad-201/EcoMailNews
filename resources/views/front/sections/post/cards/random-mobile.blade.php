
                                <div class="blog">
                                    <div class="title">
                                        <h4><a href="{{route('front.posts.show', $post->slug)}}">{{$post->subtitle ?? $post->title}}</a></h4>
                                    </div>
                                    <div class="title-info">
                                        <div class="row">
                                        <div class="col-4 country">
                                            <a href="{{route('front.posts.categories.show', $post->category->slug)}}">
                                                {{$post->category->name}}
                                            </a>
                                        </div>
                                        <div class="col-8 publish-time text-end">
                                            <p><i class="fa-regular fa-clock"></i> {{$post->time_ago}}</p>
                                        </div>
                                        </div>
                                    </div>
                                    </div>