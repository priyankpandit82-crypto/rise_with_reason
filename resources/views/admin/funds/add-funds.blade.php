@extends('admin.layouts.main')
@section('title', 'Add Funds')
@section('content')
    @include('admin.funds.partials.master-p2p-fund-form', [
        'pageTitle' => 'Add Funds',
        'subTitle' => 'All Add Funds',
        'routeName' => 'addMemFunds',
        'amountPlaceholder' => 'Enter $ amount to add',
    ])
@endsection
