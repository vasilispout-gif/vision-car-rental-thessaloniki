@extends('admin.layout')
@section('title', 'Κατηγορίες')
@section('content')
<div class="top"><div><a class="crumb" href="{{ route('admin.fleet.index') }}">← Στόλος &amp; τιμές</a><h1>Κατηγορίες</h1></div></div>
<div class="card">
  <div class="card-head"><h2>Σελίδες κατηγοριών στο site</h2>
    <span class="hint">Οι διευθύνσεις αλλάζουν από τα <a href="{{ route('admin.urls.index') }}">Links σελίδων</a>. Τα οχήματα μπαίνουν σε κατηγορίες από την καρτέλα κάθε οχήματος.</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Κατηγορία</th><th>Διεύθυνση</th><th>Τίτλος στο Google</th><th class="r">Οχήματα</th><th></th></tr></thead>
    <tbody>
    @foreach($categories as $c)
      <tr class="link" onclick="location.href='{{ route('admin.categories.edit', $c) }}'">
        <td>@if($c->parent_id)<span class="muted">↳ </span>@endif<a class="code" href="{{ route('admin.categories.edit', $c) }}">{{ $c->name_el }}</a>@if($c->isHidden()) <span class="muted">(κρυφή στο site· οδηγεί στα αυτοκίνητα)</span>@endif</td>
        <td class="num"><a href="{{ $c->url() }}" target="_blank" rel="noopener" onclick="event.stopPropagation()">{{ parse_url($c->url(), PHP_URL_PATH) }} ↗</a></td>
        <td class="muted">{{ \Illuminate\Support\Str::limit($c->meta_title_el, 60) }}</td>
        <td class="r num">{{ $c->vehicles_count }}</td>
        <td class="r"><span class="btn-link">Επεξεργασία</span></td>
      </tr>
    @endforeach
    </tbody></table></div>
</div>
@endsection
