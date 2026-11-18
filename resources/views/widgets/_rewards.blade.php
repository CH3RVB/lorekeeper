<hr class="my-4 w-75" />

<h3>{{ isset($customHeader) ? $customHeader : 'Rewards' }}</h3>

@if (isset($info))
    <div class="alert alert-info">{!! $info !!}</div>
@endif

@php
    if (!isset($rewards)) {
        $rewards = $object->rewards;
    }

@endphp
@if (!count($rewards))
    <p>No rewards.</p>
@else
    <div class="mb-4 logs-table">
        <div class="logs-table-header">
            <div class="row">
                <div class="col-5 col-md-6">
                    <div class="logs-table-cell">Reward</div>
                </div>
                <div class="col-5 col-md-5">
                    <div class="logs-table-cell">Amount</div>
                </div>
            </div>
        </div>
        <div class="logs-table-body">
            @foreach ($rewards as $reward)
                <div class="logs-table-row">
                    <div class="row flex-wrap">
                        <div class="col-5 col-md-6">
                            <div class="logs-table-cell">
                                {!! $reward->rewardable_recipient == 'User' ? '<i class="fas fa-user" data-toggle="tooltip" title="User Reward"></i>' : '<i class="fas fa-paw" data-toggle="tooltip" title="Character Reward"></i>' !!}
                                {!! $reward->reward ? $reward->reward->displayName : $reward->rewardable_type !!}
                            </div>
                        </div>
                        <div class="col-4 col-md-5">
                            <div class="logs-table-cell">{{ $reward->quantity }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@if (isset($showHr) && $showHr)
    <hr class=" w-75" />
@endif
