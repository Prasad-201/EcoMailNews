@extends('front.layouts.master')

@section('content')
    <!-- content section start here -->
    <div class="container-fluid">
      <div class="author-content">
        <div class="row">
          <div class="col-md-5">
            @include('front.categories.sections.info')
          </div>
          <div class="col-md-5">
            <div class="author-feature">
              <h2>Featured Posts by {{$category->name}}</h2>
              <div class="row">
                <div class="col">
                    @foreach ($posts['all'] as $post)
                        @if($loop->iteration%2 == 0)
                            @include('front.categories.sections.bottom')
                        @endif
                    @endforeach
                </div>
                <div class="col">
                    @foreach ($posts['all'] as $post)
                    @if($loop->iteration%2 == 1)
                        @include('front.categories.sections.bottom')
                    @endif
                    @endforeach
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-2 author-ad">
            <h4 class="text-center">AD</h4>
          </div>
        </div>
        <p class="ad text-center">AD</p>
        <div class="author-search">
          <p class="author-searchtitle">Other Posts by {{$category->name}} - <span>{{$posts['bottomFeaturedPosts']->count()}}</span></p>
          <button type="button">Politics</button>
          <button type="button">International Relations</button>
          <button type="button">Crime</button>
          <button type="button">Investigations</button>
        </div>
        <div class="author-searchresult">
          <div class="row">
            @foreach ($posts['bottomFeaturedPosts'] as $post)
            <div class="col-md-2">
                @include('front.categories.sections.bottom')
            </div>
            @endforeach
          </div>
        </div>
        <div class="mob-morenews1">
            <div class="more-news">
              <h2 class="morenews">More in the News</h2>
              <div class="morenews-carousel">
                <div class="owl-carousel owl-theme owl-loaded">
                  <div class="owl-stage-outer">
                    <div class="owl-stage">

                      @foreach ($posts['bottomFeaturedPosts'] as $post)

                        @include('front.categories.sections.more-news-item')
          
                      @endforeach

                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <div class="mob-randompost">

            <div class="randompost">

              <!-- blog start it repeats -->
                @foreach ($posts['blogPosts'] as $post)
                    @include('front.categories.sections.blog-mobile')
                @endforeach
              <!-- blog end -->

            </div>

            <div class="randompost-ad">
              <p>AD3</p>
            </div>

          </div>
      </div>

    </div>
    <!-- content section end here -->
@endsection