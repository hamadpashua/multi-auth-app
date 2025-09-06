@extends('layouts.app')

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Welcome to Multi-Auth Application</div>

                <div class="card-body">
                    <p>You are logged in as {{ Auth::user()->name }}</p>
                    <p>You are logged in as an admin</p>
                    <p>You can logout here.
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger mb-0">Logout</button>
                    </form>
                    </p>
                </div>
            </div>
        </div>
    </div>

@endsection