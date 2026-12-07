        <div class="mb-4">
            <div>
                <label for="title">Title</label>
            </div>

            <input  @class(['w-full', 'border-red-500' => $errors->has('title')]) type="text" name="title" id="title" value="{{ old('title', $task->title ?? '') }}">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

        </div>
        <div class="mb-4">
            <div>
                <label for="description">Description</label>
            </div>

                <textarea  @class(['w-full', 'border-red-500' => $errors->has('description')]) name="description" id="description">{{ old('description', $task->description ?? '') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
        </div>
        <div class="mb-4">
            
            <input type="hidden" name="is_completed" value="0">
            <input type="checkbox" name="is_completed" id="is_completed" value="1" {{ old('is_completed', $task->is_completed ?? false) ? 'checked' : '' }}>
            <label for="is_completed">Completed</label>
            @error('is_completed')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>