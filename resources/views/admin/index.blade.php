@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
<header class="flex items-center justify-between mb-12">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white tracking-tight transition-colors">Overview</h1>
        <p class="text-gray-400 dark:text-slate-400 font-medium mt-1 transition-colors">Check out your latest metrics and performance.</p>
    </div>
</header>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] shadow-sm border border-gray-50 dark:border-slate-700 flex flex-col gap-4 group hover:shadow-xl transition-all duration-500">
        <div class="h-12 w-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center transition-transform group-hover:rotate-6">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
        <div>
            <h3 class="text-sm font-bold text-gray-400 dark:text-slate-400 uppercase tracking-widest leading-none mb-2">Total Sales</h3>
            <p class="text-3xl font-black text-gray-900 dark:text-white transition-colors">{{ $stats['total_sales'] }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] shadow-sm border border-gray-50 dark:border-slate-700 flex flex-col gap-4 group hover:shadow-xl transition-all duration-500">
        <div class="h-12 w-12 bg-orange-50 dark:bg-[#E67E22]/10 text-[#E67E22] rounded-2xl flex items-center justify-center transition-transform group-hover:rotate-6">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
        </div>
        <div>
            <h3 class="text-sm font-bold text-gray-400 dark:text-slate-400 uppercase tracking-widest leading-none mb-2">Total Books</h3>
            <p class="text-3xl font-black text-gray-900 dark:text-white transition-colors">{{ $stats['total_users'] * 45 }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] shadow-sm border border-gray-50 dark:border-slate-700 flex flex-col gap-4 group hover:shadow-xl transition-all duration-500">
        <div class="h-12 w-12 bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-2xl flex items-center justify-center transition-transform group-hover:rotate-6">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
        </div>
        <div>
            <h3 class="text-sm font-bold text-gray-400 dark:text-slate-400 uppercase tracking-widest leading-none mb-2">Total Customers</h3>
            <p class="text-3xl font-black text-gray-900 dark:text-white transition-colors">{{ $stats['total_users'] }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] shadow-sm border border-gray-50 dark:border-slate-700 flex flex-col gap-4 group hover:shadow-xl transition-all duration-500"">
        <div class="h-12 w-12 bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-2xl flex items-center justify-center transition-transform group-hover:rotate-6">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
        </div>
        <div>
            <h3 class="text-sm font-bold text-gray-400 dark:text-slate-400 uppercase tracking-widest leading-none mb-2">New Messages</h3>
            <p class="text-3xl font-black text-gray-900 dark:text-white transition-colors">{{ $stats['new_messages'] }}</p>
        </div>
    </div>
</div>

<!-- Recent Activity Placeholder -->
<div class="bg-white dark:bg-slate-800 rounded-[3rem] p-10 border border-gray-50 dark:border-slate-700 shadow-sm transition-colors">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8 tracking-tight transition-colors">Recent Sales</h2>
    <div class="space-y-6">
        @for($i = 0; $i < 5; $i++)
        <div class="flex items-center justify-between p-6 rounded-3xl bg-gray-50 dark:bg-slate-700/50 hover:bg-white dark:hover:bg-slate-700 border border-transparent hover:border-gray-100 dark:hover:border-slate-600 hover:shadow-lg transition-all group">
            <div class="flex items-center gap-5">
                <div class="h-14 w-14 bg-white dark:bg-slate-800 rounded-2xl flex items-center justify-center text-gray-400 dark:text-slate-400 shadow-sm transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900 dark:text-white transition-colors">The Modern Art of Storytelling</p>
                    <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-widest mt-1 transition-colors">2 mins ago • Emma Watson</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-black text-gray-900 dark:text-white transition-colors">$45.00</p>
                <span class="inline-block px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full text-[10px] font-black uppercase tracking-widest mt-2 transition-colors">Completed</span>
            </div>
        </div>
        @endfor
    </div>
</div>
@endsection