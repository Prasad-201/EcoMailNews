@if($featuredPost)
    <div class="featured-post">
        <div class="featured-post-title">
            <h2>
                <a href="{{ route('front.posts.show', $featuredPost->slug) }}">
                    {{ $featuredPost->subtitle ?? $featuredPost->title }}
                </a>
            </h2>
        </div>
        <div class="featured-post-img position-relative">
            <a href="{{ route('front.posts.show', $featuredPost->slug) }}">
                <img src="{{ asset('storage/'.$featuredPost->banner_img) }}" class="img-fluid" alt="featured-image">
                <div class="featured-img-type position-absolute">
                    <span>{{ $featuredPost->featuredType->name }}</span>
                </div>
            </a>
        </div>
        <div class="featured-post-info">
            <div class="row">
                <div class="col-4 country">
                    <a href="{{ route('front.posts.categories.show', $featuredPost->category->slug) }}">
                        {{ $featuredPost->category->name }}
                    </a>
                </div>
                <div class="col-8 publish-time text-end">
                    <p>
                        <i class="fa-regular fa-clock"></i>{{ $featuredPost->time_ago }} 
                        by <span class="author-name">
                            <a href="{{ route('front.authors.show', $featuredPost->author->slug) }}">
                                {{ $featuredPost->author->name }}
                            </a>
                        </span>
                    </p>
                </div>
            </div>
        </div>
        <div class="featured-post-desc">
            <a href="{{ route('front.posts.show', $featuredPost->slug) }}">
                <div class="post_body_shorter">{!! $featuredPost->bodyShorter !!}</div>
            </a>
        </div>
    </div>
@endif
