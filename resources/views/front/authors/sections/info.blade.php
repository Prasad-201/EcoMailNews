
            <div class="author-info">
                <img src="{{ $author->avatar ? asset('storage'.$author->avatar) : asset('images/author.png') }}" class="img-fluid img-thumbnail" alt="author image">
                <div class="authortitle">
                  <h3>{{$author->name}}</h3>
                  <a href="#"><button type="button" class="btn btn-secondary">Follow</button></a>
                </div>
                <p class="author-title">{{$author->title}}</p>
                @if ($author->writes_on)
                    <p class="author-writes-on">Writes on:&nbsp;{{$author->writes_on}}</p>
                @endif
                <p class="author-desc">{{$author->description}}</p>
                <div class="author-social">
                  <ul>
                    @if ($author->facebook)
                    <li><a data-url="{{$author->facebook}}" class="social-media-link"><i class="fa-brands fa-facebook-f"></i></a></li>
                    @endif
                    @if ($author->twitter)
                        <li><a data-url="{{$author->twitter}}" class="social-media-link"><i class="fa-brands fa-twitter"></i></a></li>
                    @endif
                    @if ($author->instagram)
                        <li><a data-url="{{$author->instagram}}" class="social-media-link"><i class="fa-brands fa-instagram"></i></a></li>
                    @endif
                    @if ($author->linkedin)
                        <li><a data-url="{{$author->linkedin}}" class="social-media-link"><i class="fa-brands fa-linkedin-in"></i></a></li>
                    @endif
                  </ul>
                </div>
              </div>