
@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>

        <div class="card">
            <div class="card-header">
                My Profile
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control"
                        value="{{ Auth::user()->name }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control"
                        value="{{ Auth::user()->email }}" readonly>
                </div>
            </div>
        </div>
    </div>
@endsection
