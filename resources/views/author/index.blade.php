@extends('author.layouts.body', ['title' => 'Home'])
@section('content')
    
  <!-- Info boxes -->
  {{-- check if user is admin --}}
  <?php if(auth()): ?>
          <div class="row">
            <div class="col-12 col-sm-6 col-md-4">
              <div class="small-box bg-light shadow-sm border">
                <div class="inner">
                  <h3>{{ $categoriesCount }}</h3>

                  <p>Total Categories</p>
                </div>
                <div class="icon">
                  <i class="fa fa-columns"></i>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
              <div class="small-box bg-light shadow-sm border">
                <div class="inner">
                  <h3>{{ $postsCount }}</h3>

                  <p>Total Posts</p>
                </div>
                <div class="icon">
                  <i class="fa fa-file-contract"></i>
                </div>
              </div>
            </div>
        </div>

  <?php else: ?>
    <div class="col-12">
            <div class="card">
              <div class="card-body">
                Welcome <?php echo $_SESSION['admin_name'] ?>!
              </div>
            </div>
        </div>
            
  <?php endif; ?>


@endsection