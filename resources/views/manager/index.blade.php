@extends('layouts.master')
@section('content')
@php
    $dashboardRoleLabel = 'MANAGER';
    $dashboardSubtitle = 'Pantau performa bisnis, pemanfaatan aset, dan prioritas operasional.';
    $dashboardMetricPrimary = (int) ($rental ?? 0);
    $dashboardMetricPrimaryLabel = 'Rental aktif';
    $dashboardActiveCount = (int) ($rental ?? 0);
    $dashboardIssueCount = (int) ($problem ?? 0);
    $dashboardMaintenanceCount = (int) ($maintenance ?? 0);
    $dashboardCustomerCount = (int) ($customer ?? 0);
    $dashboardHistoryCount = (int) ($history ?? 0);
    $dashboardTotalItems = (int) (($itemsByCategory ?? collect())->sum('total'));
    $dashboardAvailableItems = (int) (($itemsByCategory ?? collect())->sum('available'));
    $dashboardUtilization = $dashboardTotalItems > 0 ? (int) round((($dashboardTotalItems - $dashboardAvailableItems) / $dashboardTotalItems) * 100) : 0;
    $dashboardMiniStats = [
        ['label'=>'Rental aktif','value'=>number_format($dashboardActiveCount,0,',','.')],
        ['label'=>'Rental selesai','value'=>number_format($dashboardHistoryCount,0,',','.')],
        ['label'=>'Pelanggan','value'=>number_format($dashboardCustomerCount,0,',','.')],
        ['label'=>'Utilisasi aset','value'=>$dashboardUtilization.'%'],
    ];
    $dashboardHeroLabel = 'ADHIJASA / MANAGER';
    $dashboardDueTitle = 'Pengembalian terdekat';
    $dashboardCreateRoute = 'manager.rental.create';
    $dashboardPaymentCount = 0;
    $itemsByCategory = $itemsByCategory ?? collect();
    $rentals = $rentals ?? collect();
@endphp
@include('dashboard.adhijasa-overview')
@endsection
