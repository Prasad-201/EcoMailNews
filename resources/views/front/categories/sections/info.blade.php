
            <div class="author-info">
                <img src="{{ $category->avatar ? asset('storage'.$category->avatar) : asset('images/no-image.jpg') }}" class="img-fluid img-thumbnail" alt="category image">
                <div class="authortitle">
                  <h3>{{$category->name}}</h3>
                  {{-- <a href="#"><button type="button" class="btn btn-secondary">Follow</button></a> --}}
                </div>
                <p class="author-title">{{$category->short_description}}</p>
                <p class="author-desc">{{$category->description}}</p>
                {{-- <div class="author-social">
                  <ul>
                    <li><a href="{{$category->facebook}}"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="{{$category->twitter}}"><i class="fa-brands fa-twitter"></i></a></li>
                    <li><a href="{{$category->instagram}}"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="{{$category->linkedin}}"><i class="fa-brands fa-linkedin-in"></i></a></li>
                  </ul>
                </div> --}}
              </div>