@extends('layouts.admin')

@section('title', $project->exists ? 'Edit '.$project->title : 'Add project')

@section('content')
    <x-admin.header :title="$project->exists ? 'Edit '.$project->title : 'Add project'" :back="route('admin.projects.index')" back-label="Back to projects" />

    <x-admin.form :action="$project->exists ? route('admin.projects.update', $project) : route('admin.projects.store')" :method="$project->exists ? 'PUT' : 'POST'" :cancel="route('admin.projects.index')">
        <x-admin.card title="Basics">
            <x-admin.input name="title" label="Title" :value="$project->title" required maxlength="150" />
            <x-admin.input name="slug" label="Page address" :value="$project->slug" maxlength="150" :hint="url('/portfolio').'/… Leave empty to make it from the title. After a change, the old address redirects to the new one.'" />
            <x-admin.textarea name="summary" label="Summary" :value="$project->summary" rows="3" required maxlength="500" />
            <x-admin.input name="industry" label="Industry" :value="$project->industry?->name" list="industry-options" maxlength="60" autocomplete="off" hint="Choose one or type a new one. Visitors can filter projects by it." />
            <datalist id="industry-options">
                @foreach ($industries as $industry)
                    <option value="{{ $industry }}"></option>
                @endforeach
            </datalist>

            <x-admin.field id="technology" label="Technologies" error="technologies" hint="Press Enter or type a comma after each one.">
                <div x-data="tagInput(@js(array_values(old('technologies', $project->technologies->pluck('name')->all()))), 20)">
                    <div class="mb-2 flex flex-wrap gap-2" x-show="tags.length" x-cloak>
                        <template x-for="(tag, index) in tags" x-bind:key="tag">
                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 py-1 pl-3 pr-1 text-sm font-medium text-blue-800">
                                <span x-text="tag"></span>
                                <input type="hidden" name="technologies[]" x-bind:value="tag">
                                <button type="button" class="rounded-full px-1.5 hover:bg-blue-100" x-on:click="tags.splice(index, 1)" x-bind:aria-label="`Remove ${tag}`">&times;</button>
                            </span>
                        </template>
                    </div>
                    <input type="text" id="technology" class="admin-input" list="technology-options" maxlength="50" autocomplete="off" placeholder="For example: Laravel" x-model="text"
                        x-on:keydown.enter.prevent="add()" x-on:input="text.includes(',') && add()" x-on:change="add()">
                </div>
                <datalist id="technology-options">
                    @foreach ($technologies as $technology)
                        <option value="{{ $technology }}"></option>
                    @endforeach
                </datalist>
            </x-admin.field>
        </x-admin.card>

        <x-admin.card title="Case study" text="Empty parts are left out of the page.">
            <x-admin.textarea name="problem" label="The problem" :value="$project->problem" rows="4" maxlength="5000" />
            <x-admin.textarea name="solution" label="What we built" :value="$project->solution" rows="4" maxlength="5000" />
            <x-admin.repeater name="features" label="Features" :rows="$project->features" :fields="['title' => 'Title', 'text' => 'Short description']" :max="20" add="Add feature" />
            <x-admin.repeater name="results" label="Results" :rows="$project->results" :max="10" add="Add result" placeholder="For example: Reports ready in minutes" hint="Only results we can support with facts." />
        </x-admin.card>

        <x-admin.card title="Screenshots">
            @if ($project->images->isNotEmpty())
                <ul class="grid gap-4 sm:grid-cols-2">
                    @foreach ($project->images as $image)
                        <li class="rounded-lg border border-gray-200 p-3">
                            <img src="{{ $image->url }}" alt="{{ $image->alt_text }}" loading="lazy" class="mb-3 aspect-video w-full rounded bg-gray-50 object-cover">
                            <x-admin.input name="images[{{ $image->id }}][alt_text]" label="Description" :value="$image->alt_text" maxlength="200" hint="What the picture shows, for screen readers and Google." />
                            <label class="mt-3 flex items-center gap-2 text-sm text-red-700">
                                <input type="checkbox" name="images[{{ $image->id }}][delete]" value="1" @checked(old("images.{$image->id}.delete")) class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                Delete when saving
                            </label>
                        </li>
                    @endforeach
                </ul>
            @endif
            <x-admin.field id="screenshots" label="Add screenshots" error="screenshots" :hint="'Up to '.\App\Http\Requests\Admin\ProjectRequest::MAX_SCREENSHOTS_PER_SAVE.' at a time. JPG, PNG or WebP, up to 5 MB each.'" x-data="imagePreview">
                <input type="file" id="screenshots" name="screenshots[]" multiple accept="image/jpeg,image/png,image/webp" x-on:change="show($event)" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                <div class="mt-3 flex flex-wrap gap-2" x-show="previews.length" x-cloak>
                    <template x-for="url in previews" x-bind:key="url"><img x-bind:src="url" alt="" class="h-20 w-32 rounded object-cover"></template>
                </div>
                @foreach ($errors->get('screenshots.*') as $messages)
                    <p class="mt-1.5 text-sm text-red-600">{{ $messages[0] }}</p>
                @endforeach
            </x-admin.field>
        </x-admin.card>

        <x-admin.card title="Google listing" text="Optional. The title and summary are used when these are empty.">
            <x-admin.input name="meta_title" label="Search title" :value="$project->meta_title" maxlength="70" />
            <x-admin.textarea name="meta_description" label="Search description" :value="$project->meta_description" rows="2" maxlength="170" />
        </x-admin.card>

        <x-slot:aside>
            <x-admin.card title="Visibility">
                <x-admin.toggle name="is_published" label="Show on the website" :checked="$project->is_published" />
                <x-admin.toggle name="is_featured" label="Show on the homepage" :checked="$project->is_featured" />
            </x-admin.card>
            <x-admin.card title="Cover">
                <x-admin.image name="cover" label="Cover image" :url="$project->cover_url" :required="! $project->cover_image" />
            </x-admin.card>
            <x-admin.card title="Client" text="Shown on the project page. Fill in only with the client's permission.">
                <x-admin.input name="client_name" label="Client name" :value="$project->client_name" maxlength="150" />
                <x-admin.input type="url" name="live_url" label="Live website" :value="$project->live_url" placeholder="https://" maxlength="255" />
                <x-admin.input type="date" name="completed_on" label="Completed on" :value="$project->completed_on?->format('Y-m-d')" />
            </x-admin.card>
            <x-admin.card title="Related services">
                <fieldset class="flex flex-col gap-2.5">
                    <legend class="sr-only">Related services</legend>
                    @php $selected = array_map('intval', $errors->any() ? (array) old('services', []) : $project->services->modelKeys()); @endphp
                    @foreach ($services as $id => $title)
                        <label class="flex items-center gap-2.5 text-sm text-gray-700">
                            <input type="checkbox" name="services[]" value="{{ $id }}" @checked(in_array($id, $selected, true)) class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            {{ $title }}
                        </label>
                    @endforeach
                </fieldset>
            </x-admin.card>
        </x-slot:aside>
    </x-admin.form>
@endsection
