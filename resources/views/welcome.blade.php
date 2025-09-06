@extends('layouts.app')

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Welcome to Multi-Auth Application</div>

                <div class="card-body">
                    <p>You are logged in as a guest!</p>
                    <p>Please login here to access more features. <a href="{{ route('login') }}" class="btn btn-sm btn-secondary mb-0">login</a> </p>
                </div>
            </div>
        </div>

    </div>
@endsection