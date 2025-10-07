@if($subcategories)
    <ul style="position: absolute; @if($level>1) left:100% @endif" aria-labelledby="dropdownSubMenu{{$level}}" class="dropdown-menu shadow">

        @foreach($subcategories as $subcategory) 
        <li class="{{ count($subcategory->subcategories) ? 'dropdown-submenu' : ''  }}">

            <a href="{{route('front.posts.categories.show', $subcategory->slug)}}"
            class="nav-link text-dark
                {{ count($subcategory->subcategories) ? 'has-subcategories' : 'no-subcategory' }}
            ">
                {{ $subcategory->name }} <i class="fa fa-caret-down"></i>
            </a>

            @if(count($subcategory->subcategories))
                @include('front.sections.subcategories', ['subcategories' => $subcategory->subcategories, 'level' => $level+1])
            @endif
        </li>
        @endforeach

    </ul>
@endif