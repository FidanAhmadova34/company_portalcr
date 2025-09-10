@extends('layouts.app')

@section('title', 'Edit Announcement - Company Portal')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Edit Announcement</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Update announcement information and content</p>
        </div>

        <form method="POST" action="{{ route('announcements.update', $announcement->id ?? 1) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                <input type="text" name="title" id="title" required 
                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('title') border-red-500 @enderror" 
                       placeholder="Enter announcement title" value="{{ old('title', $announcement->title ?? 'Company Policy Update') }}">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Priority -->
            <div>
                <label for="priority" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Priority</label>
                <select name="priority" id="priority" 
                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('priority') border-red-500 @enderror">
                    <option value="low" {{ old('priority', $announcement->priority ?? '') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="normal" {{ old('priority', $announcement->priority ?? '') == 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="medium" {{ old('priority', $announcement->priority ?? '') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority', $announcement->priority ?? '') == 'high' ? 'selected' : '' }}>High</option>
                </select>
                @error('priority')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                <select name="category" id="category" 
                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('category') border-red-500 @enderror">
                    <option value="">Select a category</option>
                    <option value="general" {{ old('category', $announcement->category ?? '') == 'general' ? 'selected' : '' }}>General</option>
                    <option value="policy" {{ old('category', $announcement->category ?? '') == 'policy' ? 'selected' : '' }}>Policy Update</option>
                    <option value="training" {{ old('category', $announcement->category ?? '') == 'training' ? 'selected' : '' }}>Training</option>
                    <option value="event" {{ old('category', $announcement->category ?? '') == 'event' ? 'selected' : '' }}>Event</option>
                    <option value="maintenance" {{ old('category', $announcement->category ?? '') == 'maintenance' ? 'selected' : '' }}>System Maintenance</option>
                    <option value="security" {{ old('category', $announcement->category ?? '') == 'security' ? 'selected' : '' }}>Security</option>
                    <option value="hr" {{ old('category', $announcement->category ?? '') == 'hr' ? 'selected' : '' }}>HR</option>
                    <option value="it" {{ old('category', $announcement->category ?? '') == 'it' ? 'selected' : '' }}>IT</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Content</label>
                <textarea name="content" id="content" rows="10" required 
                          class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('content') border-red-500 @enderror" 
                          placeholder="Write your announcement content here...">{{ old('content', $announcement->content ?? 'This is the announcement content...') }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Target Audience -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Target Audience</label>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <input id="audience_all" name="audience[]" type="checkbox" value="all" 
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:border-gray-600 rounded" 
                               {{ in_array('all', old('audience', $announcement->audience ?? [])) ? 'checked' : '' }}>
                        <label for="audience_all" class="ml-2 block text-sm text-gray-900 dark:text-white">All Employees</label>
                    </div>
                    <div class="flex items-center">
                        <input id="audience_management" name="audience[]" type="checkbox" value="management" 
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:border-gray-600 rounded" 
                               {{ in_array('management', old('audience', $announcement->audience ?? [])) ? 'checked' : '' }}>
                        <label for="audience_management" class="ml-2 block text-sm text-gray-900 dark:text-white">Management Only</label>
                    </div>
                    <div class="flex items-center">
                        <input id="audience_department" name="audience[]" type="checkbox" value="department" 
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:border-gray-600 rounded" 
                               {{ in_array('department', old('audience', $announcement->audience ?? [])) ? 'checked' : '' }}>
                        <label for="audience_department" class="ml-2 block text-sm text-gray-900 dark:text-white">Department Specific</label>
                    </div>
                </div>
                @error('audience')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Publish Settings -->
            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Publish Settings</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Publish Date -->
                    <div>
                        <label for="publish_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Publish Date</label>
                        <input type="datetime-local" name="publish_at" id="publish_at" 
                               class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('publish_at') border-red-500 @enderror" 
                               value="{{ old('publish_at', $announcement->publish_at ? $announcement->publish_at->format('Y-m-d\TH:i') : '') }}">
                        @error('publish_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Expiry Date -->
                    <div>
                        <label for="expires_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Expiry Date (Optional)</label>
                        <input type="datetime-local" name="expires_at" id="expires_at" 
                               class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('expires_at') border-red-500 @enderror" 
                               value="{{ old('expires_at', $announcement->expires_at ? $announcement->expires_at->format('Y-m-d\TH:i') : '') }}">
                        @error('expires_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="mt-6">
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                    <select name="status" id="status" 
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('status') border-red-500 @enderror">
                        <option value="draft" {{ old('status', $announcement->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $announcement->status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('announcements.index') }}" 
                   class="bg-white dark:bg-gray-700 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancel
                </a>
                <button type="submit" name="action" value="draft" 
                        class="bg-gray-600 hover:bg-gray-700 text-white py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    Save as Draft
                </button>
                <button type="submit" name="action" value="publish" 
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Update Announcement
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
