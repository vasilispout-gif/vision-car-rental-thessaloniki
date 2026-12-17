{{-- One vehicle card. On the home page the script replaces it with the interactive card; elsewhere "Κράτηση" opens the vehicle on the home page. --}}
@php($book = $book ?? false)
<article class="tile" data-qv="{{ $v['id'] }}">
  <div class="ph"><span class="tag-cat">{{ $v['catName'] }}</span>@if(count($v['th']))<img src="{{ $v['th'][0] }}" alt="{{ __(':name για ενοικίαση στη Θεσσαλονίκη', ['name' => $v['name']]) }}" loading="lazy" width="560" height="373" style="object-position:{{ $v['pos'] }}">@endif</div>
  <div class="tile-body"><h3 class="tile-name">{{ $v['name'] }}</h3>
    <div class="specs">@if($v['type'] === 'car')<span>{{ __(':n θέσεις', ['n' => $v['seats']]) }}</span>@if($v['doors'])<span>{{ __(':n πόρτες', ['n' => $v['doors']]) }}</span>@endif @if($v['bags'])<span>{{ $v['bags'] == 1 ? __('1 βαλίτσα') : __(':n βαλίτσες', ['n' => $v['bags']]) }}</span>@endif<span>{{ $v['trans'] === 'A' ? __('Αυτόματο') : __('Χειροκίνητο') }}</span>@else<span>{{ __('έως :n άτομα', ['n' => $v['seats']]) }}</span>@endif</div>
    @if($book && $v['desc'])<p class="tile-desc">{{ $v['desc'] }}</p>@endif
    <div class="tile-foot">@if($v['from'] !== null)<div class="from">{{ __('από') }}<b class="num">{{ number_format($v['from'], 0, ',', '.') }} €</b>{{ __('την ημέρα') }}@if(($s['prices_plus_vat'] ?? '') === '1') <span class="vat">/ + {{ __('ΦΠΑ') }}</span>@endif</div>@else<div class="from">{{ __('Τιμή') }}<b class="req">{{ __('κατόπιν αιτήματος') }}</b></div>@endif
      @if($book)<a class="btn btn-light btn-sm" href="{{ lroute('home', ['v' => $v['id']]) }}" rel="nofollow">{{ __('Κράτηση') }}</a>@endif</div></div>
</article>
