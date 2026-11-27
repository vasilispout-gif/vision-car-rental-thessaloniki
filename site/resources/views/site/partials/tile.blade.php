{{-- One vehicle card. On the home page the script replaces it with the interactive card; elsewhere "Κράτηση" opens the vehicle on the home page. --}}
@php($book = $book ?? false)
<article class="tile" data-qv="{{ $v['id'] }}">
  <div class="ph"><span class="tag-cat">{{ $v['catName'] }}</span>@if(count($v['th']))<img src="{{ $v['th'][0] }}" alt="{{ $v['name'] }} για ενοικίαση στη Μύκονο" loading="lazy" width="560" height="373" style="object-position:{{ $v['pos'] }}">@endif</div>
  <div class="tile-body"><h3 class="tile-name">{{ $v['name'] }}</h3>
    <div class="specs">@if($v['type'] === 'car')<span>{{ $v['seats'] }} θέσεις</span>@if($v['doors'])<span>{{ $v['doors'] }} πόρτες</span>@endif @if($v['bags'])<span>{{ $v['bags'] }} {{ $v['bags'] == 1 ? 'βαλίτσα' : 'βαλίτσες' }}</span>@endif<span>{{ $v['trans'] === 'A' ? 'Αυτόματο' : 'Χειροκίνητο' }}</span>@else<span>έως {{ $v['seats'] }} άτομα</span><span>Κράνη μαζί</span>@endif</div>
    @if($book && $v['desc'])<p class="tile-desc">{{ $v['desc'] }}</p>@endif
    <div class="tile-foot">@if($v['from'] !== null)<div class="from">από<b class="num">{{ number_format($v['from'], 0, ',', '.') }} €</b>την ημέρα</div>@else<div class="from">Τιμή<b class="req">κατόπιν αιτήματος</b></div>@endif
      @if($book)<a class="btn btn-light btn-sm" href="{{ route('home') }}/?v={{ $v['id'] }}">Κράτηση</a>@endif</div></div>
</article>
