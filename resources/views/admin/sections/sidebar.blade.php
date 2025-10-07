  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="dropdown">
   	<a href="./" class="brand-link text-center">
       <large><b>PMN Journalist Bay</b></large>
    </a>
      
    </div>
    <div class="sidebar">
      <nav class="mt-2">
      <a href="{{route('admin.posts.create')}}" class="nav-link nav-new_content tree-item">
                  <i class="nav-icon fas fa-edit"></i>
                  <p>Add New</p>
                </a>
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
         <li class="nav-item dropdown">
            <a href="{{route('admin.index')}}" class="nav-link nav-home">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li> 
          <li class="nav-item dropdown">
            <a href="{{route('admin.categories.index')}}" class="nav-link nav-categories">
              <i class="nav-icon fas fa-th-list"></i>
              <p>
                Categories
              </p>
            </a>
          </li> 
          <li class="nav-item dropdown">
            <a href="{{route('admin.pages.index')}}" class="nav-link nav-pages">
              <i class="nav-icon fas fa-columns"></i>
              <p>
               Pages
              </p>
            </a>
          </li> 
          <li class="nav-item dropdown">
            <a href="{{route('admin.pages.manage.home.index')}}" class="nav-link nav-manage_home">
              <i class="nav-icon fas fa-home"></i>
              <p>
               Manage Home Page
              </p>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a href="{{route('admin.pages.manage.about.index')}}" class="nav-link nav-manage_about">
              <i class="nav-icon fas fa-list"></i>
              <p>
               Manage About Page
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link nav-edit_content">
              <i class="nav-icon fas fa-file-contract"></i>
              <p>
                Contents
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.posts.create')}}" class="nav-link nav-new_content tree-item">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Add New</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.posts.index')}}" class="nav-link nav-user_list tree-item">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>List</p>
                </a>
              </li>
            </ul>
          </li> 
          <li class="nav-item">
            <a href="#" class="nav-link nav-edit_user">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Users
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('admin.users.create')}}" class="nav-link nav-new_user tree-item">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Add New</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('admin.users.index')}}" class="nav-link nav-user_list tree-item">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>List</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </aside>
@push('footer-script')
  <script>
  	$(document).ready(function(){
      var page = '{{$page ?? "home"}}';
  		var s = '<?php echo isset($_GET['s']) ? $_GET['s'] : '' ?>';
      if(s!='')
        page = page+'_'+s;
  		if($('.nav-link.nav-'+page).length > 0){
             $('.nav-link.nav-'+page).addClass('active')
  			if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
            $('.nav-link.nav-'+page).closest('.nav-treeview').siblings('a').addClass('active')
  				$('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open')
  			}
        if($('.nav-link.nav-'+page).hasClass('nav-is-tree') == true){
          $('.nav-link.nav-'+page).parent().addClass('menu-open')
        }

  		}
     
  	})
  </script>
@endpush