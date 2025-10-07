
    <!--top section start here -->
    <div class="container">
        <section id="menu-top-section">
          <div class="row menu-top-content">
            <div class="col col-md-auto">
              <div class="top-left">
                <div class="logo text-center">
                  <a href="{{route('front.index')}}"><img src="{{ asset('images/logo.jpg') }}" alt="Logo"></a>
                </div>
              </div>
            </div>
            <div class="col col-lg-7">
              <div class="top-center">
                <div class="row row-cols-2">
                  <div class="col">
                  <button type="button" class="btn btn-secondary top-ctr-btn1" data-toggle="modal" data-target="#lightbox">Year Recap 2022</button>
                </div>
                  @if (auth()->user())
                  <div class="col text-end">
                    <a href="{{route('front.dashboard')}}" type="button" class="btn btn-secondary top-ctr-btn2">Dashboard</a>
                    <button type="button" class="btn btn-secondary top-ctr-btn3" id="logout-button">Logout</button>
                  </div>
                  @else
                  <div class="col text-end">
                  <button type="button" class="btn btn-secondary top-ctr-btn2" data-toggle="modal" data-target="#SigninModal">Sign In</button>
                  <button type="button" class="btn btn-secondary top-ctr-btn3" data-toggle="modal" data-target="#SignupModal">Sign Up</button>
                  </div>
                  @endif
                  <div class="col-12">
                    @include('front.sections.stock-prices')
                  </div>
                </div>
              </div>
            </div>
            <div class="col col-lg-3">
              <div class="top-right">
                <div class="date-time text-center">
                  <p class="displayDateTime1"></p>
                  
                
                  </div>                
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
      <!--top section end here -->

@push('footer-script')
<script>
    $(document).ready(function(){
        $('#logout-button').click(function(e){
            e.preventDefault()
            $.ajax({
                url:'{{ route("logout") }}',
                method:'POST',
                data:{_token: '{{csrf_token()}}'},
                error:err=>{
                    $('#logout-button').prepend('<div class="alert alert-danger">Something went wrong</div>')
                },
                success:function(resp){
                    location.href ='{{ route("front.index") }}';
                }
            })
        })
    })
</script>
@endpush