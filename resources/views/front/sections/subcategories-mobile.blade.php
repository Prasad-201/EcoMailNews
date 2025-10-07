@if($subcategories)

        @foreach($subcategories as $subcategory) 
            <a href="{{route('front.posts.categories.show', $subcategory->slug)}}"
            class="menu__itemdropdown-hover
                {{ count($subcategory->subcategories) ? 'has-subcategories' : 'no-subcategory' }}
            ">
                {{ $subcategory->name }} <i class="fa fa-caret-down"></i>
            </a>

            @if(count($subcategory->subcategories))
                @include('front.sections.subcategories-mobile', ['subcategories' => $subcategory->subcategories, 'level' => $level+1])
            @endif
            
        @endforeach
@endif
