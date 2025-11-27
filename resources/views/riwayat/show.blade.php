{{-- Gunakan view yang sama dengan pengajuan.show --}}
@extends('layouts.app')
@section('content')
    @include('pengajuan.show', ['pengajuan' => $pengajuan])
@endsection