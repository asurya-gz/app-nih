@extends('panel.layouts.app')

@section('title', 'Dashboard | FILEA')

@section('content')

<div class="pagetitle">
  <h1>Dashboard</h1>
</div><!-- End Page Title -->

<section class="section dashboard" style="height: auto;">
  <div class="row">

    <!-- Users Card -->
    @if(auth()->user()->id == 1)
    <div class="col-md-4">
      <div class="card info-card" style="background-color: rgb(255, 140, 140)">
        <div class="card-body">
          <h5 class="card-title">Akun</h5>
          <p class="card-text">
            Total Akun: {{ $usersCount }}
          </p>
        </div>
      </div>
    </div>
    @endif


  </div>
</section>

@endsection
