    <!--menu section start here -->
    <section id="menu-section">
        <div class="main-menu container">
          <nav class="navbar navbar-expand-lg">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
              <ul class="navbar-nav">
                <li class="nav-item position-relative">
                  <a class="nav-link" href="{{route('front.index')}}">Home</a>
                </li>
                @if($categories)
                    @foreach($categories as $category)

                        <li class="nav-item position-relative {{ count($category->subcategories) ? 'dropdown-hover' : ''  }}">

                            <a href="{{route('front.posts.categories.show', $category->slug)}}"
                                {!! count($category->subcategories) ? 'data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle "' : ' class="nav-link"' !!}>
                                {{ $category->name }}
                            </a>

                            @if(count($category->subcategories))
                                @include('front.sections.subcategories', ['subcategories' => $category->subcategories, 'level' => 1])
                            @endif

                        </li>

                    @endforeach
                @endif
          
              </ul>
            </div>
          </nav>
        </div>
      </section>
      <!--menu section end here -->



    <!--- mobile menu start here ----->
    <section id="mobile-menu-top">
        <header class="header">
          <div class="logo">
            <a href="{{route('front.index')}}"><img src="{{ asset('images/logo.jpg') }}" alt=""></a>
          </div>
          
          <!-- Elements for mobile screen navigation -->
          <a href="#menu" class="mobile-menu__opener" id="mobile-menu__opener" role="button" tabindex="0"><span>Menu</span></a>
          <div class="mobile-menu__screen"></div>
          
          <!-- Main menu -->
          <nav id="menu" class="menu">
          <div class="mob-extrabtn">
                <a href="#"><button type="button" class="btn btn-secondary top-ctr-btn1" data-toggle="modal" data-target="#lightbox">Year Recap 2022</button></a>
                <a href="#"><button type="button" class="btn btn-secondary top-ctr-btn2" data-toggle="modal" data-target="#SigninModal">Sign In</button></a>
                <a href="#"><button type="button" class="btn btn-secondary top-ctr-btn3" data-toggle="modal" data-target="#SignupModal">Sign Up</button></a>
            </div>
      
             
            <div class="input-group rounded">
                <input type="search" class="form-control rounded" placeholder="Search whole website" aria-label="Search" aria-describedby="search-addon">
                <span class="input-group-text border-0" id="search-addon">
                    <i class="fas fa-search"></i>
                </span>
            </div>
            
            @include('front.sections.stock-prices')

            <div class="mob-extrainfo">
                <div class="mob-time-temp">
                <div class="mob-time">
                    <!-- <p>Current Date and Time is <span id='date-time'></span>.</p> -->
                    <p class="displayDateTime"></p>
                </div>
        
                </div>
            </div>
            <div class="mob-temp">
                <p>Temp <span>30<sup>0</sup>C</span></p>
                <div class="city-name text-start">
                  <select name="city" id="city">
                    <option selected>Delhi</option>
                    <option value="1">Chennai</option>
                    <option value="2">Kolkata</option>
                    <option value="3">Bangalore</option>
                  </select>
                </div>
            </div>

            <a href="{{route('front.index')}}" class="menu__item">
                Home
            </a>
            @if(count($categories) > 0 )
                @foreach($categories as $category)
                    <a href="{{route('front.posts.categories.show', $category->name)}}" class="menu__item {{ count($category->subcategories) ? 'dropdown-hover' : ''  }}">
                        {{$category->name}}
                    </a>
                        @if(count($category->subcategories))
                                @if(count($category->subcategories))
                                    @include('front.sections.subcategories-mobile', ['subcategories' => $category->subcategories, 'level' => 1])
                                @endif
                                
                        @endif
                    </li>
                @endforeach
            @endif
        </nav>

        
      </header>



            
      </section>
      <!--- mobile menu end here ----->

@push('footer-script')
    <script>
        $(document).ready(function(){
            $('.has-subcategories').on("mouseover", function(e){
                e.preventDefault();
                $(this).next('ul').toggle();
                e.stopPropagation();
            });
        });
    </script>
@endpush