@extends('layouts.app')
@section('title','Kartu Alumni Digital')
@section('content')
<section class="panel page-panel card-page">
 <div class="panel-head no-print">
  <div>
   <h1>Kartu Alumni Digital</h1>
   <p class="card-sub">Data kartu diambil otomatis dari profil alumni Anda.</p>
  </div>
  <div class="actions">
   <a class="btn outline small" href="{{ route('profile.edit') }}">Edit Profil</a>
   <button type="button" class="btn cyan small" onclick="window.print()">Cetak Kartu</button>
  </div>
 </div>

 <div class="member-card" style="background-image:url('{{ asset('images/card-template.jpg') }}')">
  @if($profile?->photo)
   <img class="member-card-photo" src="{{ asset('storage/'.$profile->photo) }}" alt="{{ $user->name }}">
  @endif
  <div class="member-card-name">{{ $user->name }}</div>
  <div class="member-card-role">{{ $profile?->program_studi ?: 'Program Studi belum diisi' }}</div>
  <div class="member-card-number">Nomor Anggota : {{ $profile?->nim ?: '-' }}</div>
  <div class="member-card-address">Domisili : {{ $profile?->domisili ?: '-' }}</div>
 </div>

 <div class="card-meta no-print">
  <div class="list-item"><small>Nama</small><b>{{ $user->name }}</b></div>
  <div class="list-item"><small>Nomor Anggota (NIM)</small><b>{{ $profile?->nim ?: '-' }}</b></div>
  <div class="list-item"><small>Program Studi</small><b>{{ $profile?->program_studi ?: '-' }}</b></div>
  <div class="list-item"><small>Alamat Domisili</small><b>{{ $profile?->domisili ?: '-' }}</b></div>
 </div>
</section>
@endsection
