<!-- resources/views/layouts/app-with-sidebar.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Left Sidebar Navigation -->
        <div class="col-md-2 bg-light sidebar py-3">
            <div class="d-flex flex-column">
                <a href="{{ route('dashboard') }}" class="btn btn-primary mb-2">Halaman Utama</a>
                <a href="{{ route('cuti.create') }}" class="btn btn-purple mb-2">Pengajuan Cuti</a>
                <a href="{{ route('cuti.sisa') }}" class="btn btn-purple mb-2">Cek Sisa Cuti</a>
                <a href="{{ route('cuti.status') }}" class="btn btn-purple mb-2">Status Pengajuan Cuti</a>
                <a href="{{ route('profile') }}" class="btn btn-purple mb-2">Profile Saya</a>
                <a href="{{ route('logout') }}" class="btn btn-purple mb-2" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Keluar
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <a href="{{ route('bantuan') }}" class="btn btn-purple mb-2">Bantuan</a>
            </div>
        </div>
        
        <!-- Main Content Area -->
        <div class="col-md-10">
            @yield('main-content')
        </div>
    </div>
</div>
@endsection