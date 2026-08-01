@extends('site.master')
@section('title', 'App | ' . config('app.name'))
@section('content')

    <div class="page-wrapper">
        <div class="cart shopping">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2">
                        <div class="block">
                            <div class="product-list">
                               <div class="list-group">
                                @foreach($user->notifications as $item)
                                <a href="{{route('rn',$item->id)}}" class="list-group-item {{$item->read_at?'active':''}} ">
                                     {{$item->data['msg']}}   ----
                                      {{$item->created_at->diffForHumans()}}  
                                </a>
                            @endforeach                                
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
