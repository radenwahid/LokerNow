{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="min-h-screen px-6 py-12 bg-gradient-to-b from-gray-900 to-gray-800">
    <div class="mx-auto max-w-7xl">
        <!-- Welcome Section -->
        <div class="flex flex-col items-start justify-between gap-4 mb-8 md:flex-row md:items-center">
            <div>
                <h1 class="text-3xl font-bold text-white">Welcome, {{ Auth::user()->name }}</h1>
                <p class="mt-1 text-gray-400">{{ now()->format('l, F j, Y') }}</p>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 gap-6 mb-10 md:grid-cols-3">
            <div class="p-6 bg-gray-800 border border-gray-700 shadow-sm rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Saved Jobs</p>
                        <h3 class="mt-1 text-3xl font-bold text-white">{{ \App\Models\SavedJob::where('user_id', Auth::id())->count() }}</h3>
                    </div>
                    <div class="p-3 bg-gray-700 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#B9FF66]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('saved-jobs.index') }}" class="text-[#B9FF66] text-sm font-medium flex items-center">
                        View all
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>




        </div>

        <!-- Job Recommendations -->
        <h2 class="mb-6 text-xl font-bold text-white">Recommended Jobs</h2>
        <div class="grid grid-cols-1 gap-6 mb-10 md:grid-cols-2 xl:grid-cols-3">
            @php
                // Get recommended jobs - newest jobs first
                $recommendedJobs = \App\Models\Job::where('status', 'active')
                    ->latest('posting_date')
                    ->take(6)
                    ->get();
                
                // Get user's saved jobs for comparison
                $savedJobIds = [];
                if (Auth::check()) {
                    $savedJobIds = \App\Models\SavedJob::where('user_id', Auth::id())
                        ->pluck('job_id')
                        ->toArray();
                }
            @endphp
            
            @forelse($recommendedJobs as $job)
                <div class="overflow-hidden transition-all duration-300 bg-gray-800 border border-gray-700 shadow-sm hover:bg-gray-700 rounded-xl hover:shadow-md hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="mb-1 text-lg font-semibold text-white">{{ $job->title }}</h3>
                                <p class="text-sm text-gray-400">{{ $job->company }}</p>
                            </div>
                            <div>
                                @if(in_array($job->id_job, $savedJobIds))
                                    <button 
                                        onclick="unsaveJob({{ $job->id_job }})" 
                                        class="text-[#B9FF66] hover:text-[#a8e65c] p-1.5 rounded-full focus:outline-none"
                                        id="save-btn-{{ $job->id_job }}"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                @else
                                    <button 
                                        onclick="saveJob({{ $job->id_job }})" 
                                        class="text-gray-400 hover:text-[#B9FF66] p-1.5 rounded-full focus:outline-none"
                                        id="save-btn-{{ $job->id_job }}"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gray-700 text-gray-300 text-xs font-medium px-2.5 py-1 rounded">
                                {{ $job->job_type }}
                            </span>
                            <span class="bg-gray-700 text-gray-300 text-xs font-medium px-2.5 py-1 rounded">
                                {{ $job->location }}
                            </span>
                            @if($job->salary)
                                <span class="bg-gray-700 text-gray-300 text-xs font-medium px-2.5 py-1 rounded">
                                    {{ $job->salary }}
                                </span>
                            @endif
                        </div>
                        
                        <p class="mb-4 text-sm text-gray-400 line-clamp-2">{{ Str::limit($job->description, 120) }}</p>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                @if($job->posting_date)
                                    Posted {{ \Carbon\Carbon::parse($job->posting_date)->diffForHumans() }}
                                @else
                                    Recently posted
                                @endif
                            </span>
                            <a href="{{ route('jobs.show', ['job_id' => $job->id_job]) }}" class="text-[#B9FF66] text-sm font-medium hover:underline">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center bg-gray-800 border border-gray-700 col-span-full rounded-xl">
                    <p class="mb-4 text-gray-400">No job recommendations available at this time.</p>
                    <a href="{{ route('search.jobs') }}" class="inline-block px-5 py-3 bg-[#B9FF66] text-black rounded-lg font-medium hover:bg-[#a8e65c] transition-colors">
                        Search for Jobs
                    </a>
                </div>
            @endforelse
        </div>
        
        <div class="flex justify-center mb-10">
            <a href="{{ route('search.jobs') }}" class="inline-flex items-center px-6 py-3 bg-[#B9FF66] text-black rounded-lg font-medium hover:bg-[#a8e65c] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                View All Jobs
            </a>
        </div>
        
        <script>
            function saveJob(jobId) {
                fetch(`/jobs/${jobId}/save`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.saved) {
                        const saveBtn = document.getElementById(`save-btn-${jobId}`);
                        saveBtn.classList.remove('text-gray-400');
                        saveBtn.classList.add('text-[#B9FF66]');
                        saveBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" /></svg>`;
                        saveBtn.setAttribute('onclick', `unsaveJob(${jobId})`);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
            
            function unsaveJob(jobId) {
                fetch(`/jobs/${jobId}/unsave`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.saved) {
                        const saveBtn = document.getElementById(`save-btn-${jobId}`);
                        saveBtn.classList.remove('text-[#B9FF66]');
                        saveBtn.classList.add('text-gray-400');
                        saveBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>`;
                        saveBtn.setAttribute('onclick', `saveJob(${jobId})`);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        </script>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 gap-8">

        </div>
    </div>
</div>
@endsection
