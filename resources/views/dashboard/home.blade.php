@extends('layouts.dashboard.app')

@section('dashboard.title', '')

@section('dashboard.content')

    <main>
        <div class="bg-gray-50 min-h-screen p-4">
            <!-- Banner -->
            <div class="relative w-full h-90 rounded-xl overflow-hidden mb-6">
                <div class="absolute inset-0 bg-gray-200 flex items-center justify-center text-xl font-bold text-gray-500">
                    <img src="{{ asset('images/company-banner-image.jpg') }}" alt=""
                        class="w-full h-full object-fit-md-cover">
                </div>
                <div class="absolute bottom-3 left-4">
                    <h1 class="text-lg font-semibold text-white drop-shadow-md">
                        @php
                            $hour = \Carbon\Carbon::now()->format('H');

                            if ($hour < 12) {
                                echo 'Good Morning!';
                            } elseif ($hour < 18) {
                                echo 'Good Afternoon!';
                            } else {
                                echo 'Good Evening!';
                            }
                        @endphp

                    </h1>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="flex flex-wrap items-center justify-between mb-6 gap-3">
                <div class="flex flex-wrap gap-3">
                    <button class="px-4 py-2 text-sm font-medium bg-gray-100 rounded-lg hover:bg-gray-200">Request time
                        off</button>
                    <button class="px-4 py-2 text-sm font-medium bg-gray-100 rounded-lg hover:bg-gray-200">Clock in</button>
                    <button class="px-4 py-2 text-sm font-medium bg-gray-100 rounded-lg hover:bg-gray-200">Create
                        1:1</button>
                    <button class="px-4 py-2 text-sm font-medium bg-gray-100 rounded-lg hover:bg-gray-200">Create a
                        poll</button>
                </div>
                <button command="show-modal" commandfor="dialog"
                    class="rounded-md bg-gray-950/5 px-2.5 py-1.5 text-sm font-semibold text-gray-900 hover:bg-gray-950/10">Open
                    dialog</button>

                <x-models.destroy :title="'My Model'" :description="'This is a description.'" />

            </div>

            <!-- Grid content -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- To-do's -->
                <div class="bg-white rounded-xl shadow p-5">
                    <h2 class="text-lg font-semibold mb-4">To-do's</h2>
                    <div class="flex flex-col items-center justify-center text-center py-10">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 mb-3">
                            📋
                        </div>
                        <p class="text-gray-500">You are up to date with everything.</p>
                    </div>
                </div>

                <!-- Urlop (holidays) -->
                <div class="bg-white rounded-xl shadow p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold flex items-center gap-2">🏖️ Urlop (holidays)</h2>
                        <div class="flex gap-2">
                            <button class="px-2 py-1 bg-gray-100 rounded hover:bg-gray-200">&lt;</button>
                            <button class="px-2 py-1 bg-gray-100 rounded hover:bg-gray-200">&gt;</button>
                        </div>
                    </div>
                    <p class="text-red-500 font-bold text-2xl">0</p>
                    <p class="text-gray-500 text-sm mb-4">balance in days</p>
                    <button class="px-4 py-2 text-sm font-medium bg-gray-100 rounded-lg hover:bg-gray-200">
                        Request time off
                    </button>
                </div>

                <!-- Agenda -->
                <div class="bg-white rounded-xl shadow p-5 md:col-span-2">
                    <h2 class="text-lg font-semibold flex items-center gap-2 mb-4">🗓️ Agenda</h2>
                    <p class="text-gray-500">No agenda items yet.</p>
                </div>
            </div>
        </div>

    </main>

@endsection
