@extends('site.master')
@section('title', 'App | ' . config('app.name'))
@section('content')

    <div class="page-wrapper">
        <div class="cart shopping">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2">
                        <div class="block">
                            <div class="alert alert-danger">
                                <h3>Payment proccess Failed</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
