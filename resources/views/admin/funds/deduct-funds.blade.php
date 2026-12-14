@extends('admin.layouts.main')
@section('title', 'Deduct Funds')
@section('content')
    @include('admin.funds.partials.master-p2p-fund-form', [
        'pageTitle' => 'Deduct Funds',
        'subTitle' => 'All Deduct Funds',
        'routeName' => 'deductMemFunds',
        'amountPlaceholder' => 'Enter $ amount to deduct',
    ])
@endsection
