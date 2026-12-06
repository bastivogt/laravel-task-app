        <div>
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $task->title ?? '') }}">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ old('description', $task->description ?? '') }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label for="is_completed">Completed</label>
            <input type="hidden" name="is_completed" value="0">
            <input type="checkbox" name="is_completed" id="is_completed" value="1" {{ old('is_completed', $task->is_completed ?? false) ? 'checked' : '' }}>
            @error('is_completed')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>