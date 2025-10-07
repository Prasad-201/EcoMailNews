@if($stock)
    @if($stock->sign == '+')
        <p> {{$name}} 
            <span class="t-d1">
                {{ $name === 'Dollar' ? '₹':''}}{{$stock->current}}
            </span>
            <i class="fa-solid fa-arrow-up"></i> 
            <span class="t-d2">
                {{$stock->sign}}{{$stock->difference}} 
            </span>
        </p>
    @else
        <p> {{$name}} 
            <span class="t-d1">
                {{ $name === 'Dollar' ? '₹':''}}{{$stock->current}}
            </span>
            <i class="fa-solid fa-arrow-down"></i> 
            <span class="t-d3">
                {{$stock->sign}}{{$stock->difference}} 
            </span>
        </p>
    @endif
@endif