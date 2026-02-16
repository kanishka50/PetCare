@extends('layouts.customer')

@section('title', 'Track Order ' . $order->order_number)

@section('content')
<div class="bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Link -->
        <a href="{{ route('customer.orders.show', $order) }}" class="inline-flex items-center text-gray-600 hover:text-emerald-600 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Order Details
        </a>

        <!-- Order Header -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Track Your Order</h1>
                    <p class="text-gray-500 mt-1">{{ $order->order_number }}</p>
                </div>
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
                    @switch($order->status)
                        @case('pending')
                            bg-yellow-100 text-yellow-800
                            @break
                        @case('confirmed')
                            bg-blue-100 text-blue-800
                            @break
                        @case('processing')
                            bg-indigo-100 text-indigo-800
                            @break
                        @case('shipped')
                            bg-purple-100 text-purple-800
                            @break
                        @case('delivered')
                            bg-green-100 text-green-800
                            @break
                        @default
                            bg-gray-100 text-gray-800
                    @endswitch
                ">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <!-- Tracking Timeline -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-6">Order Status</h2>

            <div class="relative">
                @php
                    $statusOrder = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                    $currentIndex = array_search($order->status, $statusOrder);
                    if ($currentIndex === false) $currentIndex = -1;
                @endphp

                @foreach($statuses as $key => $status)
                    @php
                        $statusIndex = array_search($key, $statusOrder);
                        $isCompleted = $statusIndex < $currentIndex;
                        $isCurrent = $statusIndex === $currentIndex;
                        $isPending = $statusIndex > $currentIndex;
                    @endphp
                    <div class="flex gap-4 {{ !$loop->last ? 'pb-8' : '' }}">
                        <!-- Timeline Icon -->
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center
                                @if($isCompleted) bg-green-600 text-white
                                @elseif($isCurrent) bg-emerald-600 text-white ring-4 ring-emerald-100
                                @else bg-gray-200 text-gray-400
                                @endif">
                                @if($isCompleted)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    @switch($status['icon'])
                                        @case('clipboard-document-list')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                            </svg>
                                            @break
                                        @case('check-circle')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            @break
                                        @case('cog')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            @break
                                        @case('truck')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                            </svg>
                                            @break
                                        @case('home')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                            </svg>
                                            @break
                                    @endswitch
                                @endif
                            </div>
                            @if(!$loop->last)
                                <div class="w-0.5 flex-1 {{ $isCompleted ? 'bg-green-600' : 'bg-gray-200' }}"></div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="flex-1 pb-2">
                            <h3 class="font-semibold {{ $isCurrent ? 'text-emerald-600' : ($isCompleted ? 'text-gray-800' : 'text-gray-400') }}">
                                {{ $status['label'] }}
                            </h3>
                            <p class="text-sm {{ $isPending ? 'text-gray-400' : 'text-gray-600' }}">
                                {{ $status['description'] }}
                            </p>
                            @if($isCurrent && $order->updated_at)
                                <p class="text-xs text-gray-500 mt-1">
                                    Updated: {{ $order->updated_at->format('M d, Y h:i A') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Tracking Info -->
        @if($order->tracking_info)
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Tracking Information</h2>
                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                        </svg>
                        <div>
                            <p class="text-sm text-purple-700">Tracking Number</p>
                            <p class="font-mono font-semibold text-purple-800">{{ $order->tracking_info }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Delivery Address -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Delivery Address</h2>
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <div>
                    <p class="text-gray-800">{{ $order->delivery_address }}</p>
                    <p class="text-gray-600 text-sm mt-1">Phone: {{ $order->delivery_phone }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
