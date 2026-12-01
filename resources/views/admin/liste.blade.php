@extends('admin.layout')
@section('title', $titre)
@section('content')
<div class="head"><div><h1>{{ $titre }}</h1><p>{{ count($rows) }} enregistrement(s)</p></div></div>
<div class="card">
  <table class="t">
    <thead><tr>@foreach($colonnes as $c)<th>{{ $c }}</th>@endforeach</tr></thead>
    <tbody>@foreach($rows as $row)<tr>@foreach($row as $i => $v)<td class="{{ $i === 0 ? 'strong' : '' }}">{{ $v }}</td>@endforeach</tr>@endforeach</tbody>
  </table>
</div>
@endsection
