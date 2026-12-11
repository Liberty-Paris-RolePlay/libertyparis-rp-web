@extends('layouts.app')


@section('title', 'Memberlist')


@section('content')

<h1>{{ trans('memberlist::messages.title') }}</h1>



<div class="row">
    <div class="col-lg-6">
        <div class="card">

            <div class="card-body" style="text-align:center;">
                <h3 class="card-title">{{ trans('memberlist::messages.membercountall') }}</h3>
                <p class="card-text"><span class='badge bg-dark'>{{ $membercountall }}</span></p>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">

            <div class="card-body" style="text-align:center;">
                <h3 class="card-title">{{ trans('memberlist::messages.membercountbanned') }}</h3>
                <p class="card-text"><span class='badge bg-dark'>{{ $membercountbanned }}</span></p>
            </div>
        </div>
    </div>
</div>

<br>

<div class="row">
    <div class="card">
        <div class="table-responsive">
            <table style="width: 100%;" class="memberlist table table-hover">
                <thead>
                    <tr style="">
                        <th></th>
                        <th>{{ trans('memberlist::messages.username') }}</th>
                        @if($game == "gmod" OR 
                            $game == "ark" OR 
                            $game == "rust" OR 
                            $game == "fivem" OR 
                            $game == "csgo" OR 
                            $game == "tf2")
                            <th>{{ trans('memberlist::messages.steamid') }}</th>
                        @endif
                        <th>{{ trans('memberlist::messages.register') }}</th>
                        <th>{{ trans('memberlist::messages.role') }}</th>
                        <th>{{ trans('memberlist::messages.status') }}</th>
                    </tr>
                </thead>

                @foreach($memberlist as $member)
                    <tr>
                        <td>
                            <span class='badge bg-default'>

                            @if($game == "gmod" OR 
                                $game == "ark" OR 
                                $game == "rust" OR 
                                $game == "fivem" OR 
                                $game == "csgo" OR 
                                $game == "tf2")
                                
                                @if(empty($member->avatar))
                                    <img src="{{ plugin_asset('memberlist', 'img/avatar.png') }}" class="rounded-circle" alt="Avatar" width="45">
                                @else
                                    <img src="{{ $member->avatar }}" class="rounded-circle" alt="Avatar" width="45">
                                @endif

                            @elseif($game == "none")
                            <img src="{{ plugin_asset('memberlist', 'img/avatar.png') }}" class="rounded-circle" alt="Avatar" width="45">
                            @else
                                <img src="https://mc-heads.net/avatar/{{ $member->name }}/" class="rounded-circle" alt="Avatar" width="45">
                            @endif

                            </span>
                        </td>
                        <td><span class='badge bg-default'><a href="" class='btn btn-gradient btn-hover-icon btn-sm mt-2 mb-2'  style="min-width:130px;">{{ $member->name }}</a></span></td>
                        @if($game == "gmod" OR 
                            $game == "ark" OR 
                            $game == "rust" OR 
                            $game == "fivem" OR 
                            $game == "csgo" OR 
                            $game == "tf2")
                        <td><span class='badge bg-default'><a href="https://steamcommunity.com/profiles/{{ $member->game_id }}" class='btn btn-gradient  btn-sm ' target="_blank"><img src="{{ plugin_asset('memberlist', 'img/steam.png') }}" alt="Steam" width="35"></a></span></td>
                        @endif
                        <td style="padding-top: 17px;"><span class='badge bg-primary'>{{ format_date_compact($member->created_at) }}</span></td>
                        <td style="padding-top: 17px;"><span class='badge ' style="background-color: #{{ $member->roles->color }}; color:#ffffff;">{{ $member->roles->name }}</span></td>
                        @if(empty($member->bans->reason))         
                            <td style="padding-top: 17px;"><span class='badge bg-success'>{{ trans('memberlist::messages.activ') }}</span></td>         
                        @else
                            <td style="padding-top: 17px;"><span class='badge bg-danger'>{{ trans('memberlist::messages.banned') }}</span></td>        
                        @endif
                    </tr>
                    @endforeach
            </table>
        </div>
    </div>
    <p>&nbsp;</p>
    <div class="pagination-outer">
        <div class="col-lg-12">
            {{ $memberlist->links() }}
        </div>
    </div>
    <p>&nbsp;</p>
    {{-- Das Copyright darf nicht entfernt werden --}}
    <div style="text-align:center;"><a href="https://riekmedia.dev/" class="btn btn-gradient btn-hover-icon btn-sm mt-2 mb-2" target="_blank">{{ $copy }}</a></div>
    {{-- Das Copyright darf nicht entfernt werden --}}
</div>



@endsection
