

@extends('front.layouts.master')

@section('content')

<!-- content section start here -->
<div class="container">
    <section id="content-section">

        <div class="top-content">

            <div class="row">

                <!-- first column start -->
                <div class="col-md-2 content-col1">

                    @foreach ($posts['blogPosts'] as $post)
                    <!-- blog start -->
                    @include('front.sections.post.cards.blogs')
                    <!-- blog end -->
                    @endforeach

                </div>
                <!-- first column end -->



                <!-- second column start  -->
                <div class="col-md-4 col-lg-4  content-col2">
                    @include('front.sections.post.cards.featured', ['featuredPost' => $posts['featuredPost']])

                    <div class="featured-post2">
                        @foreach ($posts['secondFeaturedPosts'] as $post)
                        @include('front.sections.post.cards.second')
                        @endforeach
                    </div>

                </div>
                <!-- second column end -->

                <!-- mob ad start -->
                <div class="mob-ad">
                    <!--   <p class="text-center">AD</p> -->
                </div>
                <!-- mob ad end -->

                <!-- third column start -->
                 <!-- ____________________________________________________ -->
                
                 <div class="col-md-4 col-lg-6 content-col3">    
                   
                        <div class="morenews-carousel">
                        @foreach ($posts['newPosts'] as $post)
                        @include('front.sections.post.cards.new')
                        @endforeach
                    </div>
                    

                    <div class="featured-post3">
                        @foreach ($posts['thirdFeaturedPosts'] as $post)
                        @include('front.sections.post.cards.third')
                        @endforeach
                    </div>
                </div>
                

                </div>
                <!-- third column end -->

                <!-- fourth column start -->
                <div class="col-md-2 content-col4">

                    <!--   <h4 class="text-center">AD</h4> -->
                </div>
                <!-- fourth column end -->

            </div>

            <div class="mob-morenews1">
                    <div class="more-news">
                        <h2 class="morenews">More in the News</h2>
                        <div class="morenews-carousel">
                            <div class="owl-carousel owl-theme owl-loaded">
                                <div class="owl-stage-outer">
                                    <div class="owl-stage">

                                        @foreach ($posts['bottomFeaturedPosts'] as $post)
                                        @include('front.sections.post.cards.second-more-news')
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
</section> 


                <div class="mob-featurenews">
                    @foreach ($posts['thirdFeaturedPosts'] as $post)
                        @include('front.sections.post.cards.features-mobile')
                    @endforeach
                </div>

               
                <div class="mob-morenews2">
                    <div class="more-news">
                        <h2 class="morenews">More in the News</h2>
                        <div class="morenews-carousel">
                        <div class="owl-carousel owl-theme owl-loaded">
                            <div class="owl-stage-outer">
                            <div class="owl-stage">

                            @foreach ($posts['bottomFeaturedPosts'] as $post)
                                    @include('front.sections.post.cards.second-more-news')
                                @endforeach

                            </div>
                            </div>
                        </div>
                        </div>

                    </div>
                </div>
    
            <div class="more-news">
                <h2 class="morenews">More in the News</h2>
                <div class="morenews-carousel">
                    <div class="owl-carousel owl-theme owl-loaded">
                        <div class="owl-stage-outer">
                            <div class="owl-stage">
                                @foreach ($posts['bottomFeaturedPosts'] as $post)
                                @include('front.sections.post.cards.second-more-news')
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mob-randompost">

                <div class="randompost">
                    @foreach ($posts['blogPosts'] as $post)
                    <!-- blog start -->
                    @include('front.sections.post.cards.random-mobile')
                    <!-- blog end -->
                    @endforeach
                </div>


                <div class="randompost-ad">
                    <p>AD</p>
                </div>

            </div>
            <!-- bottom content section start here -->
             <!-- <div>
            <div class="bottom-content">
                <div class="row col-3">
                    @foreach ($posts['bottomFeaturedPosts'] as $post)
                        @include('front.sections.post.cards.second-more-news')
                    @endforeach
                </div>
            </div>
            </div> -->

            <!-- bottom content section end here -->
            <!-- <div class="load_more  text-center">
                <button id="loadMoreBtn">Load More</button>
            </div> -->
    
</div>
<!-- content section end here -->
@endsection
