@extends('layouts.app')

@section('title', 'Edit Document - Company Portal')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Edit Document</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Update document information</p>
        </div>

        <form method="POST" action="{{ route('documents.update', $document->id ?? 1) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Current File Info -->
            <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-2">Current File</h3>
                <div class="flex items-center">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $document->name ?? 'Sample Document.pdf' }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $document->size ?? '2.4 MB' }} • {{ $document->type ?? 'PDF' }}</p>
                    </div>
                </div>
            </div>

            <!-- New File Upload (Optional) -->
            <div>
                <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Replace File (Optional)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-md hover:border-gray-400 dark:hover:border-gray-500 transition-colors">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600 dark:text-gray-400">
                            <label for="file" class="relative cursor-pointer bg-white dark:bg-gray-700 rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                <span>Upload new file</span>
                                <input id="file" name="file" type="file" class="sr-only" accept=".pdf,.doc,.docx,.txt,.xls,.xlsx,.ppt,.pptx">
                            </label>
                            <p class="pl-1">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Leave empty to keep current file</p>
                    </div>
                </div>
                @error('file')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Document Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Document Name</label>
                <input type="text" name="name" id="name" required 
                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('name') border-red-500 @enderror" 
                       placeholder="Enter document name" value="{{ old('name', $document->name ?? 'Sample Document') }}">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                <textarea name="description" id="description" rows="3" 
                          class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('description') border-red-500 @enderror" 
                          placeholder="Enter document description">{{ old('description', $document->description ?? 'Document description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                <select name="category" id="category" 
                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('category') border-red-500 @enderror">
                    <option value="">Select a category</option>
                    <option value="policies" {{ old('category', $document->category ?? '') == 'policies' ? 'selected' : '' }}>Policies</option>
                    <option value="procedures" {{ old('category', $document->category ?? '') == 'procedures' ? 'selected' : '' }}>Procedures</option>
                    <option value="forms" {{ old('category', $document->category ?? '') == 'forms' ? 'selected' : '' }}>Forms</option>
                    <option value="training" {{ old('category', $document->category ?? '') == 'training' ? 'selected' : '' }}>Training</option>
                    <option value="reports" {{ old('category', $document->category ?? '') == 'reports' ? 'selected' : '' }}>Reports</option>
                    <option value="other" {{ old('category', $document->category ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Access Level -->
            <div>
                <label for="access_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Access Level</label>
                <select name="access_level" id="access_level" 
                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('access_level') border-red-500 @enderror">
                    <option value="public" {{ old('access_level', $document->access_level ?? '') == 'public' ? 'selected' : '' }}>Public - All employees</option>
                    <option value="department" {{ old('access_level', $document->access_level ?? '') == 'department' ? 'selected' : '' }}>Department only</option>
                    <option value="management" {{ old('access_level', $document->access_level ?? '') == 'management' ? 'selected' : '' }}>Management only</option>
                    <option value="confidential" {{ old('access_level', $document->access_level ?? '') == 'confidential' ? 'selected' : '' }}>Confidential</option>
                </select>
                @error('access_level')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tags -->
            <div>
                <label for="tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tags (comma separated)</label>
                <input type="text" name="tags" id="tags" 
                       class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm @error('tags') border-red-500 @enderror" 
                       placeholder="e.g., policy, hr, training" value="{{ old('tags', $document->tags ?? '') }}">
                @error('tags')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('documents.index') }}" 
                   class="bg-white dark:bg-gray-700 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Update Document
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
